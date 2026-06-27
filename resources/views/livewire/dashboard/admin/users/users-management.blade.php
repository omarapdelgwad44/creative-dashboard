<div>
    @section('page_title', __('dashboard.users_management'))

    @teleport('#app-toolbar')
    <div class="d-flex justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="position-relative">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" class="form-control ps-5 rounded-pill" placeholder="{{ __('dashboard.search') }}..." wire:model.live.debounce.300ms="search" style="width: 260px;" />
            </div>
            <select class="form-select rounded-pill" wire:model.live="statusFilter" style="width:150px;">
                <option value="all">{{ __('dashboard.all_status') }}</option>
                <option value="active">{{ __('dashboard.active') }}</option>
                <option value="inactive">{{ __('dashboard.inactive') }}</option>
            </select>
            <select class="form-select rounded-pill" wire:model.live="roleFilter" style="width:150px;">
                <option value="all">{{ __('dashboard.all_roles') }}</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="button" class="btn btn-primary rounded-pill px-4" wire:click="openModal">
            <i class="bi bi-person-plus me-1"></i> {{ __('dashboard.add_user') }}
        </button>
    </div>
    @endteleport

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">{{ __('dashboard.user') }}</th>
                            <th>{{ __('dashboard.email') }}</th>
                            <th>{{ __('dashboard.roles') }}</th>
                            <th>{{ __('dashboard.status') }}</th>
                            <th>{{ __('dashboard.created_at') }}</th>
                            <th class="text-end pe-4">{{ __('dashboard.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($users as $user)
                            <tr wire:key="user-{{ $user->id }}">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle" style="width:42px;height:42px;object-fit:cover;">
                                        <div>
                                            <div class="fw-bold text-dark">{{ $user->name }}</div>
                                            @if($user->id === auth()->id())
                                                <span class="badge bg-primary-subtle text-primary rounded-pill" style="font-size:11px;">{{ __('dashboard.you') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted">{{ $user->email }}</td>
                                <td>
                                    @foreach($user->roles as $role)
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill me-1 px-2 py-1">{{ $role->name }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                                            <i class="bi bi-check-circle me-1"></i>{{ __('dashboard.active') }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2">
                                            <i class="bi bi-x-circle me-1"></i>{{ __('dashboard.inactive') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $user->created_at->format('Y-m-d') }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        @if($user->id !== auth()->id())
                                        <button class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="toggleStatus({{ $user->id }})" title="{{ $user->is_active ? __('dashboard.deactivate') : __('dashboard.activate') }}">
                                            <i class="bi bi-{{ $user->is_active ? 'eye-slash' : 'eye' }} text-muted"></i>
                                        </button>
                                        @endif
                                        <button class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="openModal({{ $user->id }})">
                                            <i class="bi bi-pencil text-primary"></i>
                                        </button>
                                        @if($user->id !== auth()->id() && !$user->hasRole('super_admin'))
                                        <button class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="confirmDeleteUser({{ $user->id }})">
                                            <i class="bi bi-trash text-danger"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-1 d-block mb-3"></i>
                                    {{ __('dashboard.no_records') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-4">
                <div class="text-muted small">
                    {{ __('dashboard.showing') }} {{ $users->firstItem() ?? 0 }} {{ __('dashboard.to') }} {{ $users->lastItem() ?? 0 }} {{ __('dashboard.of') }} {{ $users->total() }} {{ __('dashboard.entries') }}
                </div>
                {{ $users->links() }}
            </div>
        </div>
    </div>

    @if($showModal)
    <div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,0.5);" wire:click.self="closeModal">
        <div class="modal-dialog modal-dialog-centered modal-lg" wire:click.stop>
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <form wire:submit.prevent="save">
                    <div class="modal-header border-bottom-0 pt-4 px-4">
                        <h4 class="fw-bold mb-0">{{ $editingUserId ? __('dashboard.edit_user') : __('dashboard.add_user') }}</h4>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div wire:loading.class="opacity-50" wire:target="save">
                            {{-- Avatar Upload --}}
                            <div class="text-center mb-4">
                                <div class="position-relative d-inline-block">
                                    @if($avatar)
                                        <img src="{{ $avatar->temporaryUrl() }}" class="rounded-circle" style="width:90px;height:90px;object-fit:cover;">
                                    @elseif($editingUserId)
                                        <img src="{{ User::find($editingUserId)?->avatar_url }}" class="rounded-circle" style="width:90px;height:90px;object-fit:cover;">
                                    @else
                                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold fs-2" style="width:90px;height:90px;">
                                            {{ strtoupper(substr($name ?: 'U', 0, 1)) }}
                                        </div>
                                    @endif
                                    <label class="position-absolute bottom-0 end-0 bg-white border rounded-circle p-1 cursor-pointer shadow-sm" style="cursor:pointer;" for="avatarInput">
                                        <i class="bi bi-camera text-primary"></i>
                                    </label>
                                    <input type="file" id="avatarInput" wire:model="avatar" accept="image/*" class="d-none">
                                </div>
                                @error('avatar') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">{{ __('dashboard.name') }}</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.blur="name" />
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">{{ __('dashboard.email') }}</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" wire:model.blur="email" />
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">{{ __('dashboard.password') }} @if($editingUserId) <span class="text-muted small fw-normal">({{ __('dashboard.leave_blank_to_keep') }})</span> @endif</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" wire:model="password" />
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">{{ __('dashboard.confirm_password') }}</label>
                                    <input type="password" class="form-control" wire:model="password_confirmation" />
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="form-label fw-semibold d-block border-bottom pb-2 mb-3">{{ __('dashboard.roles') }}</label>
                                <div class="row g-2">
                                    @foreach($roles as $role)
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" wire:model="selectedRoles" value="{{ $role->name }}" id="role_{{ $role->id }}">
                                            <label class="form-check-label" for="role_{{ $role->id }}">{{ $role->name }}</label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active_user" wire:model="is_active">
                                    <label class="form-check-label fw-semibold" for="is_active_user">{{ __('dashboard.is_active') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pb-4 px-4 bg-white rounded-bottom-4">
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
