<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('peserta.dashboard', [
            'apiToken' => $request->user()->buatTokenDashboard(),
        ]);
    }
}
