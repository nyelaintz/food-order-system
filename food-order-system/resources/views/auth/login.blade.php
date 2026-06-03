<x-guest-layout>

    <div class="mb-4">
        <h5 class="mb-1 fw-bold" style="color: #3e2010;">Welcome back</h5>
        <small class="text-muted">Sign in to your account.</small>
    </div>

    @if($errors->any())
        <div class="px-3 py-2 mb-3 alert alert-danger" style="font-size:0.85rem; border-radius:10px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="form-control form-control-sm @error('email') is-invalid @enderror"
                placeholder="you@example.com"
                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                autofocus required>
            @error('email')
                <div class="invalid-feedback" style="font-size:0.78rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Password</label>
            <input type="password" name="password"
                class="form-control form-control-sm @error('password') is-invalid @enderror"
                placeholder="Enter your password"
                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                required>
            @error('password')
                <div class="invalid-feedback" style="font-size:0.78rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div class="mb-0 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember"
                    style="border-color:#d4a96a;">
                <label class="form-check-label" for="remember"
                    style="font-size:0.82rem; color:#888;">Remember me</label>
            </div>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    style="font-size:0.82rem; color:#a0622a; text-decoration:none; font-weight:600;">
                    Forgot password?
                </a>
            @endif
        </div>

        <div class="mb-3 d-grid">
            <button type="submit" class="text-white btn btn-sm fw-semibold"
                style="background-color:#6b3a1f; border:none; border-radius:8px; padding:10px; letter-spacing:0.4px;">
                Sign In
            </button>
        </div>

        <p class="mb-0 text-center" style="font-size:0.82rem; color:#aaa;">
            Don't have an account?
            <a href="{{ route('register') }}"
                style="color:#5f3f23; font-weight:600; text-decoration:none;">Register here</a>
        </p>

    </form>

</x-guest-layout>
