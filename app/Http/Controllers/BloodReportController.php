<?php

namespace App\Http\Controllers;
use App\Models\BloodDonation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BloodReportController extends Controller
{
    public function index()
    {
        $totalRecords = BloodDonation::count();

        $totalAvailable = BloodDonation::where('status', 'available')->sum('bags_donated');
        $totalUsed      = BloodDonation::where('status', 'used')->sum('bags_donated');
        $totalExpired   = BloodDonation::where('status', 'expired')->sum('bags_donated');

        $bloodTypeSummary = BloodDonation::selectRaw('
            blood_type,
            SUM(bags_donated) as total,
            SUM(CASE WHEN status = "available" THEN bags_donated ELSE 0 END) as available,
            SUM(CASE WHEN status = "used" THEN bags_donated ELSE 0 END) as used,
            SUM(CASE WHEN status = "expired" THEN bags_donated ELSE 0 END) as expired
        ')
        ->groupBy('blood_type')
        ->orderBy('blood_type')
        ->get();

        return view('reports.index', compact(
            'totalRecords',
            'totalAvailable',
            'totalUsed',
            'totalExpired',
            'bloodTypeSummary'
        ));
    }

    public function exportPdf()
    {
        $totalRecords     = BloodDonation::count();
        $totalAvailable   = BloodDonation::where('status', 'available')->sum('bags_donated');
        $totalUsed        = BloodDonation::where('status', 'used')->sum('bags_donated');
        $totalExpired     = BloodDonation::where('status', 'expired')->sum('bags_donated');
        $bloodTypeSummary = BloodDonation::selectRaw('
            blood_type,
            SUM(bags_donated) as total,
            SUM(CASE WHEN status = "available" THEN bags_donated ELSE 0 END) as available,
            SUM(CASE WHEN status = "used" THEN bags_donated ELSE 0 END) as used,
            SUM(CASE WHEN status = "expired" THEN bags_donated ELSE 0 END) as expired
        ')
        ->groupBy('blood_type')
        ->orderBy('blood_type')
        ->get();

        $donations = BloodDonation::orderBy('donation_date', 'desc')->get();

        $generatedDate = now()->format('F d, Y h:i A');

        $pdf = Pdf::loadView('reports.pdf', compact(
            'totalRecords',
            'totalAvailable',
            'totalUsed',
            'totalExpired',
            'bloodTypeSummary',
            'donations',
            'generatedDate'
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('blood-donation-report-' . now()->format('Y-m-d') . '.pdf');
    }
}
