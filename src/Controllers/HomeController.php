<?php
namespace App\Controllers;

class HomeController {
    public function index(array $config, array $clinics): void {
        $data = [
            'title' => 'Trang chủ - ' . $config['app']['name'],
            'app_name' => $config['app']['name'],
            'hotline' => $config['app']['hotline'],
            'clinics' => $clinics
        ];
        require_once __DIR__ . '/../../views/home.php';
    }
}