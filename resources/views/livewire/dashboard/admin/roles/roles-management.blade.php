<div>
    @section('page_title', __('dashboard.roles_management'))

    <!-- Toolbar -->
    @teleport('#app-toolbar')
    <div class="d-flex justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm mb-4">
        <div class="position-relative">
            <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            <input type="text" class="form-control ps-5 rounded-pill" placeholder="{{ __('dashboard.search') }}..." wire:model.live.debounce.300ms="search" style="width: 300px;" />
        </div>
        
        <button type="button" class="btn btn-primary rounded-pill px-4" wire:click="openModal">
            <i class="bi bi-plus-lg me-1"></i> {{ __('dashboard.add_role') }}
        </button>
    </div>
    @endteleport

    <!-- Table Card -->
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>{{ __('dashboard.role_name') }}</th>
                            <th>{{ __('dashboard.permissions_count') }}</th>
                            <th>{{ __('dashboard.created_at') }}</th>
                            <th class="text-end pe-4">{{ __('dashboard.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($roles as $role)
                            <tr wire:key="role-{{ $role->id }}">
                                <td class="ps-4">
                                    <span class="text-muted">#{{ $role->id }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $role->name }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3 py-2">
                                        {{ $role->permissions->count() }} {{ __('dashboard.permissions') }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $role->created_at->format('Y-m-d') }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <button type="button" class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="openModal({{ $role->id }})">
                                            <i class="bi bi-pencil text-primary"></i>
                                        </button>
                                        @if($role->name !== 'super_admin')
                                        <button type="button" class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="confirmDeleteRole({{ $role->id }})">
                                            <i class="bi bi-trash text-danger"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-shield-lock fs-1 d-block mb-3"></i>
                                    {{ __('dashboard.no_records') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-5">
                <div class="text-gray-600">
                    {{ __('dashboard.showing') }} {{ $roles->firstItem() ?? 0 }} {{ __('dashboard.to') }} {{ $roles->lastItem() ?? 0 }} {{ __('dashboard.of') }} {{ $roles->total() }} {{ __('dashboard.entries') }}
                </div>
                <div>
                    {{ $roles->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
    <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);" wire:click.self="closeModal">
        <div class="modal-dialog modal-dialog-centered modal-lg" wire:click.stop>
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <form wire:submit.prevent="save">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h4 class="fw-bold">{{ $editingRoleId ? __('dashboard.edit_role') : __('dashboard.add_role') }}</h4>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div wire:loading.class="opacity-50" wire:target="save">
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    {{ __('dashboard.role_name') }}
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.blur="name" {{ $editingRoleId && $name === 'super_admin' ? 'disabled' : '' }} />
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold d-block border-bottom pb-2 mb-3">
                                    {{ __('dashboard.permissions') }}
                                </label>
                                <div class="row g-3">
                                    @foreach($permissions as $permission)
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" wire:model="selectedPermissions" value="{{ $permission->name }}" id="perm_{{ $permission->id }}">
                                            <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0 pb-4 px-4 bg-white rounded-bottom-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" wire:click="closeModal">{{ __('dashboard.cancel') }}</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="save">{{ __('dashboard.save') }}</span>
                            <span wire:loading wire:target="save" class="spinner-border spinner-border-sm"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
