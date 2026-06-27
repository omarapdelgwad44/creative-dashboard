# دليل بناء وحدة جديدة في Dashboard

هذا الدليل يوضح الخطوات الكاملة لبناء وحدة جديدة قابلة للترجمة في Dashboard، مع مثال على وحدة FAQs.

---

## 📋 الخطوات العامة

### 1. إنشاء Model

**الملف:** `app/Models/{ModuleName}.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class {ModuleName} extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        // الحقول القابلة للترجمة
        'field_name_translatable',
        // الحقول العادية
        'field_name',
        'is_active',
        'sort_order',
    ];

    public array $translatable = [
        'field_name_translatable',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Scope للحصول على السجلات النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Scope للترتيب حسب sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
```

**ملاحظات:**
- استخدم `HasTranslations` من Spatie للحقول القابلة للترجمة
- أضف `is_active` و `sort_order` إذا كانت الوحدة تحتاجها
- أضف Scopes حسب الحاجة

---

### 2. إنشاء Migration

**الأمر:**
```bash
php artisan make:migration create_{table_name}_table
```

**الملف:** `database/migrations/{timestamp}_create_{table_name}_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('{table_name}', function (Blueprint $table) {
            $table->id();
            // الحقول القابلة للترجمة (JSON)
            $table->json('field_name_translatable')->nullable();
            // الحقول العادية
            $table->string('field_name')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('{table_name}');
    }
};
```

**تشغيل Migration:**
```bash
php artisan migrate
```

---

### 3. إنشاء Request للتحقق من البيانات

**الملف:** `app/Http/Requests/{ModuleName}Request.php`

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class {ModuleName}Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $locales = config('locales');
        $rules = [];

        // قواعد التحقق للحقول القابلة للترجمة
        foreach ($locales as $locale) {
            $rules["field_name_translatable.{$locale}"] = ['required', 'string', 'max:500'];
        }

        // قواعد التحقق للحقول العادية
        $rules['field_name'] = ['nullable', 'string', 'max:255'];
        $rules['is_active'] = ['boolean'];
        $rules['sort_order'] = ['nullable', 'integer', 'min:0'];

        return $rules;
    }

    public function messages(): array
    {
        $locales = config('locales');
        $messages = [];

        foreach ($locales as $locale) {
            $langName = $locale === 'ar' ? 'العربية' : 'English';
            $messages["field_name_translatable.{$locale}.required"] = __('dashboard.field_name') . " ({$langName}) " . __('validation.required');
            $messages["field_name_translatable.{$locale}.max"] = __('dashboard.field_name') . " ({$langName}) " . __('validation.max.string', ['max' => 500]);
        }

        return $messages;
    }

    public function attributes(): array
    {
        $locales = config('locales');
        $attributes = [];

        foreach ($locales as $locale) {
            $langName = $locale === 'ar' ? 'العربية' : 'English';
            $attributes["field_name_translatable.{$locale}"] = __('dashboard.field_name') . " ({$langName})";
        }

        $attributes['field_name'] = __('dashboard.field_name');
        $attributes['is_active'] = __('dashboard.is_active');
        $attributes['sort_order'] = __('dashboard.sort_order');

        return $attributes;
    }
}
```

---

### 4. إنشاء Livewire Component

**الأمر:**
```bash
php artisan make:livewire Dashboard/Admin/{ModuleName}/{ModuleName}Management
```

**الملف:** `app/Livewire/Dashboard/Admin/{ModuleName}/{ModuleName}Management.php`

```php
<?php

namespace App\Livewire\Dashboard\Admin\{ModuleName};

use App\Http\Requests\{ModuleName}Request;
use App\Models\{ModuleName};
use App\Traits\HasAlerts;
use App\Traits\HasDelete;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class {ModuleName}Management extends Component
{
    use WithPagination, HasAlerts, HasDelete, AuthorizesRequests;

    public string $search = '';
    public string $statusFilter = 'all';
    public bool $showModal = false;
    public ?int $editing{ModuleName}Id = null;

    // Form fields
    public array $field_name_translatable = [];
    public string $field_name = '';
    public bool $is_active = true;
    public int $sort_order = 0;

    public function mount(): void
    {
        $locales = config('locales');
        foreach ($locales as $locale) {
            $this->field_name_translatable[$locale] = '';
        }
    }

    public function openModal(?int $id = null): void
    {
        if ($id) {
            $this->authorize('update_{module_name}');
        } else {
            $this->authorize('create_{module_name}');
        }

        $this->editing{ModuleName}Id = $id;
        $this->showModal = true;

        if ($id) {
            $item = {ModuleName}::findOrFail($id);
            $locales = config('locales');
            
            foreach ($locales as $locale) {
                $this->field_name_translatable[$locale] = $item->getTranslation('field_name_translatable', $locale) ?? '';
            }
            
            $this->field_name = $item->field_name ?? '';
            $this->is_active = $item->is_active;
            $this->sort_order = $item->sort_order ?? 0;
        } else {
            $this->resetForm();
        }
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editing{ModuleName}Id = null;
        $this->resetForm();
    }

    public function resetForm(): void
    {
        $locales = config('locales');
        foreach ($locales as $locale) {
            $this->field_name_translatable[$locale] = '';
        }
        $this->field_name = '';
        $this->is_active = true;
        $this->sort_order = 0;
    }

    public function save(): void
    {
        if ($this->editing{ModuleName}Id) {
            $this->authorize('update_{module_name}');
        } else {
            $this->authorize('create_{module_name}');
        }

        $request = new {ModuleName}Request();
        $request->merge([
            'field_name_translatable' => $this->field_name_translatable,
            'field_name' => $this->field_name,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
        ]);

        $this->validate($request->rules(), $request->messages(), $request->attributes());

        try {
            if ($this->editing{ModuleName}Id) {
                $item = {ModuleName}::findOrFail($this->editing{ModuleName}Id);
                $item->update([
                    'field_name_translatable' => $this->field_name_translatable,
                    'field_name' => $this->field_name,
                    'is_active' => $this->is_active,
                    'sort_order' => $this->sort_order ?? 0,
                ]);

                $this->toast('success', __('dashboard.success'), __('dashboard.{module_name}_updated_successfully'));
            } else {
                {ModuleName}::create([
                    'field_name_translatable' => $this->field_name_translatable,
                    'field_name' => $this->field_name,
                    'is_active' => $this->is_active,
                    'sort_order' => $this->sort_order ?? 0,
                ]);

                $this->toast('success', __('dashboard.success'), __('dashboard.{module_name}_created_successfully'));
            }

            $this->closeModal();
            $this->resetPage();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function toggleStatus(int $id): void
    {
        $this->authorize('update_{module_name}');

        try {
            $item = {ModuleName}::findOrFail($id);
            $item->update([
                'is_active' => !$item->is_active,
            ]);

            $this->toast('success', __('dashboard.success'), $item->is_active ? __('dashboard.{module_name}_activated_successfully') : __('dashboard.{module_name}_deactivated_successfully'));
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function delete(int $id): void
    {
        $this->authorize('delete_{module_name}');

        try {
            $item = {ModuleName}::findOrFail($id);
            $item->delete();

            $this->toast('success', __('dashboard.success'), __('dashboard.{module_name}_deleted_successfully'));
            $this->resetPage();
        } catch (\Exception $e) {
            $this->toast('error', __('dashboard.error'), __('dashboard.operation_failed'));
        }
    }

    public function confirmDelete{ModuleName}(int $id): void
    {
        $item = {ModuleName}::findOrFail($id);
        $this->confirmDelete(
            id: $id,
            message: __('dashboard.are_you_sure_delete_{module_name}', ['name' => $item->getTranslation('field_name_translatable', app()->getLocale())]),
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
        $this->authorize('view_{module_name}');

        $items = {ModuleName}::when($this->search, function ($query) {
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

        return view('livewire.dashboard.admin.{module_name}.{module_name}-management', [
            'items' => $items
        ]);
    }
}
```

---

### 5. إنشاء Views

#### 5.1 الصفحة الرئيسية

**الملف:** `resources/views/livewire/dashboard/admin/{module_name}/{module_name}-management.blade.php`

```blade
<div>
    @teleport('#app-toolbar')
        @include('livewire.dashboard.admin.{module_name}._partials.toolbar')
    @endteleport

    <!--begin::Card-->
    <div class="card shadow-sm">
        <div class="card-body">
            @include('livewire.dashboard.admin.{module_name}._partials.table')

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
        @include('livewire.dashboard.admin.{module_name}._partials.modal')
    @endif
</div>
```

#### 5.2 Toolbar

**الملف:** `resources/views/livewire/dashboard/admin/{module_name}/_partials/toolbar.blade.php`

```blade
<div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
    <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
        <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
            <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                {{ __('dashboard.{module_name}_management') }}
            </h1>
            <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                <li class="breadcrumb-item text-muted">
                    <a href="{{ route('dashboard.index') }}" class="text-muted text-hover-primary">{{ __('dashboard.home') }}</a>
                </li>
                <li class="breadcrumb-item">
                    <span class="bullet bg-gray-500 w-5px h-2px"></span>
                </li>
                <li class="breadcrumb-item text-muted">{{ __('dashboard.{module_name}_management') }}</li>
            </ul>
        </div>
        <div class="d-flex align-items-center gap-2 gap-lg-3">
            <!--begin::Search-->
            <div class="d-flex align-items-center position-relative me-3">
                <i class="ki-duotone ki-magnifier fs-2 position-absolute ms-4">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" 
                       class="form-control form-control-solid w-250px ps-13" 
                       placeholder="{{ __('dashboard.search') }}..."
                       wire:model.live.debounce.300ms="search" />
            </div>
            <!--end::Search-->

            <!--begin::Filter dropdown-->
            <div class="d-flex align-items-center">
                <button type="button" 
                        class="btn btn-sm btn-light btn-flex fw-bold" 
                        data-bs-toggle="dropdown" 
                        data-bs-auto-close="outside"
                        aria-expanded="false">
                    <i class="ki-duotone ki-filter fs-5 text-gray-500 me-1">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    {{ __('dashboard.filter') }}
                </button>
                <div class="dropdown-menu dropdown-menu-end w-300px w-md-325px p-0">
                    <div class="px-7 py-5">
                        <div class="fs-5 fw-bold text-gray-900">{{ __('dashboard.filter_options') }}</div>
                    </div>
                    <div class="separator border-gray-200"></div>
                    <div class="px-7 py-5">
                        <div class="mb-10">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-3">{{ __('dashboard.status') }}</label>
                            <select class="form-select form-select-solid fw-bold" 
                                    wire:model.live="statusFilter">
                                <option value="all">{{ __('dashboard.all_status') }}</option>
                                <option value="active">{{ __('dashboard.active') }}</option>
                                <option value="inactive">{{ __('dashboard.inactive') }}</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" 
                                    class="btn btn-light btn-active-light-primary fw-bold me-2 px-6" 
                                    wire:click="resetFilters"
                                    data-bs-dismiss="dropdown">
                                {{ __('dashboard.reset') }}
                            </button>
                            <button type="button" 
                                    class="btn btn-primary fw-bold px-6" 
                                    data-bs-dismiss="dropdown">
                                {{ __('dashboard.apply') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Filter dropdown-->

            <!--begin::Primary button-->
            @can('create_{module_name}')
            <button type="button" class="btn btn-sm fw-bold btn-primary" wire:click="openModal">
                <i class="bi bi-plus fs-3"></i>
                {{ __('dashboard.add_{module_name}') }}
            </button>
            @endcan
            <!--end::Primary button-->
        </div>
    </div>
</div>
```

#### 5.3 Table

**الملف:** `resources/views/livewire/dashboard/admin/{module_name}/_partials/table.blade.php`

```blade
<div class="table-responsive">
    <table class="table align-middle table-row-dashed fs-6 gy-5">
        <thead>
            <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                <th class="min-w-50px">{{ __('dashboard.sort_order') }}</th>
                <th class="min-w-300px">{{ __('dashboard.field_name') }}</th>
                <th class="min-w-100px">{{ __('dashboard.status') }}</th>
                <th class="min-w-100px">{{ __('dashboard.created_at') }}</th>
                <th class="text-end min-w-100px">{{ __('dashboard.actions') }}</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 fw-semibold">
            @forelse($items as $item)
                <tr wire:key="item-{{ $item->id }}">
                    <td>
                        <span class="badge badge-light-primary">{{ $item->sort_order }}</span>
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="text-gray-800 mb-1">{{ $item->getTranslation('field_name_translatable', app()->getLocale()) }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-{{ $item->is_active ? 'success' : 'danger' }}">
                            {{ $item->is_active ? __('dashboard.active') : __('dashboard.inactive') }}
                        </span>
                    </td>
                    <td>{{ $item->created_at->format('Y-m-d') }}</td>
                    <td class="text-end">
                        @canany(['update_{module_name}', 'delete_{module_name}'])
                        <a href="#" 
                           class="btn btn-light btn-active-light-primary btn-sm" 
                           data-kt-menu-trigger="click" 
                           data-kt-menu-placement="bottom-end">
                            {{ __('dashboard.actions') }}
                            <i class="ki-duotone ki-down fs-5 ms-1">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </a>
                        @endcanany
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-175px py-4" 
                             data-kt-menu="true">
                            @can('update_{module_name}')
                            <div class="menu-item px-3">
                                <a href="#" 
                                   class="menu-link px-3"
                                   wire:click="toggleStatus({{ $item->id }})"
                                   wire:loading.attr="disabled"
                                   wire:target="toggleStatus">
                                    <span wire:loading.class="d-none" wire:target="toggleStatus">
                                        <i class="ki-duotone ki-{{ $item->is_active ? 'eye-slash' : 'eye' }} fs-6 me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            @if($item->is_active)
                                                <span class="path3"></span>
                                            @endif
                                        </i>
                                        {{ $item->is_active ? __('dashboard.deactivate') : __('dashboard.activate') }}
                                    </span>
                                    <span wire:loading.class="d-flex" wire:target="toggleStatus" class="d-none align-items-center">
                                        <span class="spinner-border spinner-border-sm align-middle me-2"></span>
                                        {{ __('dashboard.please_wait') }}
                                    </span>
                                </a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" 
                                   class="menu-link px-3"
                                   wire:click="openModal({{ $item->id }})">
                                    <i class="ki-duotone ki-pencil fs-6 me-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    {{ __('dashboard.edit') }}
                                </a>
                            </div>
                            @endcan
                            @can('delete_{module_name}')
                            <div class="menu-item px-3">
                                <a href="#" 
                                   class="menu-link px-3" 
                                   wire:click="confirmDelete{ModuleName}({{ $item->id }})"
                                   wire:loading.attr="disabled"
                                   wire:target="confirmDelete{ModuleName}">
                                    <span wire:loading.class="d-none" wire:target="confirmDelete{ModuleName}">
                                        <i class="ki-duotone ki-trash fs-6 me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                            <span class="path5"></span>
                                        </i>
                                        {{ __('dashboard.delete') }}
                                    </span>
                                    <span wire:loading.class="d-flex" wire:target="confirmDelete{ModuleName}" class="d-none align-items-center">
                                        <span class="spinner-border spinner-border-sm align-middle me-2"></span>
                                        {{ __('dashboard.please_wait') }}
                                    </span>
                                </a>
                            </div>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-10">
                        <div class="d-flex flex-column align-items-center">
                            <i class="ki-duotone ki-information-5 fs-3x text-gray-400 mb-3">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                            </i>
                            <span>{{ __('dashboard.no_records') }}</span>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
```

#### 5.4 Modal

**الملف:** `resources/views/livewire/dashboard/admin/{module_name}/_partials/modal.blade.php`

```blade
<div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);" wire:click.self="closeModal" wire:key="item-modal-{{ $editing{ModuleName}Id ?? 'new' }}">
    <div class="modal-dialog modal-dialog-centered modal-xl" wire:click.stop>
        <div class="modal-content">
            <form wire:submit.prevent="save" id="kt_modal_add_item_form" wire:key="item-form-{{ $editing{ModuleName}Id ?? 'new' }}">
                <div class="modal-header" id="kt_modal_add_item_header">
                    <h2 class="fw-bold">{{ $editing{ModuleName}Id ? __('dashboard.edit_{module_name}') : __('dashboard.add_{module_name}') }}</h2>
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" wire:click="closeModal">
                        <i class="ki-duotone ki-cross fs-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7 position-relative">
                    <div wire:loading.class="d-flex" wire:target="save" class="d-none position-absolute top-50 start-50 translate-middle w-100 h-100" style="z-index: 9999; background: rgba(255,255,255,0.95); left: 0; top: 0;">
                        <div class="d-flex flex-column align-items-center justify-content-center w-100 h-100">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="visually-hidden">{{ __('dashboard.loading') }}...</span>
                            </div>
                            <span class="text-gray-600 fs-6">{{ __('dashboard.saving') }}...</span>
                        </div>
                    </div>
                    <div wire:loading.class="opacity-50" wire:target="save">
                    @php
                        $locales = config('locales');
                    @endphp

                    <!--begin::Translatable Field-->
                    <div class="fv-row mb-7">
                        <label class="fw-bold fs-6 mb-2">{{ __('dashboard.field_name') }}</label>
                    </div>
                    @foreach($locales as $locale)
                        <div class="fv-row mb-7">
                            <label class="required fw-semibold fs-6 mb-2">
                                {{ __('dashboard.field_name') }} ({{ $locale === 'ar' ? 'العربية' : 'English' }})
                            </label>
                            <input type="text"
                                   name="field_name_translatable.{{ $locale }}"
                                   class="form-control form-control-solid @error('field_name_translatable.' . $locale) is-invalid @enderror"
                                   placeholder="{{ __('dashboard.field_name') }}"
                                   wire:model.blur="field_name_translatable.{{ $locale }}" />
                            @error('field_name_translatable.' . $locale)
                                <div class="fv-plugins-message-container">
                                    <div class="fv-help-block">
                                        <span role="alert">{{ $message }}</span>
                                    </div>
                                </div>
                            @enderror
                        </div>
                    @endforeach
                    <!--end::Translatable Field-->

                    <!--begin::Separator-->
                    <div class="separator separator-dashed my-10"></div>
                    <!--end::Separator-->

                    <!--begin::Additional Settings-->
                    <div class="fv-row mb-7">
                        <label class="fw-bold fs-6 mb-2">{{ __('dashboard.additional_settings') }}</label>
                    </div>
                    <div class="row g-9 mb-7">
                        <div class="col-md-6 fv-row">
                            <label class="fw-semibold fs-6 mb-2">{{ __('dashboard.status') }}</label>
                            <div class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="is_active"
                                       name="is_active"
                                       wire:model="is_active" />
                                <label class="form-check-label fw-semibold" for="is_active">
                                    {{ __('dashboard.is_active') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 fv-row">
                            <label class="fw-semibold fs-6 mb-2">{{ __('dashboard.sort_order') }}</label>
                            <input type="number"
                                   name="sort_order"
                                   class="form-control form-control-solid @error('sort_order') is-invalid @enderror"
                                   placeholder="{{ __('dashboard.sort_order') }}"
                                   wire:model.blur="sort_order"
                                   min="0" />
                            @error('sort_order')
                                <div class="fv-plugins-message-container">
                                    <div class="fv-help-block">
                                        <span role="alert">{{ $message }}</span>
                                    </div>
                                </div>
                            @enderror
                            <div class="form-text">{{ __('dashboard.sort_order_hint') }}</div>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="modal-footer flex-center">
                    <button type="button" class="btn btn-light me-3" wire:click="closeModal" wire:loading.attr="disabled" wire:target="save">
                        {{ __('dashboard.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                        <span wire:loading.remove wire:target="save">
                            {{ __('dashboard.save') }}
                        </span>
                        <span class="d-none" wire:loading.class.remove="d-none" wire:target="save">
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
```

---

### 6. إضافة Routes

**الملف:** `routes/dashboard.php`

```php
use App\Livewire\Dashboard\Admin\{ModuleName}\{ModuleName}Management;

// داخل Route::middleware('role:super_admin|admin')->group(function () {
    Route::middleware('permission:view_{module_name}')->prefix('{module_name}')->name('{module_name}.')->group(function () {
        Route::get('/', {ModuleName}Management::class)->name('index');
    });
// });
```

---

### 7. إضافة الترجمات

#### 7.1 Dashboard Translations

**الملف:** `resources/lang/ar/dashboard.php`

```php
// إضافة الترجمات في المكان المناسب
'{module_name}_management' => 'إدارة {Module Name}',
'add_{module_name}' => 'إضافة {Module Name}',
'edit_{module_name}' => 'تعديل {Module Name}',
'{module_name}_created_successfully' => 'تم إنشاء {Module Name} بنجاح',
'{module_name}_updated_successfully' => 'تم تحديث {Module Name} بنجاح',
'{module_name}_deleted_successfully' => 'تم حذف {Module Name} بنجاح',
'{module_name}_activated_successfully' => 'تم تفعيل {Module Name} بنجاح',
'{module_name}_deactivated_successfully' => 'تم تعطيل {Module Name} بنجاح',
'are_you_sure_delete_{module_name}' => 'هل أنت متأكد من حذف {Module Name} ":name"؟',
```

**الملف:** `resources/lang/en/dashboard.php`

```php
// نفس الترجمات بالإنجليزية
'{module_name}_management' => '{Module Name} Management',
'add_{module_name}' => 'Add {Module Name}',
'edit_{module_name}' => 'Edit {Module Name}',
'{module_name}_created_successfully' => '{Module Name} created successfully',
'{module_name}_updated_successfully' => '{Module Name} updated successfully',
'{module_name}_deleted_successfully' => '{Module Name} deleted successfully',
'{module_name}_activated_successfully' => '{Module Name} activated successfully',
'{module_name}_deactivated_successfully' => '{Module Name} deactivated successfully',
'are_you_sure_delete_{module_name}' => 'Are you sure you want to delete {Module Name} ":name"?',
```

---

### 8. إضافة رابط في Sidebar

**الملف:** `resources/views/components/layouts/dashboard/dashboard/_partials/_sidebars/_admin_sidebar.blade.php`

```blade
<!-- {Module Name} Management -->
@can('view_{module_name}')
<div class="menu-item">
    <a class="menu-link {{ request()->routeIs('dashboard.{module_name}.*') ? 'active' : '' }}"
        href="{{ route('dashboard.{module_name}.index') }}">
        <span class="menu-icon">
            <i class="ki-duotone ki-{icon-name} fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </span>
        <span class="menu-title">{{ __('dashboard.{module_name}_management') }}</span>
    </a>
</div>
@endcan
```

---

### 9. إنشاء Permissions Seeder

**الملف:** `database/seeders/{ModuleName}PermissionsSeeder.php`

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class {ModuleName}PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'view_{module_name}',
            'create_{module_name}',
            'update_{module_name}',
            'delete_{module_name}',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $adminRole = Role::where('name', 'admin')->first();
        $superAdminRole = Role::where('name', 'super_admin')->first();

        if ($adminRole) {
            $adminRole->givePermissionTo($permissions);
        }
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo($permissions);
        }

        $this->command->info('{Module Name} permissions created and assigned to admin and super_admin successfully!');
    }
}
```

**إضافة Seeder إلى DatabaseSeeder:**

**الملف:** `database/seeders/DatabaseSeeder.php`

```php
$this->call([
    // ... other seeders
    {ModuleName}PermissionsSeeder::class,
]);
```

**إضافة Seeder إلى AllSystemPermissionsSeeder (مهم):**

**الملف:** `database/seeders/AllSystemPermissionsSeeder.php`

```php
$this->call([
    // ... other permissions seeders
    {ModuleName}PermissionsSeeder::class,
]);
```

**تشغيل Seeder:**
```bash
php artisan db:seed --class={ModuleName}PermissionsSeeder
```

---

### 10. (اختياري) إنشاء Website Component

إذا كانت الوحدة تحتاج إلى عرض في الموقع:

**الملف:** `app/Livewire/Website/{Section}/{ModuleName}Component.php`

```php
<?php

namespace App\Livewire\Website\{Section};

use App\Models\{ModuleName};
use Livewire\Component;

class {ModuleName}Component extends Component
{
    public function render()
    {
        $items = {ModuleName}::active()->get();

        return view('livewire.website.{section}.{module_name}-component', [
            'items' => $items,
        ]);
    }
}
```

**الملف:** `resources/views/livewire/website/{section}/{module_name}-component.blade.php`

```blade
<section class="{module-name}-section">
    <div class="container">
        @if($items->count() > 0)
            <div class="items-grid">
                @foreach($items as $item)
                    <div class="item-card">
                        <h3>{{ $item->getTranslation('field_name_translatable', app()->getLocale()) }}</h3>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <p class="text-muted">{{ __('website.no_items_available') }}</p>
            </div>
        @endif
    </div>
</section>
```

---

## 📝 ملاحظات مهمة

1. **استبدال الأسماء:**
   - `{ModuleName}` → اسم الـ Class (PascalCase)
   - `{module_name}` → اسم الـ route/view (snake_case)
   - `{table_name}` → اسم الجدول في قاعدة البيانات

2. **الصلاحيات المطلوبة:**
   - `view_{module_name}`
   - `create_{module_name}`
   - `update_{module_name}`
   - `delete_{module_name}`

3. **الحقول القابلة للترجمة:**
   - يجب أن تكون من نوع `json` في Migration
   - يجب إضافتها في `$translatable` array في Model
   - يجب استخدام `getTranslation()` لعرضها

4. **الترتيب:**
   - استخدم `sort_order` لترتيب السجلات
   - استخدم `scopeOrdered()` في Model

5. **الحالة النشطة:**
   - استخدم `is_active` للتحكم في الظهور
   - استخدم `scopeActive()` للحصول على السجلات النشطة فقط

---

## ✅ Checklist

- [ ] Model تم إنشاؤه
- [ ] Migration تم إنشاؤه وتشغيله
- [ ] Request تم إنشاؤه
- [ ] Livewire Component تم إنشاؤه
- [ ] Views تم إنشاؤها (management, toolbar, table, modal)
- [ ] Routes تم إضافتها
- [ ] الترجمات تم إضافتها (ar/en)
- [ ] Sidebar link تم إضافته
- [ ] Permissions Seeder تم إنشاؤه وتشغيله
- [ ] Permissions Seeder تمت إضافته إلى AllSystemPermissionsSeeder
- [ ] (اختياري) Website Component تم إنشاؤه

---

## 🎯 مثال كامل: وحدة FAQs

راجع الملفات التالية كمرجع:
- `app/Models/Faq.php`
- `database/migrations/2026_02_06_143324_create_faqs_table.php`
- `app/Http/Requests/FaqRequest.php`
- `app/Livewire/Dashboard/Admin/Faqs/FaqsManagement.php`
- `resources/views/livewire/dashboard/admin/faqs/`
- `database/seeders/FaqsPermissionsSeeder.php`

---

**آخر تحديث:** 2026-02-06
