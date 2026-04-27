<?php
/**
 * Project: Clinic Appointment App
 * Entry Point: public/index.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\ClinicController;
use App\Controllers\AppointmentController;
use App\Support\Response;
use Dotenv\Dotenv;

// 1
try {
    $dotenv = Dotenv::createImmutable(dirname(__DIR__));
    $dotenv->safeLoad();
} catch (\Exception $e) {
    // Tiếp tục chạy nếu file .env thiếu
}

$config = require dirname(__DIR__) . '/config/app.php';
$clinics = require dirname(__DIR__) . '/src/Data/clinics.php';

// 2 Request
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 3 Routing

if (($path === '/' || $path === '/index.php') && ($method === 'GET' || $method === 'HEAD')) {
    $home = new HomeController();
    $home->index($config, $clinics);
} 
elseif ($path === '/api/clinics' && ($method === 'GET' || $method === 'HEAD')) {
    $clinic = new ClinicController();
    $clinic->index($clinics);
} 

// API 
elseif ($path === '/api/appointments') {
    if ($method === 'POST') {
        $appointment = new AppointmentController();
        $appointment->store($clinics, $config);
    } 
    elseif ($method === 'OPTIONS') {
        Response::json(204, [], ['Allow' => 'POST, OPTIONS']);
    } 
    else {

        Response::json(405, 
            ['error' => 'Method Not Allowed', 'message' => 'Vui lòng sử dụng POST hoặc OPTIONS'], 
            ['Allow' => 'POST, OPTIONS']
        );
    }
} 

else {
    Response::json(404, [
        'error' => 'Not Found', 
        'message' => 'Đường dẫn ' . $path . ' không tồn tại.'
    ]);
}