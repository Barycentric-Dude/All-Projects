<?php
class SettingsController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
    }

    public function index() {
        $societyId = Auth::societyId();
        if (Auth::checkRole(['super_admin'])) {
            $settings = ['app_name' => 'Society ERP', 'app_version' => '1.0.0'];
            $this->render('settings.system', ['settings' => $settings]);
        } else {
            $society = $this->db->fetch("SELECT * FROM societies WHERE id = :sid", ['sid' => $societyId]);
            $this->render('settings.index', ['society' => $society]);
        }
    }

    public function update() {
        $societyId = Auth::societyId();
        $this->db->update('societies', [
            'society_name' => $this->getPost('society_name'),
            'address' => $this->getPost('address'),
            'city' => $this->getPost('city'),
            'state' => $this->getPost('state'),
            'pincode' => $this->getPost('pincode'),
            'contact_no' => $this->getPost('contact_no'),
            'email' => $this->getPost('email'),
            'bank_name' => $this->getPost('bank_name'),
            'bank_account' => $this->getPost('bank_account'),
            'bank_ifsc' => $this->getPost('bank_ifsc'),
            'gst_no' => $this->getPost('gst_no'),
            'pan_no' => $this->getPost('pan_no'),
        ], 'id = :id', ['id' => $societyId]);
        $this->setFlash('success', 'Settings updated');
        $this->redirect('settings');
    }

    public function backup() {
        Auth::requireRole(['super_admin']);
        $db = Database::getInstance();
        $tables = $db->fetchAll("SHOW TABLES");
        $output = "-- Society ERP Backup - " . date('Y-m-d H:i:s') . "\n\n";
        foreach ($tables as $table) {
            $tableName = current($table);
            $output .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
            $create = $db->fetch("SHOW CREATE TABLE `{$tableName}`");
            $output .= $create['Create Table'] . ";\n\n";
            $rows = $db->fetchAll("SELECT * FROM `{$tableName}`");
            foreach ($rows as $row) {
                $values = array_map(function($v) { return is_null($v) ? 'NULL' : "'" . addslashes($v) . "'"; }, $row);
                $output .= "INSERT INTO `{$tableName}` VALUES (" . implode(',', $values) . ");\n";
            }
            $output .= "\n";
        }

        $filename = "society_erp_backup_" . date('Ymd_His') . ".sql";
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo $output;
        exit;
    }
}
