<div class="d-flex justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="position-relative">
            <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            <input type="text" class="form-control ps-5 rounded-pill" placeholder="{{ __('dashboard.search') }}..." wire:model.live.debounce.300ms="search" style="width: 300px;" />
        </div>
        
        <select class="form-select rounded-pill" wire:model.live="statusFilter" style="width: 150px;">
            <option value="all">{{ __('dashboard.all_status') }}</option>
            <option value="active">{{ __('dashboard.active') }}</option>
            <option value="inactive">{{ __('dashboard.inactive') }}</option>
        </select>
    </div>

    <div>
        <button type="button" class="btn btn-primary rounded-pill px-4" wire:click="openModal">
            <i class="bi bi-plus-lg me-1"></i> {{ __('dashboard.add_faqs') }}
        </button>
    </div>
</div>
