<?php

namespace App\Controllers;

use App\Support\Response;

class AppointmentController {

    public function store(array $clinics, array $config): void {
        $headers = getallheaders();
        $contentType = $headers['Content-Type'] ?? $headers['content-type'] ?? '';

        if (!str_contains(strtolower($contentType), 'application/json')) {
            Response::json(415, ['error' => 'Unsupported Media Type']);
        }

        //  JSON
        $rawInput = file_get_contents('php://input');
        $payload = json_decode($rawInput, true);

        $patientName = trim($payload['patient_name'] ?? $payload['student_name'] ?? '');
        $clinicId = (int)($payload['clinic_id'] ?? $payload['event_id'] ?? 0);

        if (empty($patientName) || $clinicId <= 0) {
            Response::json(422, [
                'error' => 'Unprocessable Content', 
                'message' => 'Thiếu thông tin bắt buộc',
                'debug_received' => $payload 
            ]);
        }

        $selected = null;
        foreach ($clinics as $c) {
            if ($c['id'] === $clinicId) { $selected = $c; break; }
        }

        if (!$selected || $selected['available_slots'] <= 0) {
            Response::json(422, [
                'error' => 'Unprocessable Content', 
                'message' => 'Lịch khám không tồn tại hoặc đã đầy'
            ]);
        }

        Response::json(201, [
            'message' => 'Đăng ký thành công',
            'data' => [
                'appointment_id' => time(),
                'patient' => $patientName,
                'doctor' => $selected['doctor']
            ]
        ], [
            'Location' => '/api/appointments/' . time()
        ]);
    }
}