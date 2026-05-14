<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodDonation extends Model
{
    protected $fillable = [
        'donor_name',
        'blood_type',
        'bags_donated',
        'status',
        'donation_date',
        'notes',
    ];

    protected $casts = [
        'donation_date' => 'date',
    ];
}
