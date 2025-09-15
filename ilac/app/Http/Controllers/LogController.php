<?php

namespace App\Http\Controllers;

use App\Models\Log;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index()
    {
        $logs = Log::orderBy('created_at', 'desc')->paginate(25); // Logları en yeniden eskiye doğru sırala ve sayfalama yap
        return view('logs.index', compact('logs'));
    }
}
