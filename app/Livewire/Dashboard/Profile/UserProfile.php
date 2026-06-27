<?php

namespace App\Livewire\Dashboard\Profile;

use App\Traits\HasAlerts;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;

class UserProfile extends Component
{
    use HasAlerts, WithFileUploads;

    // Info tab
    public string $name = '';
    public string $email = '';
    public $avatar = null;

    // Password tab
    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirmation = '';

    public string $activeTab = 'info';

    public function mount(): void
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateInfo(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'avatar' => 'nullable|image|max:2048',
        ]);

        try {
            $user = auth()->user();
            $user->update([
                'name' => $this->name,
                'email' => $this->email,
            ]);

            if ($this->avatar) {
                $user->clearMediaCollection('avatar');
                $user->addMedia($this->avatar->getRealPath())
                    ->usingFileName('avatar.' . $this->avatar->getClientOriginalExtension())
                    ->toMediaCollection('avatar');
                $this->avatar = null;
            }

            $this->toast('success', __('dashboard.success'), __('dashboard.profile_updated_successfully'));
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function updatePassword(): void
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', __('dashboard.current_password_incorrect'));
            return;
        }

        try {
            $user->update(['password' => Hash::make($this->new_password)]);
            $this->current_password = '';
            $this->new_password = '';
            $this->new_password_confirmation = '';

            $this->toast('success', __('dashboard.success'), __('dashboard.password_updated_successfully'));
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function render()
    {
        return view('livewire.dashboard.profile.user-profile')
            ->layout('components.layouts.app');
    }
}
