<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DisasterReport extends Model
{
    protected $fillable = ['user_id', 'phone', 'disaster_type', 'incident_date', 'incident_time', 'location', 'latitude', 'longitude', 'description', 'photo_path', 'status', 'operator_note'];

    protected function casts(): array
    {
        return ['incident_date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ReportPhoto::class);
    }
}
