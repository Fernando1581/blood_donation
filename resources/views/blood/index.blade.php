@extends('layouts.app')
@section('title', 'Manage Blood Donations')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-red-700">Manage Blood Donations</h1>
    <a href="{{ route('blood.create') }}"
       class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition font-semibold">
        + Add New Record
    </a>
</div>

<!-- TABLE to display all donation records -->
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-red-700 text-white">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Donor Name</th>
                <th class="px-4 py-3">Blood Type</th>
                <th class="px-4 py-3">Bags</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Donation Date</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($donations as $index => $donation)
            <tr class="border-b hover:bg-red-50 transition">
                <td class="px-4 py-3 text-gray-500">
                    {{ $donations->firstItem() + $index }}
                </td>
                <td class="px-4 py-3 font-medium">{{ $donation->donor_name }}</td>
                <td class="px-4 py-3">
                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm font-bold">
                        {{ $donation->blood_type }}
                    </span>
                </td>
                <td class="px-4 py-3">{{ $donation->bags_donated }}</td>
                <td class="px-4 py-3">
                    <!-- Show different colors based on status -->
                    @if ($donation->status === 'available')
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Available</span>
                    @elseif ($donation->status === 'used')
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">Used</span>
                    @else
                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-sm">Expired</span>
                    @endif
                </td>
                <td class="px-4 py-3">{{ $donation->donation_date->format('M d, Y') }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <!-- EDIT button -->
                    <a href="{{ route('blood.edit', $donation->id) }}"
                       class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
                        Edit
                    </a>

                    <!-- DELETE form -->
                    <form action="{{ route('blood.destroy', $donation->id) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">

                        @csrf
                        
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty

            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                    No blood donation records found. Add one above!
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- PAGINATION LINKS -->
<div class="mt-6">
    {{ $donations->links() }}
</div>
@endsection