<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhoWeightStandard extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'month',
        'gender',
        'sd_min_3',
        'sd_min_2',
        'sd_min_1',
        'median',
        'sd_plus_1',
        'sd_plus_2',
        'sd_plus_3',
    ];

    protected function casts(): array
    {
        return [
            'month' => 'integer',
            'sd_min_3' => 'float',
            'sd_min_2' => 'float',
            'sd_min_1' => 'float',
            'median' => 'float',
            'sd_plus_1' => 'float',
            'sd_plus_2' => 'float',
            'sd_plus_3' => 'float',
        ];
    }
}
