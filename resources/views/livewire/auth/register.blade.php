<div>
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark mb-2">Create Account</h2>
        <p class="text-muted">Join us and start managing your business</p>
    </div>

    <form wire:submit.prevent="register">
        
        <!-- Avatar Upload -->
        <div class="text-center mb-4">
            <div class="avatar-upload-wrapper">
                <label for="avatarUpload">
                    @if($avatar)
                        <img src="{{ $avatar->temporaryUrl() }}" alt="Avatar Preview">
                    @else
                        <div class="avatar-placeholder bg-light text-muted">
                            <i class="bi bi-person fs-1"></i>
                        </div>
                    @endif
                    <div class="avatar-upload-btn">
                        <i class="bi bi-camera-fill"></i>
                    </div>
                </label>
                <input type="file" id="avatarUpload" wire:model="avatar" class="d-none" accept="image/jpeg,image/png,image/jpg">
            </div>
            @error('avatar') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
            <div wire:loading wire:target="avatar" class="small text-primary mt-2">Uploading...</div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Full Name</label>
            <div class="position-relative">
                <input type="text" wire:model.defer="name" class="form-control @error('name') is-invalid @enderror" placeholder="John Doe">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Email Address</label>
            <div class="position-relative">
                <input type="email" wire:model.defer="email" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold mb-0">Password</label>
            <div class="position-relative">
                <input type="password" wire:model.defer="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold mb-0">Confirm Password</label>
            <div class="position-relative">
                <input type="password" wire:model.defer="password_confirmation" class="form-control" placeholder="••••••••">
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-4 py-3">
            <span wire:loading.remove wire:target="register">Create Account</span>
            <span wire:loading wire:target="register" class="spinner-border spinner-border-sm" role="status"></span>
        </button>

        <div class="text-center">
            <span class="text-muted">Already have an account?</span>
            <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold ms-1">Sign in</a>
        </div>
    </form>
</div>
