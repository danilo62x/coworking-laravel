<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Space-map (floor map) page — separated from the rest of the app pages to
 * mirror coworking/react SpaceMapPage, which owns the live floor-status grid.
 */
class AppSpaceController extends Controller
{
    public function map(): View
    {
        return view('pages.app.map', ['pageTitle' => 'Mapa de espaços']);
    }
}
