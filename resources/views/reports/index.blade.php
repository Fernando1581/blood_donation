@extends('layouts.app')
@section('title', 'Blood Reports')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-red-700">Blood Donation Reports</h1>

    <!-- PDF EXPORT BUTTON -->
    <a href="{{ route('blood.reports.pdf') }}"
       class="bg-red-600 text-white px-5 py-2 rounded-lg hover:bg-red-700 transition font-semibold flex items-center gap-2">
        Export PDF
    </a>
</div>

<!-- SUMMARY CARDS -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">

    <!-- Total Records -->
    <div class="bg-white rounded-xl shadow p-5 text-center border-t-4 border-gray-400">
        <p class="text-gray-500 text-sm uppercase tracking-wide">Total Records</p>
        <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalRecords }}</p>
    </div>

    <!-- Available -->
    <div class="bg-white rounded-xl shadow p-5 text-center border-t-4 border-green-500">
        <p class="text-gray-500 text-sm uppercase tracking-wide">Available Bags</p>
        <p class="text-4xl font-bold text-green-600 mt-2">{{ $totalAvailable }}</p>
    </div>

    <!-- Used -->
    <div class="bg-white rounded-xl shadow p-5 text-center border-t-4 border-blue-500">
        <p class="text-gray-500 text-sm uppercase tracking-wide">Used Bags</p>
        <p class="text-4xl font-bold text-blue-600 mt-2">{{ $totalUsed }}</p>
    </div>

    <!-- Expired -->
    <div class="bg-white rounded-xl shadow p-5 text-center border-t-4 border-red-400">
        <p class="text-gray-500 text-sm uppercase tracking-wide">Expired Bags</p>
        <p class="text-4xl font-bold text-red-500 mt-2">{{ $totalExpired }}</p>
    </div>
</div>

<!-- BLOOD TYPE SUMMARY TABLE -->
<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="px-6 py-4 bg-red-700 text-white">
        <h2 class="text-xl font-bold">Blood Type Summary</h2>
    </div>
    <table class="w-full text-left">
        <thead class="bg-red-50 text-red-800 border-b">
            <tr>
                <th class="px-6 py-3">Blood Type</th>
                <th class="px-6 py-3">Total Bags</th>
                <th class="px-6 py-3">Available</th>
                <th class="px-6 py-3">Used</th>
                <th class="px-6 py-3">Expired</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bloodTypeSummary as $row)
            <tr class="border-b hover:bg-red-50">
                <td class="px-6 py-3">
                    <span class="font-bold text-red-700 bg-red-100 px-2 py-1 rounded">
                        {{ $row->blood_type }}
                    </span>
                </td>
                <td class="px-6 py-3 font-semibold">{{ $row->total }}</td>
                <td class="px-6 py-3 text-green-700">{{ $row->available }}</td>
                <td class="px-6 py-3 text-blue-700">{{ $row->used }}</td>
                <td class="px-6 py-3 text-red-500">{{ $row->expired }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                    No data available yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection