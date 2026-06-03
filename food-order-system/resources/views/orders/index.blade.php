<x-app-layout>

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0 fw-bold" style="color:#3e2010;">Food Orders</h4>
            <small class="text-muted">Track and manage all food orders.</small>
        </div>
        <button class="text-white btn btn-sm fw-semibold"
            style="background-color:#6b3a1f; border-radius:8px;"
            data-bs-toggle="modal" data-bs-target="#addOrderModal">
            + Add Order
        </button>
    </div>

    <div class="border-0 shadow-sm card" style="border-radius:12px; background:#fffaf5;">
        <div class="card-body">
            <table class="table mb-0 align-middle table-hover">
                <thead>
                    <tr style="font-size:0.82rem; color:#a08070; border-bottom:2px solid #e8d5c0;">
                        <th>#</th>
                        <th>Food Item</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Ordered By</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody style="font-size:0.88rem;">
                    @forelse($orders as $index => $order)
                    <tr>
                        <td style="color:#aaa;">{{ $index + 1 }}</td>
                        <td class="fw-semibold" style="color:#3e2010;">{{ $order->food_name }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>₱{{ number_format($order->price, 2) }}</td>
                        <td>
                            @if($order->status === 'pending')
                                <span class="badge" style="background-color:#d4a96a; font-size:0.75rem;">Pending</span>
                            @elseif($order->status === 'completed')
                                <span class="badge" style="background-color:#6b3a1f; font-size:0.75rem;">Completed</span>
                            @else
                                <span class="badge bg-danger" style="font-size:0.75rem;">Cancelled</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $order->user->name ?? 'N/A' }}</td>
                        <td class="text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                        <td>
                            <button class="btn btn-sm me-1"
                                style="background-color:#d4a96a; color:#fff; border-radius:6px; font-size:0.78rem;"
                                data-bs-toggle="modal"
                                data-bs-target="#editOrderModal{{ $order->id }}">
                                Edit
                            </button>
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Delete this order?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm"
                                    style="background-color:#c0392b; color:#fff; border-radius:6px; font-size:0.78rem;">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- Edit Modal --}}
                    <div class="modal fade" id="editOrderModal{{ $order->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content" style="border-radius:14px; background:#fffaf5;">
                                <div class="pb-0 border-0 modal-header">
                                    <h6 class="modal-title fw-bold" style="color:#3e2010;">Edit Order</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('orders.update', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Food Item</label>
                                            <input type="text" name="food_name" value="{{ $order->food_name }}"
                                                class="form-control form-control-sm"
                                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                                                required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Quantity</label>
                                            <input type="number" name="quantity" value="{{ $order->quantity }}"
                                                class="form-control form-control-sm"
                                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                                                min="1" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Price (₱)</label>
                                            <input type="number" name="price" value="{{ $order->price }}"
                                                class="form-control form-control-sm"
                                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                                                step="0.01" min="0" required>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Status</label>
                                            <select name="status" class="form-select form-select-sm"
                                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;">
                                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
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
                        <td colspan="8" class="py-4 text-center text-muted" style="font-size:0.85rem;">
                            No orders yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Add Order Modal --}}
    <div class="modal fade" id="addOrderModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:14px; background:#fffaf5;">
                <div class="pb-0 border-0 modal-header">
                    <h6 class="modal-title fw-bold" style="color:#3e2010;">Add New Order</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Food Item</label>
                            <input type="text" name="food_name"
                                class="form-control form-control-sm"
                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                                placeholder="e.g. Chicken Burger" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Quantity</label>
                            <input type="number" name="quantity"
                                class="form-control form-control-sm"
                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                                placeholder="1" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Price (₱)</label>
                            <input type="number" name="price"
                                class="form-control form-control-sm"
                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;"
                                placeholder="0.00" step="0.01" min="0" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold" style="color:#5c3d2e;">Status</label>
                            <select name="status" class="form-select form-select-sm"
                                style="border-color:#d4a96a; border-radius:8px; background:#fffdf9;">
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="text-white btn btn-sm fw-semibold"
                                style="background-color:#6b3a1f; border-radius:8px;">
                                Place Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
