<x-app-layout>

    <div class="mb-4">
        <h4 class="mb-0 fw-bold" style="color:#3e2010;">My Profile</h4>
        <small class="text-muted">Manage your account information.</small>
    </div>

    <div class="row g-4">

        {{-- Profile Card --}}
        <div class="col-md-4">
            <div class="p-4 text-center border-0 shadow-sm card" style="border-radius:14px; background:#fffaf5;">

                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                        class="mx-auto mb-3 rounded-circle d-block"
                        width="100" height="100"
                        style="object-fit:cover; border:3px solid #d4a96a;">
                @else
                    <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center"
                        style="width:100px; height:100px; background:#e8d5c0; border:3px solid #d4a96a;">
                        <span style="font-size:2.5rem;">👤</span>
                    </div>
                @endif

                <h5 class="mb-0 fw-bold" style="color:#3e2010;">{{ auth()->user()->name }}</h5>
                <small class="text-muted">{{ auth()->user()->email }}</small>

                @if(auth()->user()->address)
                    <p class="mt-2 mb-0" style="font-size:0.82rem; color:#a08070;">
                        📍 {{ auth()->user()->address }}
                    </p>
                @endif

                @if(auth()->user()->gender)
                    <p class="mb-0" style="font-size:0.82rem; color:#a08070;">
                        {{ auth()->user()->gender }}
                    </p>
                @endif

                <hr style="border-color:#e8d5c0;">
                <small class="text-muted">Member since {{ auth()->user()->created_at->format('M Y') }}</small>

            </div>
        </div>

        {{-- Edit Form --}}
        <div class="col-md-8">
            <div class="p-4 border-0 shadow-sm card" style="border-radius:14px; background:#fffaf5;">
                <h6 class="mb-4 fw-bold" style="color:#3e2010;">Update Information</h6>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" style="color:#5c3d2e;">Full Name</label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}"
                            class="form-control form-control-sm @error('name') is-invalid @enderror"
                            style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                            required>
                        @error('name')
                            <div class="invalid-feedback" style="font-size:0.78rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" style="color:#5c3d2e;">Email Address</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}"
                            class="form-control form-control-sm @error('email') is-invalid @enderror"
                            style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                            required>
                        @error('email')
                            <div class="invalid-feedback" style="font-size:0.78rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" style="color:#5c3d2e;">Address</label>
                        <input type="text" name="address" value="{{ auth()->user()->address }}"
                            class="form-control form-control-sm"
                            style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                            placeholder="e.g. General Mariano Alvarez, Cavite">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" style="color:#5c3d2e;">Gender</label>
                        <select name="gender" class="form-select form-select-sm"
                            style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;">
                            <option value="">-- Select --</option>
                            <option value="Male" {{ auth()->user()->gender === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ auth()->user()->gender === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ auth()->user()->gender === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold" style="color:#5c3d2e;">Profile Picture</label>
                        <input type="file" name="avatar" accept="image/*"
                            class="form-control form-control-sm"
                            style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;">
                        <small class="text-muted">JPG, PNG up to 2MB</small>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="text-white btn btn-sm fw-semibold"
                            style="background-color:#6b3a1f; border-radius:8px;">
                            Save Changes
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>

</x-app-layout>
