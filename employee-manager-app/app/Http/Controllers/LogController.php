<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuditLogServiceInterface;

class LogController extends Controller
{
    protected $logService;

    public function __construct(AuditLogServiceInterface $logService)
    {
        $this->middleware('auth');
        $this->logService = $logService;
    }

    public function index(Request $request)
    {
        $paginatedLogs = $this->logService->getPaginatedLogs(15);

        return view('logs.index', ['logs' => $paginatedLogs]);
    }
    
    public function clear()
    {
        $this->logService->clearLogs();
        
        return redirect()->back()->with('success', __('Logs cleared successfully.'));
    }
}
