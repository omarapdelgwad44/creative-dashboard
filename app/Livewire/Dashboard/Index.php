<?php

namespace App\Livewire\Dashboard;

use App\Models\Brand;
use App\Models\Product;
use App\Models\User;
use App\Settings\AppearanceSettings;
use App\Settings\GeneralSettings;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Index extends Component
{
    public function render(GeneralSettings $generalSettings, AppearanceSettings $appearanceSettings)
    {
        $stats = [
            'users'    => User::count(),
            'roles'    => Role::count(),
            'brands'   => class_exists(Brand::class) ? Brand::count() : 0,
            'products' => class_exists(Product::class) ? Product::count() : 0,
        ];

        $recentUsers = User::with('roles')
            ->latest()
            ->take(5)
            ->get();

        $recentBrands = class_exists(Brand::class)
            ? Brand::latest()->take(4)->get()
            : collect();

        return view('livewire.dashboard.index', [
            'stats'         => $stats,
            'recentUsers'   => $recentUsers,
            'recentBrands'  => $recentBrands,
            'siteName'      => $generalSettings->site_name,
            'bgPattern'     => $appearanceSettings->bg_pattern,
            'fontFamily'    => $appearanceSettings->font_family,
        ])->layout('components.layouts.app');
    }
}
