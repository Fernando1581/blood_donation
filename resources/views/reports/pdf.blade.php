<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blood Donation Report</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif; /* Simple font for PDF */
            font-size: 12px;
            color: #333;
            padding: 20px;
        }

        /* HEADER SECTION */
        .header {
            text-align: center;
            border-bottom: 3px solid #b91c1c; /* dark red */
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 22px;
            color: #b91c1c;
            margin-bottom: 4px;
        }
        .header p {
            font-size: 11px;
            color: #666;
        }

        /* SUMMARY CARDS */
        .summary-grid {
            display: table; 
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-card {
            display: table-cell;
            width: 25%;
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            vertical-align: middle;
        }
        .summary-card .label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
        }
        .summary-card .value {
            font-size: 24px;
            font-weight: bold;
            color: #b91c1c;
        }

        /* TABLES */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #b91c1c;
            color: white;
            padding: 8px 10px;
            text-align: left;
            font-size: 11px;
        }
        td {
            padding: 7px 10px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
        }
        tr:nth-child(even) { background-color: #fef2f2; }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #b91c1c;
            margin: 15px 0 8px 0;
            padding-bottom: 4px;
            border-bottom: 1px solid #b91c1c;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .badge-available { color: #16a34a; font-weight: bold; }
        .badge-used { color: #2563eb; font-weight: bold; }
        .badge-expired { color: #dc2626; font-weight: bold; }
    </style>
</head>
<body>

    <!-- PDF HEADER -->
    <div class="header">
        <h1>Blood Donation Management System</h1>
        <p>Date Generated: <strong>{{ $generatedDate }}</strong></p>
    </div>

    <!-- SUMMARY SECTION -->
    <div class="section-title">Inventory Summary</div>
    <div class="summary-grid">
        <div class="summary-card">
            <div class="label">Total Records</div>
            <div class="value">{{ $totalRecords }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Available Bags</div>
            <div class="value" style="color: #16a34a;">{{ $totalAvailable }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Used Bags</div>
            <div class="value" style="color: #2563eb;">{{ $totalUsed }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Expired Bags</div>
            <div class="value" style="color: #dc2626;">{{ $totalExpired }}</div>
        </div>
    </div>

    <!-- BLOOD TYPE SUMMARY TABLE -->
    <div class="section-title">Blood Type Summary</div>
    <table>
        <thead>
            <tr>
                <th>Blood Type</th>
                <th>Total Bags</th>
                <th>Available</th>
                <th>Used</th>
                <th>Expired</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bloodTypeSummary as $row)
            <tr>
                <td><strong>{{ $row->blood_type }}</strong></td>
                <td>{{ $row->total }}</td>
                <td class="badge-available">{{ $row->available }}</td>
                <td class="badge-used">{{ $row->used }}</td>
                <td class="badge-expired">{{ $row->expired }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- DETAILED RECORDS TABLE -->
    <div class="section-title">Detailed Donation Records</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Donor Name</th>
                <th>Blood Type</th>
                <th>Bags</th>
                <th>Status</th>
                <th>Donation Date</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($donations as $i => $donation)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $donation->donor_name }}</td>
                <td><strong>{{ $donation->blood_type }}</strong></td>
                <td>{{ $donation->bags_donated }}</td>
                <td class="badge-{{ $donation->status }}">
                    {{ ucfirst($donation->status) }}
                </td>
                <td>{{ $donation->donation_date->format('M d, Y') }}</td>
                <td>{{ $donation->notes ?? 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; color:#999;">No records found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>