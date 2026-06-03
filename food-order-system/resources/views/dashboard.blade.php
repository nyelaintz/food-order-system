<x-app-layout>

    <div class="mb-4">
        <h4 class="mb-0 fw-bold" style="color:#3e2010;">{{ auth()->user()->name }}</h4>
        <small class="text-muted">Here's what's happening with senasena today.</small>
    </div>

    {{-- Stats Cards --}}
    <div class="mb-4 row g-3">
        <div class="col-md-3">
            <div class="border-0 shadow-sm card h-100" style="border-radius:12px; background:#fffaf5;">
                <div class="card-body">
                    <p class="mb-1 text-muted" style="font-size:0.8rem;">Total Users</p>
                    <h3 class="mb-0 fw-bold" style="color:#6b3a1f;">{{ $totalUsers }}</h3>
                    <small style="color:#a0622a;">Registered accounts</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="border-0 shadow-sm card h-100" style="border-radius:12px; background:#fffaf5;">
                <div class="card-body">
                    <p class="mb-1 text-muted" style="font-size:0.8rem;">Total Orders</p>
                    <h3 class="mb-0 fw-bold" style="color:#6b3a1f;">{{ $totalOrders }}</h3>
                    <small style="color:#a0622a;">Food orders placed</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="border-0 shadow-sm card h-100" style="border-radius:12px; background:#fffaf5;">
                <div class="card-body">
                    <p class="mb-1 text-muted" style="font-size:0.8rem;">Pending Orders</p>
                    <h3 class="mb-0 fw-bold" style="color:#6b3a1f;">{{ $pendingOrders }}</h3>
                    <small style="color:#a0622a;">Awaiting confirmation</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="border-0 shadow-sm card h-100" style="border-radius:12px; background:#fffaf5;">
                <div class="card-body">
                    <p class="mb-1 text-muted" style="font-size:0.8rem;">Completed Orders</p>
                    <h3 class="mb-0 fw-bold" style="color:#6b3a1f;">{{ $completedOrders }}</h3>
                    <small style="color:#a0622a;">Successfully delivered</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row g-3">
        <div class="col-md-6">
            <div class="border-0 shadow-sm card" style="border-radius:12px; background:#fffaf5;">
                <div class="card-body">
                    <h6 class="mb-3 fw-semibold" style="color:#3e2010;">Orders vs Users</h6>
                    <canvas id="barChart" style="max-height:220px;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="border-0 shadow-sm card" style="border-radius:12px; background:#fffaf5;">
                <div class="card-body">
                    <h6 class="mb-3 fw-semibold" style="color:#3e2010;">Order Status</h6>
                    <canvas id="pieChart" style="max-height:220px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: ['Users', 'Total Orders'],
                datasets: [{
                    label: 'Count',
                    data: [{{ $totalUsers }}, {{ $totalOrders }}],
                    backgroundColor: ['#c9a882', '#6b3a1f'],
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        new Chart(document.getElementById('pieChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Completed'],
                datasets: [{
                    data: [{{ $pendingOrders }}, {{ $completedOrders }}],
                    backgroundColor: ['#d4a96a', '#6b3a1f'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>

</x-app-layout>
