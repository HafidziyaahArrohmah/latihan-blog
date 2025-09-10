{{-- @extends('dashboard.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Welcome back, {{ auth()->user()->name }}</h1>
    </div>
@endsection --}}

@extends('dashboard.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Welcome back, {{ auth()->user()->name }}</h1>
    </div>

    {{-- Row atas: Published & Last Post --}}
    {{-- Row atas --}}
    <div class="row mb-3">
        {{-- Kiri: Published & This Month --}}
        <div class="col-md-6">
            <div class="mb-3">
                <div class="card shadow-sm border-0 bg-dark text-white">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary text-white rounded p-3 me-3">
                            <i data-feather="file-text"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Published Posts</h6>
                            <h3 class="mb-0">{{ $publishedCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="card shadow-sm border-0 bg-dark text-white">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-success text-white rounded p-3 me-3">
                            <i data-feather="calendar"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">This Month</h6>
                            <h3 class="mb-0">{{ $publishedThisMonth }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kanan: Posting Terakhir --}}
        <div class="col-md-6">
            <div class="card shadow-sm border-0 bg-dark text-white h-100">
                <div class="card-body">
                    <h6 class="mb-3">Posting Terakhir</h6>
                    @if ($lastPost)
                        <h5 class="mb-1 fw-semibold text-white">
                            {{ $lastPost->title }}
                        </h5>
                        <small class="text-secondary d-block mb-2">
                            <i data-feather="calendar" class="me-1"></i>
                            {{ $lastPost->created_at->format('d M Y H:i') }}
                        </small>
                        <p class="mb-0 text-light opacity-75">
                            {{ Str::limit(strip_tags($lastPost->excerpt ?? $lastPost->body), 100, '...') }}
                        </p>
                    @else
                        <p class="text-secondary mb-0">Belum ada posting</p>
                    @endif
                </div>
            </div>
        </div>
    </div>


    {{-- Row bawah: Donut & Bar Chart --}}
    <div class="row">
        {{-- Donut Chart --}}
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0 bg-dark text-white">
                <div class="card-body">
                    <h6 class="mb-3">Posts by Category</h6>
                    @if ($categories->count() > 0)
                        <canvas id="categoryChart" height="300" style="max-height: 300px;"></canvas>
                    @else
                        <p class="text-muted">Belum ada posting berdasarkan kategori.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Bar Chart --}}
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0 bg-dark text-white">
                <div class="card-body">
                    <h6 class="mb-3">Aktivitas Mingguan</h6>
                    <canvas id="weeklyChart" height="300" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>


    {{-- Chart.js --}}
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            window.categoryLabels = @json($categories->keys());
            window.categoryData = @json($categories->values());
            window.chartLabels = @json($chartLabels);
            window.chartData = @json($chartData);
        </script>
        <script src="{{ asset('js/dashboard-charts.js') }}"></script>
    @endpush
@endsection
