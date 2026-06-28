<?php

namespace App\Livewire\Dashboard\Admin\Users;

use App\Models\User;
use App\Traits\HasAlerts;
use App\Traits\HasDelete;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class UsersManagement extends Component
{
    use WithPagination, HasAlerts, HasDelete, AuthorizesRequests, WithFileUploads;

    public string $search = '';
    public string $statusFilter = 'all';
    public string $roleFilter = 'all';
    public bool $showModal = false;
    public ?int $editingUserId = null;

    // Form fields
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $is_active = true;
    public array $selectedRoles = [];
    public $avatar = null;
    public ?string $editingUserAvatarUrl = null;

    public function mount(): void {}

    public function openModal(?int $id = null): void
    {
        $this->editingUserId = $id;
        $this->showModal = true;

        if ($id) {
            $user = User::findOrFail($id);
            $this->name = $user->name;
            $this->email = $user->email;
            $this->is_active = $user->is_active;
            $this->selectedRoles = $user->roles->pluck('name')->toArray();
            $this->password = '';
            $this->password_confirmation = '';
            $this->editingUserAvatarUrl = $user->avatar_url;
        } else {
            $this->resetForm();
        }
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editingUserId = null;
        $this->resetForm();
    }

    public function resetForm(): void
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->is_active = true;
        $this->selectedRoles = [];
        $this->avatar = null;
        $this->editingUserAvatarUrl = null;
    }

    public function save(): void
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->editingUserId,
            'is_active' => 'boolean',
            'selectedRoles' => 'array',
            'avatar' => 'nullable|image|max:2048',
        ];

        if (!$this->editingUserId) {
            $rules['password'] = 'required|string|min:8|confirmed';
        } else {
            $rules['password'] = 'nullable|string|min:8|confirmed';
        }

        $this->validate($rules);

        try {
            $data = [
                'name' => $this->name,
                'email' => $this->email,
                'is_active' => $this->is_active,
            ];

            if ($this->password) {
                $data['password'] = Hash::make($this->password);
            }

            if ($this->editingUserId) {
                $user = User::findOrFail($this->editingUserId);
                $user->update($data);
                $this->toast('success', __('dashboard.success'), __('dashboard.user_updated_successfully'));
            } else {
                $user = User::create($data);
                $this->toast('success', __('dashboard.success'), __('dashboard.user_created_successfully'));
            }

            $user->syncRoles($this->selectedRoles);

            if ($this->avatar) {
                $user->clearMediaCollection('avatar');
                $user->addMedia($this->avatar->getRealPath())
                    ->usingFileName('avatar.' . $this->avatar->getClientOriginalExtension())
                    ->toMediaCollection('avatar');
            }

            $this->closeModal();
            $this->resetPage();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function toggleStatus(int $id): void
    {
        try {
            $user = User::findOrFail($id);

            if ($user->id === auth()->id()) {
                $this->toast('error', __('dashboard.error'), __('dashboard.cannot_change_own_status'));
                return;
            }

            if ($user->hasRole('super_admin')) {
                $this->toast('error', __('dashboard.error'), __('dashboard.cannot_modify_super_admin'));
                return;
            }

            $user->update(['is_active' => !$user->is_active]);
            $this->toast('success', __('dashboard.success'), $user->is_active
                ? __('dashboard.user_activated_successfully')
                : __('dashboard.user_deactivated_successfully'));
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function delete(int $id): void
    {
        try {
            $user = User::findOrFail($id);

            if ($user->id === auth()->id()) {
                $this->toast('error', __('dashboard.error'), __('dashboard.cannot_delete_yourself'));
                return;
            }

            if ($user->hasRole('super_admin')) {
                $this->toast('error', __('dashboard.error'), __('dashboard.cannot_delete_super_admin'));
                return;
            }

            $user->delete();
            $this->toast('success', __('dashboard.success'), __('dashboard.user_deleted_successfully'));
            $this->resetPage();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function confirmDeleteUser(int $id): void
    {
        $user = User::findOrFail($id);
        $this->confirmDelete(
            id: $id,
            message: __('dashboard.are_you_sure_delete_user', ['name' => $user->name]),
            title: __('dashboard.confirm_delete'),
            confirmButtonText: __('dashboard.yes_delete'),
            cancelButtonText: __('dashboard.cancel'),
            icon: 'warning',
            callback: 'delete'
        );
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->statusFilter = 'all';
        $this->roleFilter = 'all';
        $this->resetPage();
    }

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }
    public function updatingRoleFilter(): void { $this->resetPage(); }

    public function render()
    {
        $users = User::with('roles', 'media')
            ->when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('email', 'like', '%' . $this->search . '%'))
            ->when($this->statusFilter !== 'all', fn($q) => $q->where('is_active', $this->statusFilter === 'active'))
            ->when($this->roleFilter !== 'all', fn($q) => $q->role($this->roleFilter))
            ->latest()
            ->paginate(10);

        $roles = Role::all();

        return view('livewire.dashboard.admin.users.users-management', [
            'users' => $users,
            'roles' => $roles,
        ])->layout('components.layouts.app');
    }
}
