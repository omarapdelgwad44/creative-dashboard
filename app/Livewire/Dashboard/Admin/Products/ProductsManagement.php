<?php

namespace App\Livewire\Dashboard\Admin\Products;

use App\Models\Brand;
use App\Models\Product;
use App\Traits\HasAlerts;
use App\Traits\HasDelete;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class ProductsManagement extends Component
{
    use WithPagination, HasAlerts, HasDelete, WithFileUploads;

    public $search = '';
    public $statusFilter = '';
    public $brandFilter = '';

    public $productId;

    #[Rule('required|string|max:255')]
    public $name_ar = '';

    #[Rule('required|string|max:255')]
    public $name_en = '';

    #[Rule('nullable|string')]
    public $description_ar = '';

    #[Rule('nullable|string')]
    public $description_en = '';

    #[Rule('required|numeric|min:0')]
    public $price = 0;

    #[Rule('nullable|exists:brands,id')]
    public $brand_id = null;

    #[Rule(['images.*' => 'image|max:2048'])]
    public $images = [];

    public $existingImages = [];
    public $imagesToDelete = [];
    public ?string $primaryImageKey = null;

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
        $this->reset([
            'productId', 'name_ar', 'name_en', 'description_ar', 'description_en',
            'price', 'brand_id', 'images', 'existingImages', 'imagesToDelete',
            'primaryImageKey', 'is_active', 'sort_order',
        ]);

        if ($id) {
            $product = Product::findOrFail($id);
            $this->productId = $product->id;
            $this->name_ar = $product->getTranslation('name', 'ar', false);
            $this->name_en = $product->getTranslation('name', 'en', false);
            $this->description_ar = $product->getTranslation('description', 'ar', false);
            $this->description_en = $product->getTranslation('description', 'en', false);
            $this->price = $product->price;
            $this->brand_id = $product->brand_id;
            $this->is_active = $product->is_active;
            $this->sort_order = $product->sort_order;

            $mediaItems = $product->getMedia('images')->sortBy('order_column');

            $this->existingImages = $mediaItems->map(function ($media) {
                return [
                    'id'  => $media->id,
                    'url' => Product::previewUrl($media),
                ];
            })->values()->toArray();

            $primary = $product->getPrimaryMedia();
            $this->primaryImageKey = $primary ? 'existing-' . $primary->id : null;
        }

        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->reset([
            'productId', 'name_ar', 'name_en', 'description_ar', 'description_en',
            'price', 'brand_id', 'images', 'existingImages', 'imagesToDelete',
            'primaryImageKey', 'is_active', 'sort_order',
        ]);
        $this->resetValidation();
    }

    public function setPrimaryImage(string $key): void
    {
        $this->primaryImageKey = $key;
    }

    public function removeExistingImage($mediaId)
    {
        $this->imagesToDelete[] = $mediaId;
        $this->existingImages = array_values(array_filter(
            $this->existingImages,
            fn ($img) => $img['id'] != $mediaId
        ));

        if ($this->primaryImageKey === 'existing-' . $mediaId) {
            $this->primaryImageKey = ! empty($this->existingImages)
                ? 'existing-' . $this->existingImages[0]['id']
                : (! empty($this->images) ? 'new-0' : null);
        }
    }

    public function removeNewImage($index)
    {
        array_splice($this->images, $index, 1);
        $this->images = array_values($this->images);

        if ($this->primaryImageKey === 'new-' . $index) {
            $this->primaryImageKey = ! empty($this->existingImages)
                ? 'existing-' . $this->existingImages[0]['id']
                : (! empty($this->images) ? 'new-0' : null);
        } elseif (str_starts_with((string) $this->primaryImageKey, 'new-')) {
            $primaryIndex = (int) substr($this->primaryImageKey, 4);
            if ($primaryIndex > $index) {
                $this->primaryImageKey = 'new-' . ($primaryIndex - 1);
            }
        }
    }

    public function updatedImages(): void
    {
        if ($this->primaryImageKey === null && ! empty($this->images)) {
            $this->primaryImageKey = 'new-0';
        }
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
                'description' => [
                    'ar' => $this->description_ar,
                    'en' => $this->description_en,
                ],
                'price' => $this->price,
                'brand_id' => $this->brand_id ?: null,
                'is_active' => $this->is_active,
                'sort_order' => $this->sort_order,
            ];

            if ($this->productId) {
                $product = Product::findOrFail($this->productId);
                $product->update($data);
                $message = __('dashboard.product_updated_successfully');

                if (! empty($this->imagesToDelete)) {
                    $product->media()->whereIn('id', $this->imagesToDelete)->delete();
                }
            } else {
                $product = Product::create($data);
                $message = __('dashboard.product_created_successfully');
            }

            $newMediaIds = [];
            if (! empty($this->images)) {
                foreach ($this->images as $image) {
                    $media = $product->addMedia($image->getRealPath())
                        ->usingName($image->getClientOriginalName())
                        ->usingFileName($image->getClientOriginalName())
                        ->toMediaCollection('images');
                    $newMediaIds[] = $media->id;
                }
            }

            $this->syncPrimaryImage($product, $newMediaIds);

            $this->toast('success', __('dashboard.success'), $message);
            $this->closeModal();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    private function syncPrimaryImage(Product $product, array $newMediaIds = []): void
    {
        $images = $product->fresh()->getMedia('images');

        if ($images->isEmpty()) {
            return;
        }

        $primaryId = $this->resolvePrimaryMediaId($newMediaIds, $images);

        foreach ($images as $media) {
            $media->setCustomProperty('is_primary', $media->id === $primaryId);
            $media->save();
        }
    }

    private function resolvePrimaryMediaId(array $newMediaIds, $images): int
    {
        if ($this->primaryImageKey) {
            if (str_starts_with($this->primaryImageKey, 'existing-')) {
                $id = (int) substr($this->primaryImageKey, 9);
                if ($images->contains('id', $id)) {
                    return $id;
                }
            }

            if (str_starts_with($this->primaryImageKey, 'new-')) {
                $index = (int) substr($this->primaryImageKey, 4);
                if (isset($newMediaIds[$index])) {
                    return $newMediaIds[$index];
                }
            }
        }

        $existingPrimary = $images->first(fn ($media) => $media->getCustomProperty('is_primary'));

        return $existingPrimary?->id ?? $images->first()->id;
    }

    public function toggleStatus(int $id): void
    {
        try {
            $product = Product::findOrFail($id);
            $product->update(['is_active' => ! $product->is_active]);

            $this->toast('success', __('dashboard.success'), $product->is_active
                ? __('dashboard.product_activated_successfully')
                : __('dashboard.product_deactivated_successfully'));
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function confirmDeleteProduct(int $id): void
    {
        $product = Product::findOrFail($id);
        $this->confirmDelete(
            $id,
            __('dashboard.are_you_sure_delete_product', ['name' => $product->name]),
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
            $product = Product::findOrFail($id);
            $product->delete();
            $this->toast('success', __('dashboard.success'), __('dashboard.product_deleted_successfully'));
            $this->resetPage();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function render()
    {
        $query = Product::with('brand');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->statusFilter !== '') {
            $query->where('is_active', $this->statusFilter);
        }

        if ($this->brandFilter !== '') {
            $query->where('brand_id', $this->brandFilter);
        }

        $products = $query->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $brands = Brand::orderBy('sort_order', 'asc')->get();

        return view('livewire.dashboard.admin.products.products-management', [
            'products' => $products,
            'brands' => $brands,
        ]);
    }
}
