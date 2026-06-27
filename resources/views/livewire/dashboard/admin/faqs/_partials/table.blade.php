<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th class="ps-4">{{ __('dashboard.sort_order') }}</th>
                <th>{{ __('dashboard.field_name') }}</th>
                <th>{{ __('dashboard.status') }}</th>
                <th>{{ __('dashboard.created_at') }}</th>
                <th class="text-end pe-4">{{ __('dashboard.actions') }}</th>
            </tr>
        </thead>
        <tbody class="border-top-0">
            @forelse($items as $item)
                <tr wire:key="item-{{ $item->id }}">
                    <td class="ps-4">
                        <span class="badge bg-light text-primary fs-6">{{ $item->sort_order }}</span>
                    </td>
                    <td>
                        <div class="fw-bold text-dark">{{ $item->getTranslation('field_name_translatable', app()->getLocale()) }}</div>
                    </td>
                    <td>
                        @if($item->is_active)
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                                <i class="bi bi-check-circle me-1"></i> {{ __('dashboard.active') }}
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2">
                                <i class="bi bi-x-circle me-1"></i> {{ __('dashboard.inactive') }}
                            </span>
                        @endif
                    </td>
                    <td class="text-muted">{{ $item->created_at->format('Y-m-d') }}</td>
                    <td class="text-end pe-4">
                        <div class="d-flex align-items-center justify-content-end gap-1">
                            <button type="button" class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="toggleStatus({{ $item->id }})">
                                <i class="bi bi-{{ $item->is_active ? 'eye-slash' : 'eye' }} text-muted"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="openModal({{ $item->id }})">
                                <i class="bi bi-pencil text-primary"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-icon btn-light rounded-circle" wire:click="confirmDeleteFaq({{ $item->id }})">
                                <i class="bi bi-trash text-danger"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                        {{ __('dashboard.no_records') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
