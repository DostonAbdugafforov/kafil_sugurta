<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    protected $fillable = [
        'full_name',
        'phone',
        'policy_number',
        'incident_date',
        'insurance_type',
        'description',
        'attachments',
        'is_read',
    ];

    protected $casts = [
        'attachments' => 'array',
        'is_read' => 'boolean',
        'incident_date' => 'date',
    ];
}