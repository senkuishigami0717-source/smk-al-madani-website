<?php

namespace App\Http\Controllers\Ekskul;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $ekskul = $request->user()->ekskul;

        return view('ekskul.dashboard', [
            'ekskul' => $ekskul,
            'pageTitle' => 'Dashboard Ekskul',
            'pageSubtitle' => $ekskul
                ? 'Kelola profil dan foto '.$ekskul->nama
                : 'Akun belum terhubung dengan data ekstrakurikuler',
            'section' => 'dashboard',
        ]);
    }
}
