<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PosyanduVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'period',
        'client_id',
        'height',
        'weight',
        'counseling_note',
        'visited_at',
    ];

    protected function casts(): array
    {
        return [
            'height' => 'float',
            'weight' => 'float',
            'visited_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function counselings(): BelongsToMany
    {
        return $this->belongsToMany(CounselingMaster::class, 'posyandu_counseling');
    }

    public function actions(): BelongsToMany
    {
        return $this->belongsToMany(ActionMaster::class, 'posyandu_action');
    }

    public function isWeighed(): bool
    {
        return $this->height !== null || $this->weight !== null;
    }

    public function isCounseled(): bool
    {
        return $this->counselings()->exists() && filled($this->counseling_note);
    }

    public function isActioned(): bool
    {
        return $this->actions()->exists();
    }
}
