<div>
    @use('Illuminate\Support\Facades\Storage')
    @use('App\Support\ThemeColors')
    @use('App\Support\BrandFavicon')
    @section('page_title', __('dashboard.general_settings'))

    <div class="row justify-content-center mt-4">
        <div class="col-lg-9">
            <form wire:submit.prevent="save">
                {{-- Site Info --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom rounded-top-4 py-3 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-globe me-2 text-primary"></i>{{ __('dashboard.site_info') }}
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.site_name') }}</label>
                                <input type="text" class="form-control @error('site_name') is-invalid @enderror" wire:model.blur="site_name">
                                @error('site_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.site_email') }}</label>
                                <input type="email" class="form-control @error('site_email') is-invalid @enderror" wire:model.blur="site_email">
                                @error('site_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.site_phone') }}</label>
                                <input type="text" class="form-control @error('site_phone') is-invalid @enderror" wire:model.blur="site_phone">
                                @error('site_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">{{ __('dashboard.site_description') }}</label>
                                <textarea class="form-control @error('site_description') is-invalid @enderror" rows="3" wire:model.blur="site_description"></textarea>
                                @error('site_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Brand Identity --}}
                            <div class="col-12 mt-2">
                                <label class="form-label fw-semibold">{{ __('dashboard.brand_identity') }}</label>
                                {{-- Live Preview --}}
                                <div class="d-flex align-items-center gap-2 p-3 rounded-3 mb-3" style="background: var(--primary-ultra); border: 1px solid var(--primary-glow);">
                                    <i class="bi {{ $brand_icon }} text-primary fs-3"></i>
                                    <span style="font-size: 1.1rem;">{{ $brand_name_1 }}<strong class="text-primary">{{ $brand_name_2 }}</strong></span>
                                    <span class="ms-2 badge" style="background: var(--primary); opacity:0.7; font-size:10px;">Preview</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small">{{ __('dashboard.brand_name_1') }}</label>
                                        <input type="text" class="form-control @error('brand_name_1') is-invalid @enderror" wire:model.live="brand_name_1" placeholder="Creative">
                                        @error('brand_name_1') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small">{{ __('dashboard.brand_name_2') }}</label>
                                        <input type="text" class="form-control @error('brand_name_2') is-invalid @enderror" wire:model.live="brand_name_2" placeholder="Dash">
                                        @error('brand_name_2') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small">{{ __('dashboard.brand_icon') }}</label>
                                        <select class="form-select @error('brand_icon') is-invalid @enderror" wire:model.live="brand_icon">
                                            <option value="bi-lightning-charge-fill">⚡ Lightning</option>
                                            <option value="bi-rocket-takeoff-fill">🚀 Rocket</option>
                                            <option value="bi-gem">💎 Gem</option>
                                            <option value="bi-stars">✨ Stars</option>
                                            <option value="bi-fire">🔥 Fire</option>
                                            <option value="bi-cpu-fill">💻 CPU</option>
                                            <option value="bi-hexagon-fill">⬡ Hexagon</option>
                                            <option value="bi-shield-fill-check">🛡️ Shield</option>
                                            <option value="bi-award-fill">🏆 Award</option>
                                            <option value="bi-infinity">∞ Infinity</option>
                                        </select>
                                        @error('brand_icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Site Logo --}}
                            <div class="col-md-6 mt-4">
                                <label class="form-label fw-semibold">{{ __('dashboard.site_logo') }}</label>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded p-2 border" style="width:60px; height:60px;">
                                        @if($site_logo_upload)
                                            <img src="{{ $site_logo_upload->temporaryUrl() }}" class="w-100 h-100 object-fit-contain">
                                        @elseif($site_logo)
                                            <img src="{{ Storage::url($site_logo) }}" class="w-100 h-100 object-fit-contain">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image"></i></div>
                                        @endif
                                    </div>
                                    <input type="file" class="form-control @error('site_logo_upload') is-invalid @enderror" wire:model="site_logo_upload" accept="image/*">
                                </div>
                                @error('site_logo_upload') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            
                            {{-- Site Favicon --}}
                            <div class="col-md-6 mt-4">
                                <label class="form-label fw-semibold">{{ __('dashboard.site_favicon') }}</label>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded p-2 border" style="width:60px; height:60px;">
                                        @if($site_favicon_upload)
                                            <img src="{{ $site_favicon_upload->temporaryUrl() }}" class="w-100 h-100 object-fit-contain">
                                        @elseif($site_favicon)
                                            <img src="{{ Storage::url($site_favicon) }}" class="w-100 h-100 object-fit-contain">
                                        @else
                                            <img src="{{ BrandFavicon::dataUri($brand_icon, $theme_color) }}" class="w-100 h-100 object-fit-contain" alt="">
                                        @endif
                                    </div>
                                    <input type="file" class="form-control @error('site_favicon_upload') is-invalid @enderror" wire:model="site_favicon_upload" accept=".ico,.png,.jpg,.svg,.webp">
                                </div>
                                @error('site_favicon_upload') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            {{-- Auth Cover Image --}}
                            <div class="col-12 mt-2">
                                <label class="form-label fw-semibold">{{ __('dashboard.auth_cover_image') }}</label>
                                <p class="text-muted small mb-2">{{ __('dashboard.auth_cover_image_hint') }}</p>
                                <div class="d-flex align-items-start gap-3 flex-wrap">
                                    <div class="rounded-3 border overflow-hidden bg-light" style="width:160px;height:100px;">
                                        @if($auth_cover_upload)
                                            <img src="{{ $auth_cover_upload->temporaryUrl() }}" class="w-100 h-100" style="object-fit:cover;" alt="">
                                        @elseif($auth_cover_image)
                                            <img src="{{ Storage::url($auth_cover_image) }}" class="w-100 h-100" style="object-fit:cover;" alt="">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted small px-2 text-center">{{ __('dashboard.auth_cover_default') }}</div>
                                        @endif
                                    </div>
                                    <input type="file" class="form-control @error('auth_cover_upload') is-invalid @enderror" wire:model="auth_cover_upload" accept="image/jpeg,image/png,image/jpg,image/webp">
                                </div>
                                @error('auth_cover_upload') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- System Settings --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom rounded-top-4 py-3 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-gear me-2 text-primary"></i>{{ __('dashboard.system_settings') }}
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light">
                            <div>
                                <div class="fw-semibold">{{ __('dashboard.maintenance_mode') }}</div>
                                <div class="text-muted small">{{ __('dashboard.maintenance_mode_hint') }}</div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" wire:model="maintenance_mode" style="width:50px;height:25px;">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Appearance / Theme --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom rounded-top-4 py-3 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-palette me-2 text-primary"></i>{{ __('dashboard.appearance') }}
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            {{-- Font Family --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold d-block mb-3">{{ __('dashboard.font_family') }}</label>
                                <select class="form-select @error('font_family') is-invalid @enderror" wire:model="font_family" onchange="previewFont(this.value)">
                                    <option value="inter">Inter (Default)</option>
                                    <option value="cairo">Cairo (Arabic)</option>
                                    <option value="roboto">Roboto</option>
                                    <option value="poppins">Poppins</option>
                                    <option value="outfit">Outfit</option>
                                    <option value="nunito">Nunito</option>
                                </select>
                                @error('font_family') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Background Pattern --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold d-block mb-3">{{ __('dashboard.bg_pattern') }}</label>
                                <select class="form-select @error('bg_pattern') is-invalid @enderror" wire:model="bg_pattern" onchange="document.documentElement.setAttribute('data-pattern', this.value)">
                                    <option value="none">None</option>
                                    <option value="dots">Dots</option>
                                    <option value="waves">Waves</option>
                                    <option value="grid">Grid</option>
                                    <option value="geometric">Geometric</option>
                                    <option value="particles">Particles</option>
                                </select>
                                @error('bg_pattern') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Theme Color --}}
                            <div class="col-12 mt-4">
                                <label class="form-label fw-semibold d-block mb-3">{{ __('dashboard.theme_color') }}</label>
                                <div class="d-flex flex-wrap gap-3 theme-color-swatches">
                                    @foreach(ThemeColors::swatches() as $color => $hex)
                                    <label style="cursor: pointer;"
                                           wire:click="$set('theme_color', '{{ $color }}')"
                                           onclick="window.selectThemeColor('{{ $color }}')">
                                        <input type="radio"
                                               class="d-none"
                                               name="theme_color_picker"
                                               value="{{ $color }}"
                                               @checked($theme_color === $color)>
                                        <div class="color-circle d-flex align-items-center justify-content-center rounded-circle border border-2 shadow-sm"
                                             style="width: 40px; height: 40px; background-color: {{ $hex }}; {{ $theme_color === $color ? 'border-color: #fff !important; outline: 2px solid ' . $hex . ';' : 'border-color: transparent !important;' }}">
                                            @if($theme_color === $color)
                                            <i class="bi bi-check text-white fs-4"></i>
                                            @endif
                                        </div>
                                    </label>
                                    @endforeach
                                </div>

                                @error('theme_color') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-2" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="save">
                            <i class="bi bi-check2 me-1"></i>{{ __('dashboard.save_settings') }}
                        </span>
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.selectThemeColor = function(colorName) {
            if (typeof window.applyThemeColor === 'function') {
                window.applyThemeColor(colorName);
            }
        };

        function previewFont(fontFamily) {
            const googleFonts = {
                'inter': 'Inter:wght@300;400;500;600;700;800',
                'cairo': 'Cairo:wght@300;400;500;600;700;800',
                'roboto': 'Roboto:wght@300;400;500;700',
                'poppins': 'Poppins:wght@300;400;500;600;700',
                'outfit': 'Outfit:wght@300;400;500;600;700;800',
                'nunito': 'Nunito:wght@300;400;500;600;700;800'
            };
            
            let link = document.getElementById('google-font-link');
            if(link && googleFonts[fontFamily]) {
                link.href = 'https://fonts.googleapis.com/css2?family=' + googleFonts[fontFamily] + '&display=swap';
            }
            
            const fontName = fontFamily.charAt(0).toUpperCase() + fontFamily.slice(1);
            const fallback = fontFamily === 'cairo' ? 'sans-serif' : '-apple-system, sans-serif';
            document.documentElement.style.setProperty('--app-font', `'${fontName}', ${fallback}`);
        }
    </script>
</div>
