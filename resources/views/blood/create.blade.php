@extends('layouts.app')
@section('title', 'Add Blood Donation')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-red-700 mb-6">Add Blood Donation Record</h1>

    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('blood.store') }}" method="POST">
            @csrf

            <!-- DONOR NAME -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1" for="donor_name">
                    Donor Name <span class="text-red-500">*</span>
                </label>

                <input type="text" name="donor_name" id="donor_name"
                       value="{{ old('donor_name') }}"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400
                              @error('donor_name') border-red-500 @enderror"
                       placeholder="Enter full name">
                @error('donor_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- BLOOD TYPE -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1" for="blood_type">
                    Blood Type <span class="text-red-500">*</span>
                </label>
                <select name="blood_type" id="blood_type"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400
                               @error('blood_type') border-red-500 @enderror">
                    <option value="">-- Select Blood Type --</option>
                    @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                        <option value="{{ $type }}" {{ old('blood_type') == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
                @error('blood_type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- BAGS DONATED -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1" for="bags_donated">
                    Number of Bags <span class="text-red-500">*</span>
                </label>
                <input type="number" name="bags_donated" id="bags_donated"
                       value="{{ old('bags_donated', 1) }}"
                       min="1"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400
                              @error('bags_donated') border-red-500 @enderror">
                @error('bags_donated')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- STATUS -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1" for="status">
                    Status <span class="text-red-500">*</span>
                </label>
                <select name="status" id="status"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400
                               @error('status') border-red-500 @enderror">
                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="used" {{ old('status') == 'used' ? 'selected' : '' }}>Used</option>
                    <option value="expired" {{ old('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- DONATION DATE -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1" for="donation_date">
                    Donation Date <span class="text-red-500">*</span>
                </label>
                <input type="date" name="donation_date" id="donation_date"
                       value="{{ old('donation_date') }}"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-400
                              @error('donation_date') border-red-500 @enderror">
                @error('donation_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- SUBMIT BUTTONS -->
            <div class="flex gap-3">
                <button type="submit"
                        class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition font-semibold">
                    Save Record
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