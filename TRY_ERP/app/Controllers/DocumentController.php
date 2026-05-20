<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class DocumentController extends Controller
{
    public function index()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $module = $this->getQuery('module', '');
        $refType = $this->getQuery('reference_type', '');
        $refId = $this->getQuery('reference_id', '');

        $where = 'WHERE (d.entity_id = ? OR d.entity_id IS NULL)';
        $params = [$entityId];

        if ($module) { $where .= ' AND d.module = ?'; $params[] = $module; }
        if ($refType) { $where .= ' AND d.reference_type = ?'; $params[] = $refType; }
        if ($refId) { $where .= ' AND d.reference_id = ?'; $params[] = $refId; }

        $documents = $this->db->query("
            SELECT d.*, u.first_name, u.last_name
            FROM documents d
            LEFT JOIN users u ON d.uploaded_by = u.id
            $where
            ORDER BY d.created_at DESC
        ", $params)->fetchAll();

        $this->render('documents.index', [
            'documents' => $documents,
            'module' => $module,
            'referenceType' => $refType,
            'referenceId' => $refId,
        ]);
    }

    public function create()
    {
        $modules = $this->db->query("
            SELECT DISTINCT module FROM documents
            UNION SELECT 'Voucher' UNION SELECT 'Invoice' UNION SELECT 'Receipt'
            UNION SELECT 'Contract' UNION SELECT 'Other'
            ORDER BY module
        ")->fetchAll();

        $this->render('documents.form', [
            'modules' => $modules,
            'document' => null,
        ]);
    }

    public function store()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $csrfToken = $this->getPost('csrf_token');

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $code = $_FILES['file']['error'] ?? -1;
            $this->setFlash('error', "Upload failed (error code: $code)");
            $this->back();
        }

        $file = $_FILES['file'];
        $maxSize = config('upload.max_size') ?: 10485760;

        if ($file['size'] > $maxSize) {
            $this->setFlash('error', 'File too large. Max ' . round($maxSize / 1048576) . 'MB');
            $this->back();
        }

        $allowedTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif', 'txt', 'csv'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedTypes)) {
            $this->setFlash('error', 'File type not allowed: ' . $ext);
            $this->back();
        }

        $uploadDir = UPLOAD_PATH . DS . date('Y') . DS . date('m');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $storedName = uniqid('doc_') . '_' . time() . '.' . $ext;
        $filePath = $uploadDir . DS . $storedName;

        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            $this->setFlash('error', 'Failed to save file');
            $this->back();
        }

        $module = $this->getPost('module', 'Other');
        $refType = $this->getPost('reference_type') ?: null;
        $refId = $this->getPost('reference_id') ?: null;
        $userId = Auth::getInstance()->id();

        $this->db->query("
            INSERT INTO documents (entity_id, module, reference_type, reference_id,
                original_name, stored_name, file_path, file_size, mime_type, uploaded_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $entityId, $module, $refType, $refId,
            $file['name'], $storedName, $filePath, $file['size'], $file['type'], $userId,
        ]);

        $this->setFlash('success', 'File uploaded successfully');
        $this->redirect('/documents');
    }

    public function download($id)
    {
        $doc = $this->db->query("SELECT * FROM documents WHERE id = ?", [$id])->fetch();
        if (!$doc) {
            $this->setFlash('error', 'Document not found');
            $this->redirect('/documents');
        }

        if (!file_exists($doc->file_path)) {
            $this->setFlash('error', 'File not found on disk');
            $this->redirect('/documents');
        }

        header('Content-Type: ' . ($doc->mime_type ?: 'application/octet-stream'));
        header('Content-Disposition: attachment; filename="' . $doc->original_name . '"');
        header('Content-Length: ' . filesize($doc->file_path));
        readfile($doc->file_path);
        exit;
    }

    public function delete($id)
    {
        if (!$this->isPost()) $this->redirect('/documents');

        $doc = $this->db->query("SELECT * FROM documents WHERE id = ?", [$id])->fetch();
        if (!$doc) {
            $this->setFlash('error', 'Document not found');
            $this->redirect('/documents');
        }

        if (file_exists($doc->file_path)) {
            unlink($doc->file_path);
        }

        // Remove empty dirs
        $dir = dirname($doc->file_path);
        if (is_dir($dir) && count(scandir($dir)) === 2) {
            rmdir($dir);
        }

        $this->db->query("DELETE FROM documents WHERE id = ?", [$id]);

        $this->setFlash('success', 'Document deleted');
        $this->redirect('/documents');
    }
}
