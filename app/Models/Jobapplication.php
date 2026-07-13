<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $table = 'job_applications';

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'position',
        'resume_path',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    protected function resumeUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->resume_path ? asset('storage/' . ltrim($this->resume_path, '/')) : null,
        );
    }
}