<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $logs = ActivityLog::where('user_id', $request->user()->id)
                            ->orderBy('created_at', 'desc')
                            ->get();

        return response()->json($logs);
    }
}