<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nik',
        'name',
        'gender',
        'birth_place',
        'birth_date',
        'father_name',
        'mother_name',
        'address',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function visits(): HasMany
    {
        return $this->hasMany(PosyanduVisit::class, 'client_id');
    }

    public function getAgeInMonths(?Carbon $atDate = null): int
    {
        $target = ($atDate ?? Carbon::now())->copy()->startOfDay();
        $birth = Carbon::parse($this->birth_date)->startOfDay();

        if ($target->lt($birth)) {
            return 0;
        }

        $months = (int) $birth->diffInMonths($target);

        return max(0, min(60, $months));
    }

    public function getFormattedAge(?Carbon $atDate = null): string
    {
        $target = ($atDate ?? Carbon::now())->copy()->startOfDay();
        $birth = Carbon::parse($this->birth_date)->startOfDay();

        if ($target->lt($birth)) {
            return '0 tahun 0 bulan 0 hari';
        }

        $diff = $birth->diff($target);

        return "{$diff->y} tahun {$diff->m} bulan {$diff->d} hari";
    }
}
