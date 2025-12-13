<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEvent = DB::table('events')->count();
        $totalPeserta = DB::table('pesertas')->count();

        return view('admin.dashboard', [
            'title' => 'Dashboard Admin',
            'active' => 'dashboard',
            'totalEvent' => $totalEvent,
            'totalPeserta' => $totalPeserta,
            'user' => Auth::user(),
        ]);
    }
}
