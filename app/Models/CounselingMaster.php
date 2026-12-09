<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CounselingMaster extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'content',
    ];

    public function visits(): BelongsToMany
    {
        return $this->belongsToMany(PosyanduVisit::class, 'posyandu_counseling');
    }

    public static function generateNextCode(): string
    {
        $codes = static::query()->pluck('code');
        $max = 0;

        foreach ($codes as $code) {
            if (preg_match('/^PL(\d+)$/i', $code, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        return 'PL'.str_pad((string) ($max + 1), 2, '0', STR_PAD_LEFT);
    }
}
