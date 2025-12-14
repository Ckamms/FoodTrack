<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class LogViewerController extends Controller
{
    public function index()
    {
        Log::info('System logs accessed', [
            'user_id' => auth()->id(),
            'email' => auth()->user()->email,
            'ip_address' => request()->ip(),
        ]);

        $logPath = storage_path('logs/laravel.log');
        
        if (!File::exists($logPath)) {
            return view('logs.index', [
                'logs' => [],
                'message' => 'No log file found.'
            ]);
        }

        $content = File::get($logPath);
        $lines = explode("\n", $content);
        $lines = array_reverse($lines);
        $logs = array_slice(array_filter($lines), 0, 200);
        
        return view('logs.index', compact('logs'));
    }

    public function download()
    {
        $logPath = storage_path('logs/laravel.log');
        
        if (!File::exists($logPath)) {
            return back()->with('error', 'Log file not found.');
        }

        return response()->download($logPath, 'laravel-' . date('Y-m-d') . '.log');
    }

    public function clear()
    {
        Log::warning('Log file cleared', [
            'user_id' => auth()->id(),
            'email' => auth()->user()->email,
        ]);

        $logPath = storage_path('logs/laravel.log');
        
        if (File::exists($logPath)) {
            File::put($logPath, '');
            return back()->with('success', 'Log file cleared successfully!');
        }
        
        return back()->with('error', 'Log file not found.');
    }
}