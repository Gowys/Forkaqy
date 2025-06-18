@extends('admin.layouts.app')

@section('title', 'Analytics Dashboard')

@section('content')
    <div class="container-fluid">
        <!-- Stat Cards -->
        <div class="row">
            {{-- <!-- Total Views Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="admin-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1"><i class="fas fa-eye me-2"></i> Total Views</h5>
                            <small class="opacity-75">From {{ $startDate->format('M d') }} to
                                {{ $endDate->format('M d') }}</small>
                        </div>
                        <i class="fas fa-chart-line fa-2x opacity-25"></i>
                    </div>
                    <div class="card-body">
                        <h3 class="fw-bold mb-3">{{ number_format($totalViews) }}</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success bg-opacity-10 text-success">
                                <i class="fas fa-arrow-up me-1"></i> All Time
                            </span>
                            <small class="text-muted">Total page views</small>
                        </div>
                    </div>
                </div>
            </div> --}}

            <!-- Navbar Clicks Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="admin-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1"><i class="fas fa-mouse-pointer me-2"></i> Page View</h5>
                            <small class="opacity-75">From {{ $startDate->format('M d') }} to
                                {{ $endDate->format('M d') }}</small>
                        </div>
                        <i class="fas fa-bars fa-2x opacity-25"></i>
                    </div>
                    <div class="card-body">
                        <h3 class="fw-bold mb-3">{{ number_format($totalNavbarClicks) }}</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-users me-1"></i> Navigation
                            </span>
                            <small class="text-muted">Total menu clicks</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Click Through Rate Card (easy) -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="admin-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1"><i class="fas fa-mouse-pointer me-2"></i> CTR (All Links)</h5>
                            <small class="opacity-75">From {{ $startDate->format('M d') }} to
                                {{ $endDate->format('M d') }}</small>
                        </div>
                        <i class="fas fa-percentage fa-2x opacity-25"></i>
                    </div>
                    <div class="card-body">
                        <h3 class="fw-bold mb-3">{{ number_format($ctrAll, 2) }}%</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <span
                                class="badge {{ $ctrAll > 2 ? 'bg-success' : ($ctrAll > 0.5 ? 'bg-warning' : 'bg-danger') }} bg-opacity-10 text-{{ $ctrAll > 2 ? 'success' : ($ctrAll > 0.5 ? 'warning' : 'danger') }}">
                                @if ($ctrAll > 2)
                                    <i class="fas fa-arrow-up me-1"></i> Excellent
                                @elseif($ctrAll > 0.5)
                                    <i class="fas fa-equals me-1"></i> Average
                                @else
                                    <i class="fas fa-arrow-down me-1"></i> Low
                                @endif
                            </span>
                            <small class="text-muted">Industry avg: 2-5%</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- <!-- CTA Click Through Rate Card (complete) -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="admin-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1"><i class="fas fa-bullseye me-2"></i> CTA CTR</h5>
                            <small class="opacity-75">From {{ $startDate->format('M d') }} to
                                {{ $endDate->format('M d') }}</small>
                        </div>
                        <i class="fas fa-percentage fa-2x opacity-25"></i>
                    </div>
                    <div class="card-body">
                        <h3 class="fw-bold mb-3">{{ number_format($ctaCtr, 2) }}%</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <span
                                class="badge {{ $ctaCtr > 5 ? 'bg-success' : ($ctaCtr > 2 ? 'bg-warning' : 'bg-danger') }} bg-opacity-10 text-{{ $ctaCtr > 5 ? 'success' : ($ctaCtr > 2 ? 'warning' : 'danger') }}">
                                @if ($ctaCtr > 5)
                                    <i class="fas fa-arrow-up me-1"></i> Excellent
                                @elseif($ctaCtr > 2)
                                    <i class="fas fa-equals me-1"></i> Average
                                @else
                                    <i class="fas fa-arrow-down me-1"></i> Low
                                @endif
                            </span>
                            <small class="text-muted">Avg: 3-7%</small>
                        </div>
                    </div>
                </div>
            </div> --}}

            <!-- WhatsApp Clicks Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="admin-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1"><i class="fab fa-whatsapp me-2"></i> WhatsApp Clicks</h5>
                            <small class="opacity-75">From {{ $startDate->format('M d') }} to
                                {{ $endDate->format('M d') }}</small>
                        </div>
                        <i class="fas fa-comment-dots fa-2x opacity-25"></i>
                    </div>
                    <div class="card-body">
                        <h3 class="fw-bold mb-3">{{ number_format($whatsappClicks) }}</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-users me-1"></i> Leads
                            </span>
                            <small class="text-muted">Potential customers</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="admin-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1"><i class="fas fa-cog me-2"></i> Analytics Actions</h5>
                            <small class="opacity-75">Manage your data</small>
                        </div>
                        <i class="fas fa-sliders-h fa-2x opacity-25"></i>
                    </div>
                    <div class="card-body">
                        <form id="dateRangeForm" method="POST" action="{{ route('admin.analytics.save') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small">Date Range</label>
                                <div class="input-daterange input-group">
                                    <input type="date" class="form-control form-control-sm" name="start_date"
                                        value="{{ $startDate->format('Y-m-d') }}">
                                    <span class="input-group-text">to</span>
                                    <input type="date" class="form-control form-control-sm" name="end_date"
                                        value="{{ $endDate->format('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="action" value="save" class="btn btn-sm btn-success">
                                    <i class="fas fa-save me-1"></i> Save Snapshot
                                </button>
                                <button type="button" onclick="confirmReset()" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash-alt me-1"></i> Reset Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- <!-- Traffic Overview -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="admin-card h-100">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-area me-2"></i> Traffic Overview</h5>
                </div>
                <div class="card-body">
                    <canvas id="trafficChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div> --}}

        <!-- Top Performing Links & Products -->
        <div class="row">
            <div class="col-lg-6">
                <div class="admin-card h-100">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-link me-2"></i> Top Performing Links</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Link</th>
                                        <th>Type</th>
                                        <th>Clicks</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topLinks as $link)
                                        <tr>
                                            <td>{{ Str::limit($link->link_url, 30) }}</td>
                                            <td><span
                                                    class="badge bg-{{ $link->link_type === 'shopee' ? 'primary' : ($link->link_type === 'tokopedia' ? 'success' : 'dark') }}">{{ ucfirst($link->link_type) }}</span>
                                            </td>
                                            <td>{{ $link->click_count }}</td>
                                            <td>{{ $ctrAll > 0 ? number_format(($link->click_count / $ctrAll) * 100, 2) : 0 }}%
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="admin-card h-100">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-shopping-bag me-2"></i> Top Performing Products</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Clicks</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topProducts as $product)
                                        <tr>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->category->name }}</td>
                                            <td>{{ $product->link_clicks_count }}</td>
                                            <td>{{ $ctrAll > 0 ? number_format(($product->link_clicks_count / $ctrAll) * 100, 2) : 0 }}%
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historical Snapshots -->
        <div class="admin-card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i> Historical Snapshots</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table data-table">
                        <thead>
                            <tr>
                                <th>Period</th>
                                <th>Total Views</th>
                                <th>CTR</th>
                                <th>WhatsApp Clicks</th>
                                <th>Top Link</th>
                                <th>Top Product</th>
                                <th>Saved At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($snapshots as $snapshot)
                                <tr>
                                    <td>{{ $snapshot->start_date->format('M d') }} -
                                        {{ $snapshot->end_date->format('M d') }}</td>
                                    <td>{{ number_format($snapshot->total_views) }}</td>
                                    <td>{{ number_format($snapshot->click_through_rate, 2) }}%</td>
                                    <td>{{ number_format($snapshot->whatsapp_clicks) }}</td>
                                    <td>
                                        @if ($snapshot->top_links && count($snapshot->top_links) > 0)
                                            {{ $snapshot->top_links[0]['type'] }}
                                            ({{ $snapshot->top_links[0]['clicks'] }})
                                        @endif
                                    </td>
                                    <td>
                                        @if ($snapshot->top_products && count($snapshot->top_products) > 0)
                                            {{ $snapshot->top_products[0]['name'] }}
                                            ({{ $snapshot->top_products[0]['clicks'] }})
                                        @endif
                                    </td>
                                    <td>{{ $snapshot->created_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        {{-- <button class="btn btn-sm btn-outline-primary">View</button> --}}
                                        <form action="{{ route('admin.analytics.delete', $snapshot->id) }}"
                                            method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this snapshot?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Confirm reset action
        function confirmReset() {
            if (confirm('Are you sure you want to reset analytics data for the selected period? This cannot be undone.')) {
                const form = document.getElementById('dateRangeForm');
                form.action = "{{ route('admin.analytics.reset') }}";
                form.submit();
            }
        }

        // Initialize traffic chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('trafficChart').getContext('2d');
            const trafficChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode(range(1, 30)) !!}.map(day => 'Day ' + day),
                    datasets: [{
                            label: 'Page Views',
                            data: {!! json_encode(array_fill(0, 30, rand(50, 200))) !!}, // Replace with real data
                            borderColor: 'rgba(75, 192, 192, 1)',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            tension: 0.1,
                            fill: true
                        },
                        {
                            label: 'Link Clicks',
                            data: {!! json_encode(array_fill(0, 30, rand(5, 50))) !!}, // Replace with real data
                            borderColor: 'rgba(54, 162, 235, 1)',
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            tension: 0.1,
                            fill: true
                        },
                        {
                            label: 'WhatsApp Clicks',
                            data: {!! json_encode(array_fill(0, 30, rand(1, 20))) !!}, // Replace with real data
                            borderColor: 'rgba(153, 102, 255, 1)',
                            backgroundColor: 'rgba(153, 102, 255, 0.2)',
                            tension: 0.1,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
@endpush
