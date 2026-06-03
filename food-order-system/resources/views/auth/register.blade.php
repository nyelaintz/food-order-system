<x-guest-layout>

    <div class="mb-4">
        <h5 class="mb-1 fw-bold" style="color: #3e2010;">Create your account</h5>
        <small class="text-muted">Fill in your details to get started.</small>
    </div>

    @if($errors->any())
        <div class="px-3 py-2 mb-3 alert alert-danger" style="font-size:0.85rem; border-radius:10px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="form-control form-control-sm @error('name') is-invalid @enderror"
                placeholder="e.g. Danielle Villanueva"
                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                autofocus required>
            @error('name')
                <div class="invalid-feedback" style="font-size:0.78rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="form-control form-control-sm @error('email') is-invalid @enderror"
                placeholder="you@example.com"
                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                required>
            @error('email')
                <div class="invalid-feedback" style="font-size:0.78rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Password</label>
            <input type="password" name="password"
                class="form-control form-control-sm @error('password') is-invalid @enderror"
                placeholder="At least 8 characters"
                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                required>
            @error('password')
                <div class="invalid-feedback" style="font-size:0.78rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Confirm Password</label>
            <input type="password" name="password_confirmation"
                class="form-control form-control-sm"
                placeholder="Repeat password"
                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                required>
        </div>

        <div class="mb-3 d-grid">
            <button type="submit" class="text-white btn btn-sm fw-semibold"
                style="background-color:#6b3a1f; border:none; border-radius:8px; padding:10px; letter-spacing:0.4px;">
                Create Account
            </button>
        </div>

        <p class="mb-0 text-center" style="font-size:0.82rem; color:#aaa;">
            Already have an account?
            <a href="{{ route('login') }}"
                style="color: #5f3f23; font-weight:600; text-decoration:none;">Sign in</a>
        </p>

    </form>

</x-guest-layout>
