<?php

namespace App\Livewire\Dashboard\Admin\Roles;

use App\Traits\HasAlerts;
use App\Traits\HasDelete;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesManagement extends Component
{
    use WithPagination, HasAlerts, HasDelete, AuthorizesRequests;

    public string $search = '';
    public bool $showModal = false;
    public ?int $editingRoleId = null;

    // Form fields
    public string $name = '';
    public array $selectedPermissions = [];

    public function mount(): void
    {
    }

    public function openModal(?int $id = null): void
    {
        $this->editingRoleId = $id;
        $this->showModal = true;

        if ($id) {
            $role = Role::findOrFail($id);
            $this->name = $role->name;
            $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        } else {
            $this->resetForm();
        }
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editingRoleId = null;
        $this->resetForm();
    }

    public function resetForm(): void
    {
        $this->name = '';
        $this->selectedPermissions = [];
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $this->editingRoleId,
            'selectedPermissions' => 'array'
        ]);

        try {
            if ($this->editingRoleId) {
                $role = Role::findOrFail($this->editingRoleId);
                
                // Prevent editing super_admin
                if ($role->name === 'super_admin') {
                    $this->toast('error', __('dashboard.error'), __('dashboard.cannot_edit_super_admin'));
                    return;
                }

                $role->update(['name' => $this->name]);
                $role->syncPermissions($this->selectedPermissions);

                $this->toast('success', __('dashboard.success'), __('dashboard.role_updated_successfully'));
            } else {
                $role = Role::create(['name' => $this->name, 'guard_name' => 'web']);
                $role->syncPermissions($this->selectedPermissions);

                $this->toast('success', __('dashboard.success'), __('dashboard.role_created_successfully'));
            }

            $this->closeModal();
            $this->resetPage();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function delete(int $id): void
    {
        try {
            $role = Role::findOrFail($id);

            if ($role->name === 'super_admin') {
                $this->toast('error', __('dashboard.error'), __('dashboard.cannot_delete_super_admin'));
                return;
            }

            $role->delete();

            $this->toast('success', __('dashboard.success'), __('dashboard.role_deleted_successfully'));
            $this->resetPage();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function confirmDeleteRole(int $id): void
    {
        $role = Role::findOrFail($id);
        $this->confirmDelete(
            id: $id,
            message: __('dashboard.are_you_sure_delete_role', ['name' => $role->name]),
            title: __('dashboard.confirm_delete'),
            confirmButtonText: __('dashboard.yes_delete'),
            cancelButtonText: __('dashboard.cancel'),
            icon: 'warning',
            callback: 'delete'
        );
    }

    public function render()
    {
        $roles = Role::where('name', 'like', '%' . $this->search . '%')
            ->latest()
            ->paginate(10);
            
        $permissions = Permission::all();

        return view('livewire.dashboard.admin.roles.roles-management', [
            'roles' => $roles,
            'permissions' => $permissions
        ])->layout('components.layouts.app');
    }
}
