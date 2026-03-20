@extends('layouts.app')

@section('content')

<div class="p-4">

    {{-- TOP CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white p-4 rounded-2xl shadow">
            <p class="text-gray-500 text-sm">Total User Aktif</p>
            <h2 class="text-2xl font-bold">{{ $totalUsers }}</h2>
        </div>

        <div class="bg-white p-4 rounded-2xl shadow">
            <p class="text-gray-500 text-sm">Total Gaji Bulan Ini</p>
            <h2 class="text-2xl font-bold">
                Rp {{ number_format($totalSalary, 0, ',', '.') }}
            </h2>
        </div>

        <div class="bg-white p-4 rounded-2xl shadow">
            <p class="text-gray-500 text-sm">Pending Permits</p>
            <h2 class="text-2xl font-bold">{{ $pendingPermits }}</h2>
        </div>

        <div class="bg-white p-4 rounded-2xl shadow">
            <p class="text-gray-500 text-sm">Pending Resignations</p>
            <h2 class="text-2xl font-bold">{{ $pendingResignations }}</h2>
        </div>

    </div>

    {{-- BOTTOM SECTION --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- STATISTIK --}}
        <div class="bg-white p-4 rounded-2xl shadow">
            <h3 class="font-semibold mb-3">Statistik Mingguan</h3>

            <p>User Baru: <b>{{ $weeklyUsers }}</b></p>
            <p>Total Gaji: <b>Rp {{ number_format($weeklySalary, 0, ',', '.') }}</b></p>
            <p>Izin Disetujui: <b>{{ $approvedPermits }}</b></p>
            <p>Resign Disetujui: <b>{{ $approvedResignations }}</b></p>
        </div>

        {{-- CHART PLACEHOLDER --}}
        <div class="bg-white p-4 rounded-2xl shadow col-span-1 lg:col-span-2">
            <h3 class="font-semibold mb-3">Pertumbuhan User</h3>

            <div class="h-48 bg-gray-100 flex items-center justify-center rounded">
                <span class="text-gray-400">Chart nanti di sini</span>
            </div>
        </div>

    </div>

</div>

@endsection
