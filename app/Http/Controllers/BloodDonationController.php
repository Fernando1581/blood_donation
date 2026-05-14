<?php

namespace App\Http\Controllers;
use App\Models\BloodDonation;
use Illuminate\Http\Request;

class BloodDonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $donations = BloodDonation::latest()->paginate(10);
         return view('blood.index', compact('donations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blood.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'donor_name'    => 'required|string|max:255',
            'blood_type'    => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'bags_donated'  => 'required|integer|min:1',
            'status'        => 'required|in:available,used,expired',
            'donation_date' => 'required|date',
            'notes'         => 'nullable|string',
        ]);

         BloodDonation::create($request->all());
         return redirect()->route('blood.index')
            ->with('success', 'Blood donation record added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('blood.show', compact('bloodDonation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BloodDonation $bloodDonation)
    {
        return view('blood.edit', compact('bloodDonation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BloodDonation $bloodDonation)
    {
        $validated = $request->validate([
        'donor_name'    => 'required|string|max:255',
        'blood_type'    => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
        'bags_donated'  => 'required|integer|min:1',
        'status'        => 'required|in:available,used,expired',
        'donation_date' => 'required|date',
    ]);

    $bloodDonation->update($validated);

        return redirect()->route('blood.index')
            ->with('success', 'Blood donation record updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BloodDonation $bloodDonation)
    {
        $bloodDonation->delete();

        return redirect()->route('blood.index')
            ->with('success', 'Blood donation record deleted successfully!');
    }
}
