<div>
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark mb-2">Welcome Back</h2>
        <p class="text-muted">Sign in to your account</p>
    </div>

    <form wire:submit.prevent="login">
        <div class="mb-4">
            <label class="form-label fw-semibold">Email Address</label>
            <div class="position-relative">
                <input type="email" wire:model.defer="email" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label fw-semibold mb-0">Password</label>
                <a href="#" class="text-primary text-decoration-none small fw-semibold">Forgot Password?</a>
            </div>
            <div class="position-relative">
                <input type="password" wire:model.defer="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4 form-check">
            <input type="checkbox" wire:model.defer="remember" class="form-check-input" id="rememberMe">
            <label class="form-check-label text-muted" for="rememberMe">Remember me</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-4 py-3">
            <span wire:loading.remove wire:target="login">Sign In</span>
            <span wire:loading wire:target="login" class="spinner-border spinner-border-sm" role="status"></span>
        </button>

        <div class="text-center">
            <span class="text-muted">Don't have an account?</span>
            <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-semibold ms-1">Create one</a>
        </div>
    </form>
</div>
