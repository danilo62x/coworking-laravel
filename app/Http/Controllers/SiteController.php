<?php

namespace App\Http\Controllers;

use App\Support\CwData;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'pageTitle' => null,
            'spaceTypes' => CwData::featuredSpaceTypes(),
            'plans' => CwData::plans(),
        ]);
    }

    public function spaces(): View
    {
        return view('pages.spaces', [
            'pageTitle' => __('Espaços'),
            'spaceTypes' => CwData::spaceTypes(),
        ]);
    }

    public function spaceDetail(string $slug): View
    {
        $space = CwData::spaceBySlug($slug);

        if (! $space) {
            abort(404);
        }

        return view('pages.space-detail', [
            'pageTitle' => $space['name'],
            'space' => $space,
        ]);
    }

    public function plans(): View
    {
        return view('pages.plans', [
            'pageTitle' => __('Planos'),
            'plans' => CwData::plans(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => __('Sobre')]);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => __('Contato')]);
    }
}
