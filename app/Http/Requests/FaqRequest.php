<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $locales = config('locales');
        $rules = [];

        foreach ($locales as $locale) {
            $rules["field_name_translatable.{$locale}"] = ['required', 'string', 'max:500'];
            $rules["answer_translatable.{$locale}"] = ['required', 'string'];
        }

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
            
            $messages["answer_translatable.{$locale}.required"] = __('dashboard.answer') . " ({$langName}) " . __('validation.required');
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
            $attributes["answer_translatable.{$locale}"] = __('dashboard.answer') . " ({$langName})";
        }

        $attributes['is_active'] = __('dashboard.is_active');
        $attributes['sort_order'] = __('dashboard.sort_order');

        return $attributes;
    }
}
