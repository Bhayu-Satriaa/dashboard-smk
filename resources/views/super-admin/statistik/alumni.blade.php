@extends('super-admin.layouts.dashboard')

@section('title', 'Statistik Alumni – '.$sekolah->NAMA_SEKOLAH)

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
        <a href="{{ route('super-admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
        <span>›</span>
        <a href="{{ route('super-admin.dashboard', ['kota' => $sekolah->KAB_KOTA]) }}" class="hover:text-blue-600">{{ $sekolah->KAB_KOTA }}</a>
        <span>›</span>
        <span class="text-gray-800">{{ $sekolah->NAMA_SEKOLAH }}</span>
    </div>

    <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $sekolah->NAMA_SEKOLAH }}</h1>
    <p class="text-gray-500 mb-6">NPSN: {{ $sekolah->NPSN }} · {{ $sekolah->KAB_KOTA }} · {{ $sekolah->STATUS }}</p>

    {{-- Summary Cards (Keseluruhan) --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-md p-4 text-center">
            <p class="text-sm text-gray-500">Total Alumni</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-blue-50 rounded-lg shadow-md p-4 text-center">
            <p class="text-sm text-blue-600">Bekerja</p>
            <p class="text-2xl font-bold text-blue-700">{{ $stats['persen_bekerja'] }}%</p>
            <p class="text-xs text-blue-500">{{ $stats['bekerja'] }} alumni</p>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow-md p-4 text-center">
            <p class="text-sm text-yellow-600">Kuliah</p>
            <p class="text-2xl font-bold text-yellow-700">{{ $stats['persen_kuliah'] }}%</p>
            <p class="text-xs text-yellow-500">{{ $stats['kuliah'] }} alumni</p>
        </div>
        <div class="bg-red-50 rounded-lg shadow-md p-4 text-center">
            <p class="text-sm text-red-600">Wirausaha</p>
            <p class="text-2xl font-bold text-red-700">{{ $stats['persen_wirausaha'] }}%</p>
            <p class="text-xs text-red-500">{{ $stats['wirausaha'] }} alumni</p>
        </div>
        <div class="bg-gray-50 rounded-lg shadow-md p-4 text-center">
            <p class="text-sm text-gray-500">Pengangguran</p>
            <p class="text-2xl font-bold text-gray-700">{{ $stats['persen_pengangguran'] }}%</p>
            <p class="text-xs text-gray-500">{{ $stats['pengangguran'] }} alumni</p>
        </div>
    </div>

    {{-- Chart Keseluruhan --}}
    @if ($stats['total'] > 0)
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Distribusi Alumni – Keseluruhan</h2>
        <div class="flex justify-center">
            <div class="w-80 h-80">
                <canvas id="chartKeseluruhan"></canvas>
            </div>
        </div>
    </div>
    @endif

    {{-- Charts Per Tahun --}}
    @if ($tahunList->isNotEmpty())
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Distribusi Alumni Per Tahun Lulus</h2>

        @foreach ($tahunList as $tahun)
            @php $ts = $statsPerTahun[$tahun]; @endphp
            @if ($ts['total'] > 0)
            <div class="mb-8 border-b pb-6 last:border-b-0">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-medium text-gray-700">Tahun {{ $tahun }}</h3>
                    <span class="text-sm text-gray-500">{{ $ts['total'] }} alumni</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                    <div class="flex justify-center">
                        <div class="w-64 h-64">
                            <canvas id="chartTahun{{ $tahun }}"></canvas>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                            <span class="text-sm text-gray-600">Bekerja: <strong>{{ $ts['persen_bekerja'] }}%</strong> ({{ $ts['bekerja'] }})</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <span class="text-sm text-gray-600">Kuliah: <strong>{{ $ts['persen_kuliah'] }}%</strong> ({{ $ts['kuliah'] }})</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <span class="text-sm text-gray-600">Wirausaha: <strong>{{ $ts['persen_wirausaha'] }}%</strong> ({{ $ts['wirausaha'] }})</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 rounded-full bg-gray-400"></div>
                            <span class="text-sm text-gray-600">Pengangguran: <strong>{{ $ts['persen_pengangguran'] }}%</strong> ({{ $ts['pengangguran'] }})</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    </div>
    @endif

    @if ($stats['total'] === 0)
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <p class="text-gray-500">Belum ada data alumni untuk sekolah ini.</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    const colors = ['#3B82F6', '#EAB308', '#EF4444', '#9CA3AF'];
    const labels = ['Bekerja', 'Kuliah', 'Wirausaha', 'Pengangguran'];

    function createPieChart(canvasId, data) {
        new Chart(document.getElementById(canvasId), {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 16, usePointStyle: true }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? ((ctx.raw / total) * 100).toFixed(1) : 0;
                                return ctx.label + ': ' + ctx.raw + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    @if ($stats['total'] > 0)
        createPieChart('chartKeseluruhan', [{{ $stats['bekerja'] }}, {{ $stats['kuliah'] }}, {{ $stats['wirausaha'] }}, {{ $stats['pengangguran'] }}]);
    @endif

    @foreach ($tahunList as $tahun)
        @php $ts = $statsPerTahun[$tahun]; @endphp
        @if ($ts['total'] > 0)
            createPieChart('chartTahun{{ $tahun }}', [{{ $ts['bekerja'] }}, {{ $ts['kuliah'] }}, {{ $ts['wirausaha'] }}, {{ $ts['pengangguran'] }}]);
        @endif
    @endforeach
</script>
@endpush
