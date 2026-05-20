<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class ApprovalController extends Controller
{
    public function workflows()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $workflows = $this->db->query("
            SELECT w.*, u.first_name as created_by_name
            FROM approval_workflows w
            LEFT JOIN users u ON w.created_by = u.id
            WHERE w.entity_id = ? OR w.entity_id IS NULL
            ORDER BY w.module, w.min_amount
        ", [$entityId])->fetchAll();

        $this->render('approvals.workflows', ['workflows' => $workflows]);
    }

    public function createWorkflow()
    {
        $this->render('approvals.workflow-form', ['workflow' => null]);
    }

    public function storeWorkflow()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $this->db->query("INSERT INTO approval_workflows (entity_id, name, module, min_amount, max_amount, is_active, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)", [
            $entityId, $this->getPost('name'), $this->getPost('module'),
            $this->getPost('min_amount', 0), $this->getPost('max_amount', 999999999.99),
            $this->getPost('is_active', 1), Auth::getInstance()->id(),
        ]);

        $this->setFlash('success', 'Workflow created');
        $this->redirect('/approvals/workflows');
    }

    public function editWorkflow($id)
    {
        $workflow = $this->db->query("SELECT * FROM approval_workflows WHERE id = ?", [$id])->fetch();
        if (!$workflow) {
            $this->setFlash('error', 'Workflow not found');
            $this->redirect('/approvals/workflows');
        }
        $this->render('approvals.workflow-form', ['workflow' => $workflow]);
    }

    public function updateWorkflow($id)
    {
        $this->db->query("UPDATE approval_workflows SET name=?, module=?, min_amount=?, max_amount=?, is_active=? WHERE id=?", [
            $this->getPost('name'), $this->getPost('module'),
            $this->getPost('min_amount', 0), $this->getPost('max_amount', 999999999.99),
            $this->getPost('is_active', 1), $id,
        ]);

        $this->setFlash('success', 'Workflow updated');
        $this->redirect('/approvals/workflows');
    }

    public function deleteWorkflow($id)
    {
        $this->db->query("DELETE FROM approval_workflows WHERE id = ?", [$id]);
        $this->setFlash('success', 'Workflow deleted');
        $this->redirect('/approvals/workflows');
    }

    public function index()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $status = $this->getQuery('status', 'PENDING');
        $statusFilter = $status == 'ALL' ? null : $status;

        $where = "ar.entity_id = ?";
        $params = [$entityId];

        if ($statusFilter) {
            $where .= " AND ar.status = ?";
            $params[] = $statusFilter;
        }

        $requests = $this->db->query("
            SELECT ar.*, u.first_name as requested_by_name,
                   vt.name as voucher_type_name
            FROM approval_requests ar
            LEFT JOIN users u ON ar.requested_by = u.id
            LEFT JOIN voucher_types vt ON ar.reference_type = vt.code
            WHERE {$where}
            ORDER BY ar.created_at DESC
            LIMIT 50
        ", $params)->fetchAll();

        $this->render('approvals.index', ['requests' => $requests, 'status' => $status]);
    }

    public function approve($id)
    {
        $userId = Auth::getInstance()->id();
        $remarks = $this->getPost('remarks', '');

        $request = $this->db->query("SELECT * FROM approval_requests WHERE id = ?", [$id])->fetch();
        if (!$request) {
            $this->setFlash('error', 'Approval request not found');
            $this->redirect('/approvals');
        }

        $this->db->beginTransaction();
        try {
            $this->db->query("INSERT INTO approval_request_logs (approval_request_id, approver_id, action, remarks) VALUES (?, ?, 'APPROVED', ?)", [$id, $userId, $remarks]);
            $this->db->query("UPDATE approval_requests SET status = 'APPROVED', updated_at = NOW() WHERE id = ?", [$id]);

            if ($request->reference_type && $request->reference_id) {
                $this->db->query("UPDATE vouchers SET status = 'APPROVED' WHERE id = ?", [$request->reference_id]);
            }

            $this->db->commit();
            $this->setFlash('success', 'Request approved successfully');
        } catch (\Exception $e) {
            $this->db->rollback();
            $this->setFlash('error', 'Error approving: ' . $e->getMessage());
        }

        $this->redirect('/approvals');
    }

    public function reject($id)
    {
        $userId = Auth::getInstance()->id();
        $remarks = $this->getPost('remarks', '');

        if (!$remarks) {
            $this->setFlash('error', 'Remarks are required for rejection');
            $this->redirect('/approvals?status=PENDING');
            return;
        }

        $request = $this->db->query("SELECT * FROM approval_requests WHERE id = ?", [$id])->fetch();
        if (!$request) {
            $this->setFlash('error', 'Request not found');
            $this->redirect('/approvals');
        }

        $this->db->beginTransaction();
        try {
            $this->db->query("INSERT INTO approval_request_logs (approval_request_id, approver_id, action, remarks) VALUES (?, ?, 'REJECTED', ?)", [$id, $userId, $remarks]);
            $this->db->query("UPDATE approval_requests SET status = 'REJECTED', updated_at = NOW() WHERE id = ?", [$id]);

            $this->db->commit();
            $this->setFlash('success', 'Request rejected');
        } catch (\Exception $e) {
            $this->db->rollback();
            $this->setFlash('error', 'Error: ' . $e->getMessage());
        }

        $this->redirect('/approvals');
    }
}
