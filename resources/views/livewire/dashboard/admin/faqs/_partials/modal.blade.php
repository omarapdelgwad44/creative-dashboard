<div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);" wire:click.self="closeModal" wire:key="item-modal-{{ $editingFaqId ?? 'new' }}">
    <div class="modal-dialog modal-dialog-centered modal-lg" wire:click.stop>
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <form wire:submit.prevent="save">
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h4 class="fw-bold">{{ $editingFaqId ? __('dashboard.edit_faqs') : __('dashboard.add_faqs') }}</h4>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <div class="modal-body p-4 position-relative">
                    <div wire:loading.class="opacity-50" wire:target="save">
                        @php
                            $locales = config('locales');
                        @endphp

                        @foreach($locales as $locale)
                            <div class="mb-4 bg-light p-4 rounded-3 border">
                                <h6 class="fw-bold mb-3 text-primary border-bottom pb-2">
                                    {{ $locale === 'ar' ? 'العربية (Arabic)' : 'English' }}
                                </h6>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        {{ __('dashboard.field_name') }}
                                    </label>
                                    <input type="text"
                                           class="form-control @error('field_name_translatable.' . $locale) is-invalid @enderror"
                                           wire:model.blur="field_name_translatable.{{ $locale }}" />
                                    @error('field_name_translatable.' . $locale)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-2">
                                    <label class="form-label fw-semibold">
                                        {{ __('dashboard.answer') }}
                                    </label>
                                    <textarea class="form-control @error('answer_translatable.' . $locale) is-invalid @enderror"
                                              wire:model.blur="answer_translatable.{{ $locale }}" rows="3"></textarea>
                                    @error('answer_translatable.' . $locale)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endforeach

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="is_active" wire:model="is_active">
                                    <label class="form-check-label fw-semibold" for="is_active">{{ __('dashboard.is_active') }}</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.sort_order') }}</label>
                                <input type="number" class="form-control @error('sort_order') is-invalid @enderror" wire:model.blur="sort_order" min="0" />
                                @error('sort_order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 bg-white rounded-bottom-4">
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
