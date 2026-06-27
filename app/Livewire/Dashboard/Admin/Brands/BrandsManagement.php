<?php

namespace App\Livewire\Dashboard\Admin\Brands;

use App\Models\Brand;
use App\Traits\HasAlerts;
use App\Traits\HasDelete;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class BrandsManagement extends Component
{
    use WithPagination, HasAlerts, HasDelete, WithFileUploads;

    public $search = '';
    public $statusFilter = '';

    public $brandId;

    #[Rule('required|string|max:255')]
    public $name_ar = '';

    #[Rule('required|string|max:255')]
    public $name_en = '';

    #[Rule('nullable|url|max:255')]
    public $website = '';

    #[Rule('nullable|image|max:2048')]
    public $logo;

    public $existingLogo = null;
    public $is_active = true;
    public $sort_order = 0;

    public $isModalOpen = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['brandId', 'name_ar', 'name_en', 'website', 'logo', 'existingLogo', 'is_active', 'sort_order']);

        if ($id) {
            $brand = Brand::findOrFail($id);
            $this->brandId = $brand->id;
            $this->name_ar = $brand->getTranslation('name', 'ar', false);
            $this->name_en = $brand->getTranslation('name', 'en', false);
            $this->website = $brand->website;
            $this->is_active = $brand->is_active;
            $this->sort_order = $brand->sort_order;
            $this->existingLogo = $brand->logo_url;
        }

        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->reset(['brandId', 'name_ar', 'name_en', 'website', 'logo', 'existingLogo', 'is_active', 'sort_order']);
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();

        try {
            $data = [
                'name' => [
                    'ar' => $this->name_ar,
                    'en' => $this->name_en,
                ],
                'website' => $this->website,
                'is_active' => $this->is_active,
                'sort_order' => $this->sort_order,
            ];

            if ($this->brandId) {
                $brand = Brand::findOrFail($this->brandId);
                $brand->update($data);
                $message = __('dashboard.brand_updated_successfully');
            } else {
                $brand = Brand::create($data);
                $message = __('dashboard.brand_created_successfully');
            }

            if ($this->logo) {
                $brand->clearMediaCollection('logo');
                $brand->addMedia($this->logo->getRealPath())
                    ->usingName($this->logo->getClientOriginalName())
                    ->usingFileName($this->logo->getClientOriginalName())
                    ->toMediaCollection('logo');
            }

            $this->toast('success', __('dashboard.success'), $message);
            $this->closeModal();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function toggleStatus(int $id): void
    {
        try {
            $brand = Brand::findOrFail($id);
            $brand->update(['is_active' => !$brand->is_active]);
            
            $this->toast('success', __('dashboard.success'), $brand->is_active 
                ? __('dashboard.brand_activated_successfully') 
                : __('dashboard.brand_deactivated_successfully'));
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function confirmDeleteBrand(int $id): void
    {
        $brand = Brand::findOrFail($id);
        $this->confirmDelete(
            $id,
            __('dashboard.are_you_sure_delete_brand', ['name' => $brand->name]),
            __('dashboard.confirm_delete'),
            __('dashboard.delete'),
            __('dashboard.cancel'),
            'warning',
            'delete'
        );
    }

    public function delete(int $id): void
    {
        try {
            $brand = Brand::findOrFail($id);
            $brand->delete();
            $this->toast('success', __('dashboard.success'), __('dashboard.brand_deleted_successfully'));
            $this->resetPage();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function render()
    {
        $query = Brand::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->statusFilter !== '') {
            $query->where('is_active', $this->statusFilter);
        }

        $brands = $query->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.dashboard.admin.brands.brands-management', [
            'brands' => $brands
        ]);
    }
}
