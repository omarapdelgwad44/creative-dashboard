<div>
    @section('page_title', __('dashboard.products_management'))

    @teleport('#app-toolbar')
    <div class="d-flex justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="position-relative">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" class="form-control ps-5 rounded-pill" placeholder="{{ __('dashboard.search') }}..." wire:model.live.debounce.300ms="search" style="width: 260px;" />
            </div>
            <select class="form-select rounded-pill" wire:model.live="brandFilter" style="width:170px;">
                <option value="">{{ __('dashboard.all_brands') }}</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                @endforeach
            </select>
            <select class="form-select rounded-pill" wire:model.live="statusFilter" style="width:160px;">
                <option value="">{{ __('dashboard.all_status') }}</option>
                <option value="1">{{ __('dashboard.active') }}</option>
                <option value="0">{{ __('dashboard.inactive') }}</option>
            </select>
        </div>
        <button type="button" class="btn btn-primary rounded-pill px-4" wire:click="openModal">
            <i class="bi bi-plus-lg me-1"></i> {{ __('dashboard.add_product') }}
        </button>
    </div>
    @endteleport

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">{{ __('dashboard.image') }}</th>
                            <th>{{ __('dashboard.product_name') }}</th>
                            <th>{{ __('dashboard.brand') }}</th>
                            <th>{{ __('dashboard.price') }}</th>
                            <th>{{ __('dashboard.status') }}</th>
                            <th>{{ __('dashboard.created_at') }}</th>
                            <th class="text-end pe-4">{{ __('dashboard.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($products as $product)
                            <tr wire:key="product-{{ $product->id }}">
                                <td class="ps-4">
                                    <img src="{{ $product->thumbnail }}" alt="{{ $product->name }}" class="rounded border" style="width:50px;height:50px;object-fit:cover;">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $product->name }}</div>
                                    <div class="text-muted small">#{{ $product->id }}</div>
                                </td>
                                <td>
                                    @if($product->brand)
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2 py-1">
                                            {{ $product->brand->name }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-semibold text-success">${{ number_format($product->price, 2) }}</span>
                                </td>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                                            <i class="bi bi-check-circle me-1"></i>{{ __('dashboard.active') }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2">
                                            <i class="bi bi-x-circle me-1"></i>{{ __('dashboard.inactive') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $product->created_at->format('Y-m-d') }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <button class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="toggleStatus({{ $product->id }})" title="{{ $product->is_active ? __('dashboard.deactivate') : __('dashboard.activate') }}">
                                            <i class="bi bi-{{ $product->is_active ? 'eye-slash' : 'eye' }} text-muted"></i>
                                        </button>
                                        <button class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="openModal({{ $product->id }})">
                                            <i class="bi bi-pencil text-primary"></i>
                                        </button>
                                        <button class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="confirmDeleteProduct({{ $product->id }})">
                                            <i class="bi bi-trash text-danger"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-seam fs-1 d-block mb-3"></i>
                                    {{ __('dashboard.no_records') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-4">
                <div class="text-muted small">
                    {{ __('dashboard.showing') }} {{ $products->firstItem() ?? 0 }} {{ __('dashboard.to') }} {{ $products->lastItem() ?? 0 }} {{ __('dashboard.of') }} {{ $products->total() }} {{ __('dashboard.entries') }}
                </div>
                {{ $products->links() }}
            </div>
        </div>
    </div>

    {{-- Modal --}}
    @if($isModalOpen)
    <div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,0.5);" wire:click.self="closeModal">
        <div class="modal-dialog modal-dialog-centered modal-lg" wire:click.stop>
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <form wire:submit.prevent="save">
                    <div class="modal-header border-bottom-0 pt-4 px-4">
                        <h4 class="fw-bold mb-0">{{ $productId ? __('dashboard.edit_product') : __('dashboard.add_product') }}</h4>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.name_ar') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name_ar') is-invalid @enderror" wire:model="name_ar" dir="rtl">
                                @error('name_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.name_en') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name_en') is-invalid @enderror" wire:model="name_en">
                                @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.brand') }}</label>
                                <select class="form-select @error('brand_id') is-invalid @enderror" wire:model="brand_id">
                                    <option value="">{{ __('dashboard.select_brand') }}</option>
                                    @foreach($brands as $b)
                                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                                    @endforeach
                                </select>
                                @error('brand_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.price') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" wire:model="price">
                                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.description_ar') }}</label>
                                <textarea class="form-control" wire:model="description_ar" rows="3" dir="rtl"></textarea>
                                @error('description_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.description_en') }}</label>
                                <textarea class="form-control" wire:model="description_en" rows="3"></textarea>
                                @error('description_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Images Upload --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">{{ __('dashboard.product_images') }}</label>
                                <div class="border rounded-3 p-3 text-center" style="border-style:dashed!important;cursor:pointer;" onclick="document.getElementById('productImagesInput').click()">
                                    <i class="bi bi-cloud-arrow-up fs-2 text-muted d-block mb-1"></i>
                                    <p class="mb-0 fw-medium small">{{ __('dashboard.drag_drop_images') }}</p>
                                    <p class="text-muted mb-0" style="font-size:12px;">{{ __('dashboard.supported_formats') }}</p>
                                    <input type="file" id="productImagesInput" wire:model="images" multiple class="d-none" accept="image/*">
                                </div>
                                @error('images.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                                {{-- Previews --}}
                                @if($existingImages || $images)
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    @foreach($existingImages as $img)
                                        @php $imgKey = 'existing-' . $img['id']; @endphp
                                        <div class="position-relative product-image-thumb {{ $primaryImageKey === $imgKey ? 'is-primary' : '' }}" style="width:80px;height:80px;">
                                            <img src="{{ $img['url'] }}" class="rounded-3 border w-100 h-100" style="object-fit:cover;" alt="">
                                            <button type="button"
                                                    class="btn btn-light btn-sm position-absolute bottom-0 start-0 p-0 rounded-circle d-flex align-items-center justify-content-center product-image-star"
                                                    style="width:22px;height:22px;font-size:11px;"
                                                    title="{{ __('dashboard.set_as_primary_image') }}"
                                                    wire:click="setPrimaryImage('{{ $imgKey }}')">
                                                <i class="bi bi-star{{ $primaryImageKey === $imgKey ? '-fill text-warning' : '' }}"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 rounded-circle d-flex align-items-center justify-content-center" style="width:22px;height:22px;font-size:11px;" wire:click="removeExistingImage({{ $img['id'] }})">
                                                <i class="bi bi-x"></i>
                                            </button>
                                            @if($primaryImageKey === $imgKey)
                                                <span class="product-image-primary-badge">{{ __('dashboard.primary_image') }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                    @if($images)
                                        @foreach($images as $index => $image)
                                            @php $imgKey = 'new-' . $index; @endphp
                                            <div class="position-relative product-image-thumb {{ $primaryImageKey === $imgKey ? 'is-primary' : '' }}" style="width:80px;height:80px;">
                                                <img src="{{ $image->temporaryUrl() }}" class="rounded-3 border w-100 h-100" style="object-fit:cover;" alt="">
                                                <button type="button"
                                                        class="btn btn-light btn-sm position-absolute bottom-0 start-0 p-0 rounded-circle d-flex align-items-center justify-content-center product-image-star"
                                                        style="width:22px;height:22px;font-size:11px;"
                                                        title="{{ __('dashboard.set_as_primary_image') }}"
                                                        wire:click="setPrimaryImage('{{ $imgKey }}')">
                                                    <i class="bi bi-star{{ $primaryImageKey === $imgKey ? '-fill text-warning' : '' }}"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 rounded-circle d-flex align-items-center justify-content-center" style="width:22px;height:22px;font-size:11px;" wire:click="removeNewImage({{ $index }})">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                                @if($primaryImageKey === $imgKey)
                                                    <span class="product-image-primary-badge">{{ __('dashboard.primary_image') }}</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <p class="text-muted small mt-2 mb-0">
                                    <i class="bi bi-star-fill text-warning me-1"></i>{{ __('dashboard.primary_image_hint') }}
                                </p>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.sort_order') }}</label>
                                <input type="number" class="form-control @error('sort_order') is-invalid @enderror" wire:model="sort_order">
                                @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 d-flex align-items-end pb-1">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="productActiveSwitch" wire:model="is_active">
                                    <label class="form-check-label fw-semibold" for="productActiveSwitch">{{ __('dashboard.is_active') }}</label>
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
