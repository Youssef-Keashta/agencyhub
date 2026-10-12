<?php

namespace App\Models;

use App\Enums\CampaignStatus;
use App\Enums\CampaignChannel;
use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Campaign extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $fillable = [
        'client_id',
        'name',
        'channel',
        'budget',
        'start_date',
        'end_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'status' => CampaignStatus::class,
        'channel' => CampaignChannel::class,
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}