<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class LogController extends Controller
{
    public function stream()
    {
        $logPath = storage_path('logs/laravel.log');

        if (!file_exists($logPath)) {
            return response()->json(['logs' => 'Sin logs aún.']);
        }

        $lines = array_slice(file($logPath), -100);

        return response()->json(['logs' => implode('', $lines)]);
    }
}