@extends('layouts.app')
@section('title', 'Edit Blood Donation')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-red-700 mb-6">Edit Blood Donation Record</h1>

    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('blood.update', $bloodDonation->id) }}" method="POST">
            @csrf

            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">Donor Name *</label>
                <input type="text" name="donor_name"
                       value="{{ old('donor_name', $bloodDonation->donor_name) }}"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400
                              @error('donor_name') border-red-500 @enderror">
                @error('donor_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">Blood Type *</label>
                <select name="blood_type"
                        class="w-full border rounded-lg px-3 py-2 @error('blood_type') border-red-500 @enderror">
                    @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                        <option value="{{ $type }}"
                            {{ old('blood_type', $bloodDonation->blood_type) == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
                @error('blood_type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">Number of Bags *</label>
                <input type="number" name="bags_donated" min="1"
                       value="{{ old('bags_donated', $bloodDonation->bags_donated) }}"
                       class="w-full border rounded-lg px-3 py-2 @error('bags_donated') border-red-500 @enderror">
                @error('bags_donated')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">Status *</label>
                <select name="status"
                        class="w-full border rounded-lg px-3 py-2 @error('status') border-red-500 @enderror">
                    @foreach (['available', 'used', 'expired'] as $s)
                        <option value="{{ $s }}"
                            {{ old('status', $bloodDonation->status) == $s ? 'selected' : '' }}>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1">Donation Date *</label>
                <input type="date" name="donation_date"
                       value="{{ old('donation_date', $bloodDonation->donation_date->format('Y-m-d')) }}"
                       class="w-full border rounded-lg px-3 py-2 @error('donation_date') border-red-500 @enderror">
                @error('donation_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600 transition font-semibold">
                    Update Record
                </button>
                <a href="{{ route('blood.index') }}"
                   class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition font-semibold">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection