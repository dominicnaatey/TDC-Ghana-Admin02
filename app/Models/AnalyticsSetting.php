<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsSetting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'service_account_json' => 'encrypted',
    ];
}
