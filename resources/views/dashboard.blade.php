@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Greeting --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-800">Selamat datang, {{ auth()->user()->sekolah->NAMA_SEKOLAH }}</h2>
        <p class="text-gray-500 mt-1">Dashboard SMK Kalimantan Timur</p>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Peserta Aktif</p>
                    <p class="text-xl font-bold text-gray-800">{{ $countAktif }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Alumni</p>
                    <p class="text-xl font-bold text-gray-800">{{ $alumniStats['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">PKL</p>
                    <p class="text-xl font-bold text-gray-800">{{ $countPkl }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Industri</p>
                    <p class="text-xl font-bold text-gray-800">{{ $countIndustri }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-indigo-100 rounded-lg">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Guru Magang</p>
                    <p class="text-xl font-bold text-gray-800">{{ $countGuruMagang }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-teal-100 rounded-lg">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Guru Tamu</p>
                    <p class="text-xl font-bold text-gray-800">{{ $countGuruTamu }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-orange-100 rounded-lg">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Mengulang</p>
                    <p class="text-xl font-bold text-gray-800">{{ $countMengulang }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-red-100 rounded-lg">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Berhenti</p>
                    <p class="text-xl font-bold text-gray-800">{{ $countBerhenti }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Alumni Chart --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Distribusi Alumni</h3>
            @if ($alumniStats['total'] > 0)
                <div class="flex justify-center">
                    <div class="w-64 h-64">
                        <canvas id="chartAlumni"></canvas>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 mt-4">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                        <span class="text-sm text-gray-600">Bekerja: <strong>{{ $alumniStats['persen_bekerja'] }}%</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                        <span class="text-sm text-gray-600">Kuliah: <strong>{{ $alumniStats['persen_kuliah'] }}%</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                        <span class="text-sm text-gray-600">Wirausaha: <strong>{{ $alumniStats['persen_wirausaha'] }}%</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-gray-400"></div>
                        <span class="text-sm text-gray-600">Pengangguran: <strong>{{ $alumniStats['persen_pengangguran'] }}%</strong></span>
                    </div>
                </div>
            @else
                <p class="text-gray-400 text-center py-8">Belum ada data alumni</p>
            @endif
        </div>

        {{-- PKL Chart --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Status PKL</h3>
            @if ($pklStats['belum_mulai'] + $pklStats['sedang_berjalan'] + $pklStats['selesai'] > 0)
                <div class="flex justify-center">
                    <div class="w-64 h-64">
                        <canvas id="chartPkl"></canvas>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-2 mt-4">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-gray-400"></div>
                        <span class="text-sm text-gray-600">Belum Mulai: <strong>{{ $pklStats['belum_mulai'] }}</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                        <span class="text-sm text-gray-600">Sedang Berjalan: <strong>{{ $pklStats['sedang_berjalan'] }}</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        <span class="text-sm text-gray-600">Selesai: <strong>{{ $pklStats['selesai'] }}</strong></span>
                    </div>
                </div>
            @else
                <p class="text-gray-400 text-center py-8">Belum ada data PKL</p>
            @endif
        </div>
    </div>

    {{-- Recent Data Tables --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Recent PKL --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">PKL Terbaru</h3>
            @if ($recentPkl->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2 text-gray-500 font-medium">Nama</th>
                                <th class="text-left py-2 text-gray-500 font-medium">Kelas</th>
                                <th class="text-left py-2 text-gray-500 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentPkl as $pkl)
                            <tr class="border-b last:border-0">
                                <td class="py-2 text-gray-800">{{ $pkl->nama_peserta }}</td>
                                <td class="py-2 text-gray-600">{{ $pkl->kelas }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                        @if($pkl->status === 'Selesai') bg-green-100 text-green-700
                                        @elseif($pkl->status === 'Sedang Berjalan') bg-blue-100 text-blue-700
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ $pkl->status }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-400 text-center py-4">Belum ada data</p>
            @endif
        </div>

        {{-- Recent Alumni --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Alumni Terbaru</h3>
            @if ($recentAlumni->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2 text-gray-500 font-medium">Nama</th>
                                <th class="text-left py-2 text-gray-500 font-medium">Tahun</th>
                                <th class="text-left py-2 text-gray-500 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentAlumni as $alumni)
                            <tr class="border-b last:border-0">
                                <td class="py-2 text-gray-800">{{ $alumni->nama_alumni }}</td>
                                <td class="py-2 text-gray-600">{{ $alumni->tahun_lulus }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                        @if($alumni->status === 'Bekerja') bg-blue-100 text-blue-700
                                        @elseif($alumni->status === 'Melanjutkan Studi') bg-yellow-100 text-yellow-700
                                        @elseif($alumni->status === 'Wirausaha') bg-red-100 text-red-700
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ $alumni->status }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-400 text-center py-4">Belum ada data</p>
            @endif
        </div>

        {{-- Recent Industri --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Industri Terbaru</h3>
            @if ($recentIndustri->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2 text-gray-500 font-medium">Nama</th>
                                <th class="text-left py-2 text-gray-500 font-medium">Bidang</th>
                                <th class="text-left py-2 text-gray-500 font-medium">Kab/Kota</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentIndustri as $industri)
                            <tr class="border-b last:border-0">
                                <td class="py-2 text-gray-800">{{ $industri->nama_industri }}</td>
                                <td class="py-2 text-gray-600">{{ $industri->bidang_usaha ?? '-' }}</td>
                                <td class="py-2 text-gray-600">{{ $industri->kab_kota ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-400 text-center py-4">Belum ada data</p>
            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    @if ($alumniStats['total'] > 0)
        new Chart(document.getElementById('chartAlumni'), {
            type: 'pie',
            data: {
                labels: ['Bekerja', 'Kuliah', 'Wirausaha', 'Pengangguran'],
                datasets: [{
                    data: [{{ $alumniStats['bekerja'] }}, {{ $alumniStats['kuliah'] }}, {{ $alumniStats['wirausaha'] }}, {{ $alumniStats['pengangguran'] }}],
                    backgroundColor: ['#3B82F6', '#EAB308', '#EF4444', '#9CA3AF'],
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false },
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
    @endif

    @if ($pklStats['belum_mulai'] + $pklStats['sedang_berjalan'] + $pklStats['selesai'] > 0)
        new Chart(document.getElementById('chartPkl'), {
            type: 'pie',
            data: {
                labels: ['Belum Mulai', 'Sedang Berjalan', 'Selesai'],
                datasets: [{
                    data: [{{ $pklStats['belum_mulai'] }}, {{ $pklStats['sedang_berjalan'] }}, {{ $pklStats['selesai'] }}],
                    backgroundColor: ['#9CA3AF', '#3B82F6', '#22C55E'],
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return ctx.label + ': ' + ctx.raw;
                            }
                        }
                    }
                }
            }
        });
    @endif
</script>
@endpush
