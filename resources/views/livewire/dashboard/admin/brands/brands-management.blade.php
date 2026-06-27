<div>
    @section('page_title', __('dashboard.brands_management'))

    @teleport('#app-toolbar')
    <div class="d-flex justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="position-relative">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" class="form-control ps-5 rounded-pill" placeholder="{{ __('dashboard.search') }}..." wire:model.live.debounce.300ms="search" style="width: 260px;" />
            </div>
            <select class="form-select rounded-pill" wire:model.live="statusFilter" style="width:160px;">
                <option value="">{{ __('dashboard.all_status') }}</option>
                <option value="1">{{ __('dashboard.active') }}</option>
                <option value="0">{{ __('dashboard.inactive') }}</option>
            </select>
        </div>
        <button type="button" class="btn btn-primary rounded-pill px-4" wire:click="openModal">
            <i class="bi bi-plus-lg me-1"></i> {{ __('dashboard.add_brand') }}
        </button>
    </div>
    @endteleport

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">{{ __('dashboard.logo') }}</th>
                            <th>{{ __('dashboard.brand_name') }}</th>
                            <th>{{ __('dashboard.website') }}</th>
                            <th>{{ __('dashboard.sort_order') }}</th>
                            <th>{{ __('dashboard.status') }}</th>
                            <th>{{ __('dashboard.created_at') }}</th>
                            <th class="text-end pe-4">{{ __('dashboard.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($brands as $brand)
                            <tr wire:key="brand-{{ $brand->id }}">
                                <td class="ps-4">
                                    <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="rounded-circle border" style="width:42px;height:42px;object-fit:cover;">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $brand->name }}</div>
                                    <div class="text-muted small">#{{ $brand->id }}</div>
                                </td>
                                <td class="text-muted">
                                    @if($brand->website)
                                        <a href="{{ $brand->website }}" target="_blank" class="text-primary text-decoration-none small">
                                            <i class="bi bi-link-45deg"></i> {{ __('dashboard.website') }}
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $brand->sort_order }}</td>
                                <td>
                                    @if($brand->is_active)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                                            <i class="bi bi-check-circle me-1"></i>{{ __('dashboard.active') }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2">
                                            <i class="bi bi-x-circle me-1"></i>{{ __('dashboard.inactive') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $brand->created_at->format('Y-m-d') }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <button class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="toggleStatus({{ $brand->id }})" title="{{ $brand->is_active ? __('dashboard.deactivate') : __('dashboard.activate') }}">
                                            <i class="bi bi-{{ $brand->is_active ? 'eye-slash' : 'eye' }} text-muted"></i>
                                        </button>
                                        <button class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="openModal({{ $brand->id }})">
                                            <i class="bi bi-pencil text-primary"></i>
                                        </button>
                                        <button class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="confirmDeleteBrand({{ $brand->id }})">
                                            <i class="bi bi-trash text-danger"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-tags fs-1 d-block mb-3"></i>
                                    {{ __('dashboard.no_records') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-4">
                <div class="text-muted small">
                    {{ __('dashboard.showing') }} {{ $brands->firstItem() ?? 0 }} {{ __('dashboard.to') }} {{ $brands->lastItem() ?? 0 }} {{ __('dashboard.of') }} {{ $brands->total() }} {{ __('dashboard.entries') }}
                </div>
                {{ $brands->links() }}
            </div>
        </div>
    </div>

    {{-- Modal --}}
    @if($isModalOpen)
    <div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,0.5);" wire:click.self="closeModal">
        <div class="modal-dialog modal-dialog-centered" wire:click.stop>
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <form wire:submit.prevent="save">
                    <div class="modal-header border-bottom-0 pt-4 px-4">
                        <h4 class="fw-bold mb-0">{{ $brandId ? __('dashboard.edit_brand') : __('dashboard.add_brand') }}</h4>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>
                    <div class="modal-body p-4">

                        {{-- Logo Upload --}}
                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                @if($logo)
                                    <img src="{{ $logo->temporaryUrl() }}" class="rounded-circle border" style="width:90px;height:90px;object-fit:cover;">
                                @elseif($existingLogo)
                                    <img src="{{ $existingLogo }}" class="rounded-circle border" style="width:90px;height:90px;object-fit:cover;">
                                @else
                                    <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center text-primary fw-bold fs-2 border" style="width:90px;height:90px;">
                                        <i class="bi bi-shop"></i>
                                    </div>
                                @endif
                                <label class="position-absolute bottom-0 end-0 bg-white border rounded-circle p-1 shadow-sm" style="cursor:pointer;" for="logoInput">
                                    <i class="bi bi-camera text-primary"></i>
                                </label>
                                <input type="file" id="logoInput" wire:model="logo" accept="image/*" class="d-none">
                            </div>
                            <div class="text-muted small mt-2">{{ __('dashboard.click_to_change_logo') }}</div>
                            @error('logo') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">{{ __('dashboard.name_ar') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name_ar') is-invalid @enderror" wire:model="name_ar" dir="rtl">
                                @error('name_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">{{ __('dashboard.name_en') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name_en') is-invalid @enderror" wire:model="name_en">
                                @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">{{ __('dashboard.website') }}</label>
                                <input type="url" class="form-control @error('website') is-invalid @enderror" wire:model="website" placeholder="https://example.com">
                                @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.sort_order') }}</label>
                                <input type="number" class="form-control @error('sort_order') is-invalid @enderror" wire:model="sort_order">
                                @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 d-flex align-items-end pb-1">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="brandActiveSwitch" wire:model="is_active">
                                    <label class="form-check-label fw-semibold" for="brandActiveSwitch">{{ __('dashboard.is_active') }}</label>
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
