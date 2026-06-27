<?php

namespace App\Livewire\Dashboard\Admin\Faqs;

use App\Http\Requests\FaqRequest;
use App\Models\Faq;
use App\Traits\HasAlerts;
use App\Traits\HasDelete;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class FaqsManagement extends Component
{
    use WithPagination, HasAlerts, HasDelete, AuthorizesRequests;

    public string $search = '';
    public string $statusFilter = 'all';
    public bool $showModal = false;
    public ?int $editingFaqId = null;

    // Form fields
    public array $field_name_translatable = [];
    public array $answer_translatable = [];
    public bool $is_active = true;
    public int $sort_order = 0;

    public function mount(): void
    {
        $locales = config('locales');
        foreach ($locales as $locale) {
            $this->field_name_translatable[$locale] = '';
            $this->answer_translatable[$locale] = '';
        }
    }

    public function openModal(?int $id = null): void
    {
        if ($id) {
            // $this->authorize('update_faqs');
        } else {
            // $this->authorize('create_faqs');
        }

        $this->editingFaqId = $id;
        $this->showModal = true;

        if ($id) {
            $item = Faq::findOrFail($id);
            $locales = config('locales');
            
            foreach ($locales as $locale) {
                $this->field_name_translatable[$locale] = $item->getTranslation('field_name_translatable', $locale) ?? '';
                $this->answer_translatable[$locale] = $item->getTranslation('answer_translatable', $locale) ?? '';
            }
            
            $this->is_active = $item->is_active;
            $this->sort_order = $item->sort_order ?? 0;
        } else {
            $this->resetForm();
        }
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editingFaqId = null;
        $this->resetForm();
    }

    public function resetForm(): void
    {
        $locales = config('locales');
        foreach ($locales as $locale) {
            $this->field_name_translatable[$locale] = '';
            $this->answer_translatable[$locale] = '';
        }
        $this->is_active = true;
        $this->sort_order = 0;
    }

    public function save(): void
    {
        if ($this->editingFaqId) {
            // $this->authorize('update_faqs');
        } else {
            // $this->authorize('create_faqs');
        }

        $request = new FaqRequest();
        $request->merge([
            'field_name_translatable' => $this->field_name_translatable,
            'answer_translatable' => $this->answer_translatable,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
        ]);

        $this->validate($request->rules(), $request->messages(), $request->attributes());

        try {
            if ($this->editingFaqId) {
                $item = Faq::findOrFail($this->editingFaqId);
                $item->update([
                    'field_name_translatable' => $this->field_name_translatable,
                    'answer_translatable' => $this->answer_translatable,
                    'is_active' => $this->is_active,
                    'sort_order' => $this->sort_order ?? 0,
                ]);

                $this->toast('success', __('dashboard.success'), __('dashboard.faqs_updated_successfully'));
            } else {
                Faq::create([
                    'field_name_translatable' => $this->field_name_translatable,
                    'answer_translatable' => $this->answer_translatable,
                    'is_active' => $this->is_active,
                    'sort_order' => $this->sort_order ?? 0,
                ]);

                $this->toast('success', __('dashboard.success'), __('dashboard.faqs_created_successfully'));
            }

            $this->closeModal();
            $this->resetPage();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function toggleStatus(int $id): void
    {
        // $this->authorize('update_faqs');

        try {
            $item = Faq::findOrFail($id);
            $item->update([
                'is_active' => !$item->is_active,
            ]);

            $this->toast('success', __('dashboard.success'), $item->is_active ? __('dashboard.faqs_activated_successfully') : __('dashboard.faqs_deactivated_successfully'));
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function delete(int $id): void
    {
        // $this->authorize('delete_faqs');

        try {
            $item = Faq::findOrFail($id);
            $item->delete();

            $this->toast('success', __('dashboard.success'), __('dashboard.faqs_deleted_successfully'));
            $this->resetPage();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function confirmDeleteFaq(int $id): void
    {
        $item = Faq::findOrFail($id);
        $this->confirmDelete(
            id: $id,
            message: __('dashboard.are_you_sure_delete_faqs', ['name' => $item->getTranslation('field_name_translatable', app()->getLocale())]),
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
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        // $this->authorize('view_faqs');

        $items = Faq::when($this->search, function ($query) {
                $query->where(function ($q) {
                    $locales = config('locales');
                    foreach ($locales as $locale) {
                        $q->orWhereJsonContains("field_name_translatable->{$locale}", $this->search);
                    }
                });
            })
            ->when($this->statusFilter !== 'all', function ($query) {
                $query->where('is_active', $this->statusFilter === 'active');
            })
            ->ordered()
            ->latest()
            ->paginate(10);

        return view('livewire.dashboard.admin.faqs.faqs-management', [
            'items' => $items
        ])->layout('components.layouts.app');
    }
}
