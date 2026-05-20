<?php
require_once __DIR__ . '/BaseController.php';

class SettingsController extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
    }

    public function general() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'site_name' => $this->getPost('site_name'),
                'site_tagline' => $this->getPost('site_tagline'),
                'site_email' => $this->getPost('site_email'),
                'site_phone' => $this->getPost('site_phone'),
                'address' => $this->getPost('address'),
                'timezone' => $this->getPost('timezone'),
                'currency' => $this->getPost('currency'),
                'currency_symbol' => $this->getPost('currency_symbol'),
                'date_format' => $this->getPost('date_format'),
            ];
            $settingModel = new Setting();
            $settingModel->updateSettings($data, 'general');
            if (!empty($_FILES['logo']['name'])) {
                $settingModel->saveLogo($_FILES['logo']);
            }
            if (!empty($_FILES['favicon']['name'])) {
                $settingModel->saveFavicon($_FILES['favicon']);
            }
            showSuccess('Settings updated successfully');
            redirect('settings/general');
        }
        $settingModel = new Setting();
        $this->viewData['settings'] = $settingModel->getAllAsArray();
        $this->viewData['page_title'] = 'General Settings';
        $this->adminView('settings/general');
    }

    public function academic() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = $this->db;
            $academicYearId = $this->getPost('current_academic_year');
            $db->query("UPDATE academic_years SET is_current = 0")->execute();
            if ($academicYearId) {
                $db->query("UPDATE academic_years SET is_current = 1 WHERE id = ?")->bind(1, $academicYearId)->execute();
            }
            showSuccess('Academic settings updated');
            redirect('settings/academic');
        }
        $this->viewData['academic_years'] = getAcademicYears();
        $this->viewData['current_year'] = getCurrentAcademicYear();
        $this->viewData['page_title'] = 'Academic Settings';
        $this->adminView('settings/academic');
    }

    public function roles() {
        $roleModel = new Role();
        $permModel = new Permission();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['role_id'])) {
            $roleId = $this->getPost('role_id');
            $permissions = $this->getPost('permissions', []);
            $roleModel->syncPermissions($roleId, $permissions);
            showSuccess('Permissions updated successfully');
            redirect('settings/roles');
        }
        $this->viewData['roles'] = $roleModel->getAllWithCount();
        $this->viewData['permissions'] = $permModel->getAllGrouped();
        $this->viewData['page_title'] = 'Roles & Permissions';
        $this->adminView('settings/roles');
    }

    public function smtp() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'mail_driver' => $this->getPost('mail_driver'),
                'mail_host' => $this->getPost('mail_host'),
                'mail_port' => $this->getPost('mail_port'),
                'mail_username' => $this->getPost('mail_username'),
                'mail_password' => $this->getPost('mail_password'),
                'mail_encryption' => $this->getPost('mail_encryption'),
                'mail_from_address' => $this->getPost('mail_from_address'),
                'mail_from_name' => $this->getPost('mail_from_name'),
            ];
            $settingModel = new Setting();
            $settingModel->updateSettings($data, 'smtp');
            showSuccess('SMTP settings updated');
            redirect('settings/smtp');
        }
        $settingModel = new Setting();
        $this->viewData['settings'] = $settingModel->getAllAsArray();
        $this->viewData['page_title'] = 'SMTP Settings';
        $this->adminView('settings/smtp');
    }

    public function payment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'payment_gateway' => $this->getPost('payment_gateway'),
                'stripe_key' => $this->getPost('stripe_key'),
                'stripe_secret' => $this->getPost('stripe_secret'),
                'paypal_client_id' => $this->getPost('paypal_client_id'),
                'paypal_secret' => $this->getPost('paypal_secret'),
                'razorpay_key' => $this->getPost('razorpay_key'),
                'razorpay_secret' => $this->getPost('razorpay_secret'),
            ];
            $settingModel = new Setting();
            $settingModel->updateSettings($data, 'payment');
            showSuccess('Payment settings updated');
            redirect('settings/payment');
        }
        $settingModel = new Setting();
        $this->viewData['settings'] = $settingModel->getAllAsArray();
        $this->viewData['page_title'] = 'Payment Settings';
        $this->adminView('settings/payment');
    }

    public function backup() {
        $this->viewData['backups'] = [];
        try {
            $this->viewData['backups'] = $this->db->query("SELECT * FROM backups ORDER BY created_at DESC LIMIT 20")->resultSet();
        } catch (Exception $e) {}
        $this->viewData['page_title'] = 'Backup & Restore';
        $this->adminView('settings/backup');
    }

    public function audit() {
        $page = max(1, intval($this->getGet('page', 1)));
        $limit = 50;
        $offset = ($page - 1) * $limit;
        $this->viewData['logs'] = Audit::getLogs($limit, $offset);
        $count = $this->db->query("SELECT COUNT(*) as count FROM audit_logs")->single()->count;
        $this->viewData['pagination'] = paginate($count, $page, $limit);
        $this->viewData['page_title'] = 'Audit Logs';
        $this->adminView('settings/audit');
    }
}
