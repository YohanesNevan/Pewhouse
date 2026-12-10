<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdoptionApplication extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'animal_id',
        'phone',
        'address',
        'reason_for_adoption',
        'status',
        'admin_notes',
        'reviewed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reviewed_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
