<?php
class SettingsController extends Controller
{
    private Setting $settingModel;

    public function __construct()
    {
        $this->settingModel = new Setting();
    }

    public function index(): void
    {
        $this->requireAuth();
        $settings = $this->settingModel->getAllGrouped();
        echo $this->view('admin/settings/index', ['settings' => $settings], 'admin');
    }

    public function update(): void
    {
        $this->requireAuth();

        foreach ($_POST as $key => $value) {
            if ($key === '_csrf_token') continue;
            $this->settingModel->set($key, Security::sanitize($value));
        }

        Session::flash('success', 'Settings updated successfully');
        $this->redirect('admin/settings');
    }
}
