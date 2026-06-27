<div>
    @section('page_title', __('dashboard.my_profile'))

    <div class="row justify-content-center mt-4">
        <div class="col-lg-9">

            {{-- Profile Header Card --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden profile-card">
                <div class="profile-header-bg"></div>
                <div class="card-body profile-header-body">
                    <div class="profile-header-inner">
                        <div class="profile-avatar-wrap">
                            @if($avatar)
                                <img src="{{ $avatar->temporaryUrl() }}" class="rounded-circle border border-4 border-white shadow profile-avatar" alt="">
                            @else
                                <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle border border-4 border-white shadow profile-avatar" alt="">
                            @endif
                        </div>
                        <div class="profile-info">
                            <h4 class="fw-bold mb-1">{{ auth()->user()->name }}</h4>
                            <p class="text-muted mb-2">{{ auth()->user()->email }}</p>
                            <div>
                                @foreach(auth()->user()->roles as $role)
                                    <span class="badge bg-primary-subtle rounded-pill px-3">{{ $role->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabs --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom rounded-top-4 pt-3 pb-0">
                    <ul class="nav nav-tabs border-0">
                        <li class="nav-item">
                            <button class="nav-link fw-semibold {{ $activeTab === 'info' ? 'active border-primary text-primary' : 'text-muted' }}" wire:click="$set('activeTab','info')">
                                <i class="bi bi-person me-2"></i>{{ __('dashboard.personal_info') }}
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-semibold {{ $activeTab === 'password' ? 'active border-primary text-primary' : 'text-muted' }}" wire:click="$set('activeTab','password')">
                                <i class="bi bi-lock me-2"></i>{{ __('dashboard.change_password') }}
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-4">

                    {{-- Info Tab --}}
                    @if($activeTab === 'info')
                    <form wire:submit.prevent="updateInfo">
                        <div class="text-center mb-4 fade-in-up">
                            <label class="avatar-upload-wrapper">
                                @if ($avatar)
                                    <img src="{{ $avatar->temporaryUrl() }}" alt="Avatar Preview">
                                @else
                                    <img src="{{ auth()->user()->avatar_url }}" alt="Avatar">
                                @endif
                                <div class="avatar-upload-btn">
                                    <i class="bi bi-camera-fill"></i>
                                </div>
                                <input type="file" wire:model="avatar" class="d-none" accept="image/*">
                            </label>
                            <div class="mt-2 small text-muted">{{ __('dashboard.click_to_change_avatar') }}</div>
                            @error('avatar') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.name') }}</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.blur="name">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.email') }}</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" wire:model.blur="email">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary rounded-pill px-5" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="updateInfo">{{ __('dashboard.save_changes') }}</span>
                                <span wire:loading wire:target="updateInfo" class="spinner-border spinner-border-sm"></span>
                            </button>
                        </div>
                    </form>
                    @endif

                    {{-- Password Tab --}}
                    @if($activeTab === 'password')
                    <form wire:submit.prevent="updatePassword">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">{{ __('dashboard.current_password') }}</label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" wire:model="current_password">
                                @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.new_password') }}</label>
                                <input type="password" class="form-control @error('new_password') is-invalid @enderror" wire:model="new_password">
                                @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('dashboard.confirm_new_password') }}</label>
                                <input type="password" class="form-control" wire:model="new_password_confirmation">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary rounded-pill px-5" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="updatePassword">{{ __('dashboard.update_password') }}</span>
                                <span wire:loading wire:target="updatePassword" class="spinner-border spinner-border-sm"></span>
                            </button>
                        </div>
                    </form>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>
