<x-app-layout>

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0 fw-bold" style="color:#3e2010;">Users Management</h4>
            <small class="text-muted">Manage all registered users.</small>
        </div>
        <button class="text-white btn btn-sm fw-semibold"
            style="background-color:#6b3a1f; border-radius:8px;"
            data-bs-toggle="modal" data-bs-target="#addUserModal">
            + Add User
        </button>
    </div>

    <div class="border-0 shadow-sm card" style="border-radius:12px; background:#fffaf5;">
        <div class="card-body">
            <table class="table mb-0 align-middle table-hover">
                <thead>
                    <tr style="font-size:0.82rem; color:#a08070; border-bottom:2px solid #e8d5c0;">
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody style="font-size:0.88rem;">
                    @forelse($users as $index => $user)
                    <tr>
                        <td style="color:#aaa;">{{ $index + 1 }}</td>
                        <td class="fw-semibold" style="color:#3e2010;">{{ $user->name }}</td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td class="text-muted">{{ $user->created_at->format('M d, Y') }}</td>
                        <td>
                            <button class="btn btn-sm me-1"
                                style="background-color:#d4a96a; color:#fff; border-radius:6px; font-size:0.78rem;"
                                data-bs-toggle="modal"
                                data-bs-target="#editUserModal{{ $user->id }}">
                                Edit
                            </button>
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this user?')"
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm"
                                    style="background-color:#c0392b; color:#fff; border-radius:6px; font-size:0.78rem;">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content" style="border-radius:14px; background:#fffaf5;">
                                <div class="pb-0 border-0 modal-header">
                                    <h6 class="modal-title fw-bold" style="color:#3e2010;">Edit User</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Name</label>
                                            <input type="text" name="name" value="{{ $user->name }}"
                                                class="form-control form-control-sm"
                                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                                                required>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Email</label>
                                            <input type="email" name="email" value="{{ $user->email }}"
                                                class="form-control form-control-sm"
                                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                                                required>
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
                    </div>

                    @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-muted" style="font-size:0.85rem;">
                            No users found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:14px; background:#fffaf5;">
                <div class="pb-0 border-0 modal-header">
                    <h6 class="modal-title fw-bold" style="color:#3e2010;">Add New User</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Full Name</label>
                            <input type="text" name="name"
                                class="form-control form-control-sm"
                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                                placeholder="Danielle Villanueva" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Email Address</label>
                            <input type="email" name="email"
                                class="form-control form-control-sm"
                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                                placeholder="you@email.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Password</label>
                            <input type="password" name="password"
                                class="form-control form-control-sm"
                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                                placeholder="Min. 8 characters" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="text-white btn btn-sm fw-semibold"
                                style="background-color:#6b3a1f; border-radius:8px;">
                                Add User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
