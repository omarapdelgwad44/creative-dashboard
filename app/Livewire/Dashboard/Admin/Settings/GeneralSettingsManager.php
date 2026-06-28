<?php

namespace App\Livewire\Dashboard\Admin\Settings;

use App\Settings\AppearanceSettings;
use App\Settings\GeneralSettings;
use App\Traits\HasAlerts;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class GeneralSettingsManager extends Component
{
    use HasAlerts, WithFileUploads;

    // General
    public string $site_name = '';
    public string $site_email = '';
    public string $site_phone = '';
    public string $site_description = '';
    public bool $maintenance_mode = false;
    public ?string $site_logo = null;
    public ?string $site_favicon = null;
    public ?string $auth_cover_image = null;
    public $site_logo_upload;
    public $site_favicon_upload;
    public $auth_cover_upload;
    public string $brand_name_1 = 'Creative';
    public string $brand_name_2 = 'Dash';
    public string $brand_icon = 'bi-lightning-charge-fill';

    // Appearance
    public string $bg_pattern = 'dots';
    public string $font_family = 'inter';
    public string $theme_color = 'indigo';

    public function mount(GeneralSettings $settings, AppearanceSettings $appearance): void
    {
        $this->site_name        = $settings->site_name;
        $this->site_email       = $settings->site_email;
        $this->site_phone       = $settings->site_phone;
        $this->site_description = $settings->site_description;
        $this->maintenance_mode = $settings->maintenance_mode;
        $this->site_logo        = $settings->site_logo;
        $this->site_favicon     = $settings->site_favicon;
        $this->auth_cover_image = $settings->auth_cover_image;
        $this->brand_name_1     = $settings->brand_name_1 ?? 'Creative';
        $this->brand_name_2     = $settings->brand_name_2 ?? 'Dash';
        $this->brand_icon       = $settings->brand_icon ?? 'bi-lightning-charge-fill';

        $this->bg_pattern  = $appearance->bg_pattern;
        $this->font_family = $appearance->font_family;
        $this->theme_color = $appearance->theme_color;
    }

    public function save(GeneralSettings $settings, AppearanceSettings $appearance): void
    {
        $this->validate([
            'site_name'        => 'required|string|max:255',
            'site_email'       => 'required|email|max:255',
            'site_phone'       => 'nullable|string|max:50',
            'site_description' => 'nullable|string|max:500',
            'maintenance_mode' => 'boolean',
            'site_logo_upload' => 'nullable|image|max:2048',
            'site_favicon_upload' => 'nullable|image|max:1024|mimes:jpeg,png,jpg,gif,svg,webp,ico',
            'auth_cover_upload'   => 'nullable|image|max:4096|mimes:jpeg,png,jpg,gif,webp',
            'brand_name_1'     => 'required|string|max:30',
            'brand_name_2'     => 'required|string|max:30',
            'brand_icon'       => 'required|string',
            'bg_pattern'       => 'required|in:none,dots,waves,grid,geometric,particles',
            'font_family'      => 'required|in:inter,cairo,roboto,poppins,outfit,nunito',
            'theme_color'      => 'required|in:indigo,emerald,rose,amber,sky',
        ]);

        try {
            if ($this->site_logo_upload) {
                if ($settings->site_logo) {
                    Storage::disk('public')->delete($settings->site_logo);
                }
                $settings->site_logo = $this->site_logo_upload->store('settings', 'public');
            }

            if ($this->site_favicon_upload) {
                if ($settings->site_favicon) {
                    Storage::disk('public')->delete($settings->site_favicon);
                }
                $settings->site_favicon = $this->site_favicon_upload->store('settings', 'public');
            }

            if ($this->auth_cover_upload) {
                if ($settings->auth_cover_image) {
                    Storage::disk('public')->delete($settings->auth_cover_image);
                }
                $settings->auth_cover_image = $this->auth_cover_upload->store('settings', 'public');
            }

            $settings->site_name        = $this->site_name;
            $settings->site_email       = $this->site_email;
            $settings->site_phone       = $this->site_phone;
            $settings->site_description = $this->site_description;
            $settings->maintenance_mode = $this->maintenance_mode;
            $settings->brand_name_1     = $this->brand_name_1;
            $settings->brand_name_2     = $this->brand_name_2;
            $settings->brand_icon       = $this->brand_icon;
            $settings->save();

            $appearance->bg_pattern  = $this->bg_pattern;
            $appearance->font_family = $this->font_family;
            $appearance->theme_color = $this->theme_color;
            $appearance->save();

            $this->toast('success', __('dashboard.success'), __('dashboard.settings_saved_successfully'));
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function render()
    {
        return view('livewire.dashboard.admin.settings.general-settings')
            ->layout('components.layouts.app');
    }
}
