<?php
namespace App\Controllers;
use App\Support\Response;

class ClinicController {
    public function index(array $clinics): void {
        Response::json(200, ['message' => 'Danh sách lịch khám', 'data' => $clinics]);
    }
}