<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuSearchRequest;
use App\Services\MenuService;
use App\Services\SettingsService;
use Illuminate\Contracts\View\View;

class MenuController extends Controller
{
    public function __invoke(MenuSearchRequest $request, MenuService $menu, SettingsService $settings): View
    {
        $filters = $request->validated();
        $search = trim($filters['q'] ?? '');
        $categorySlug = $filters['category'] ?? null;
        $branch = $settings->defaultBranch();

        return view('pages.menu', [
            'menu' => $branch !== null
                ? $menu->menuForBranch($branch, $settings->currency(), $settings->locale(), $search, $categorySlug)
                : null,
            'branch' => $branch,
            'restaurant' => $settings->restaurant(),
            'search' => $search,
            'categorySlug' => $categorySlug,
        ]);
    }
}
