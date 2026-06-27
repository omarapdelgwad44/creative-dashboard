<div>
    @section('page_title', __('dashboard.faqs_management'))

    @teleport('#app-toolbar')
        @include('livewire.dashboard.admin.faqs._partials.toolbar')
    @endteleport

    <!--begin::Card-->
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            @include('livewire.dashboard.admin.faqs._partials.table')

            <!--begin::Pagination-->
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-5">
                <div class="text-gray-600">
                    {{ __('dashboard.showing') }} {{ $items->firstItem() ?? 0 }} {{ __('dashboard.to') }} {{ $items->lastItem() ?? 0 }} {{ __('dashboard.of') }} {{ $items->total() }} {{ __('dashboard.entries') }}
                </div>
                <div>
                    {{ $items->links() }}
                </div>
            </div>
            <!--end::Pagination-->
        </div>
    </div>
    <!--end::Card-->

    @if($showModal)
        @include('livewire.dashboard.admin.faqs._partials.modal')
    @endif
</div>
