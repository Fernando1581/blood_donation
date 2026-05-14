@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="text-center py-16">
    <h1 class="text-4xl font-bold text-red-700 mb-4">Welcome to the Blood Donation System</h1>
    <p class="text-gray-600 text-lg mb-8">
        Hello, <strong>{{ Auth::user()->name }}</strong>! You are logged in.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl mx-auto mt-8">
        <a href="{{ route('blood.index') }}"
           class="bg-red-600 text-white p-6 rounded-xl shadow hover:bg-red-700 transition">
            <div class="text-3xl mb-2"></div>
            <h2 class="text-xl font-bold">Manage Blood</h2>
            <p class="text-sm opacity-80">Add, edit, view, delete donation records</p>
        </a>

        <a href="{{ route('blood.reports') }}"
           class="bg-blue-600 text-white p-6 rounded-xl shadow hover:bg-blue-700 transition">
            <div class="text-3xl mb-2"></div>
            <h2 class="text-xl font-bold">Blood Reports</h2>
            <p class="text-sm opacity-80">View summaries and export PDF</p>
        </a>
    </div>
</div>
@endsection