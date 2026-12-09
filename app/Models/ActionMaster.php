<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ActionMaster extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'description',
    ];

    public function visits(): BelongsToMany
    {
        return $this->belongsToMany(PosyanduVisit::class, 'posyandu_action');
    }

    public static function generateNextCode(): string
    {
        $codes = static::query()->pluck('code');
        $max = 0;

        foreach ($codes as $code) {
            if (preg_match('/^TD(\d+)$/i', $code, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        return 'TD'.str_pad((string) ($max + 1), 2, '0', STR_PAD_LEFT);
    }
}
