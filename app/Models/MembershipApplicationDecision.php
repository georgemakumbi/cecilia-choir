<?php

namespace App\Models;

use Database\Factories\MembershipApplicationDecisionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['membership_application_id', 'decided_by', 'decision', 'reason', 'decided_at'])]
class MembershipApplicationDecision extends Model
{
    /** @use HasFactory<MembershipApplicationDecisionFactory> */
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return ['decided_at' => 'datetime'];
    }

    public function membershipApplication(): BelongsTo
    {
        return $this->belongsTo(MembershipApplication::class);
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
