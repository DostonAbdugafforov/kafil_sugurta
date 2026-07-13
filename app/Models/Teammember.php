<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $table = 'team_members';

    protected $fillable = [
        'name',
        'role',
        'email',
        'photo',
        'order',
    ];

    protected function photo(): Attribute
    {
        return Attribute::make(
            get: function (?string $value) {
                if (!$value) {
                    return null;
                }

                if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
                    return $value;
                }

                return asset('storage/' . ltrim($value, '/'));
            },
        );
    }

    protected function initials(): Attribute
    {
        return Attribute::make(
            get: function () {
                $parts = preg_split('/\s+/', trim($this->name));
                $letters = array_map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)), array_filter($parts));

                return implode('', array_slice($letters, 0, 2));
            },
        );
    }
}