<?php

require_once __DIR__ . '/../models/Setting.php';
class SettingController
{
    private $settingModel;

    public function __construct($pdo)
    {
        $this->settingModel = new Setting($pdo);
    }

    public function getAll()
    {
        $settings = $this->settingModel->getAll();
        if ($settings && isset($settings['logo']) && $settings['logo']) {
            $baseUrl = defined($_ENV['VITE_API_URL']) ? rtrim($_ENV['VITE_API_URL'], '/') : '';
            $settings['logo'] = ($baseUrl !== '' ? $baseUrl . '/' : '/') . ltrim($settings['logo'], '/');
        }
        return [
            'status' => 'success',
            'data' => $settings
        ];
    }
}