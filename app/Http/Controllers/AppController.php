<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Dashboard']);
    }

    public function reservations(): View
    {
        return view('pages.app.reservations', ['pageTitle' => 'Reservas']);
    }

    public function members(): View
    {
        return view('pages.app.members', ['pageTitle' => 'Membros']);
    }

    public function plans(): View
    {
        return view('pages.app.plans', ['pageTitle' => 'Planos']);
    }

    public function finance(): View
    {
        return view('pages.app.finance', ['pageTitle' => 'Financeiro']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
