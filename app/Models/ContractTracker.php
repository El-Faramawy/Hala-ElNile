<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContractTracker extends Model
{
    use HasFactory;

    protected $table = 'contract_trackers';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'job_application_id',
        'contract_code',
        'passport_number',
        'applicant_name',
        'total_price_eur',
        'supplier_id',
        'supplier_cost_eur',
        'is_supplier_settled',
        'job_title',
        'city_name',
        'step',
        'status_text',
        'issue_date',
        'embassy_appointment',
        'notes',
        'stage_history',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'step' => 'integer',
            'total_price_eur' => 'decimal:2',
            'supplier_cost_eur' => 'decimal:2',
            'is_supplier_settled' => 'boolean',
            'is_active' => 'boolean',
            'issue_date' => 'date',
            'stage_history' => 'array',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function jobApplication(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class);
    }

    public function revenues(): HasMany
    {
        return $this->hasMany(Revenue::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function scheduledItems(): HasMany
    {
        return $this->hasMany(ScheduledItem::class);
    }
}
