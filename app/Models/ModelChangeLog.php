
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelChangeLog extends Model
{
    protected $fillable = [
        'subject_type',
        'subject_id',
        'event',
        'old_values',
        'new_values',
        'user_id',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }
}
