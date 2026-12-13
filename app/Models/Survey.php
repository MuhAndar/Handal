<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'school_id',
        'year',
        'total_score',
        'status',
        'validator_id',
        'verified_at',
        'expires_at',
        'revision_status',
        'revision_reason',
        'revision_requested_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'expires_at' => 'datetime',
        'revision_requested_at' => 'datetime',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function answers()
    {
        return $this->hasMany(SurveyAnswer::class);
    }

    public function getEffectiveExpiresAtAttribute()
    {
        if ($this->expires_at) {
            return $this->expires_at;
        }
        if (in_array($this->status, ['verified', 'approved']) && $this->updated_at) {
            return $this->updated_at->copy()->addYears(2);
        }
        return null;
    }

    public function getIsExpiredAttribute(): bool
    {
        $exp = $this->effective_expires_at;
        return $exp ? $exp->isPast() : false;
    }

    public function getHasDigitalBadgeAttribute(): bool
    {
        return in_array($this->status, ['verified', 'approved'])
            && !$this->is_expired
            && (float) $this->total_score > 75;
    }

    public function getRankLabelAttribute()
    {
        $score = (float) $this->total_score;

        if ($score > 85) return 'Sekolah Unggul Digital';
        if ($score > 75) return 'Sekolah Maju';
        if ($score > 50) return 'Sekolah Berkembang';
        if ($score >= 30) return 'Sekolah Pemula';
        return 'Sekolah Binaan';
    }

    public function getRankColorAttribute()
    {
        $score = (float) $this->total_score;

        if ($score > 85) return 'bg-cyan-100 text-cyan-700 border-cyan-200';
        if ($score > 75) return 'bg-slate-100 text-slate-700 border-slate-300';
        if ($score > 50) return 'bg-yellow-100 text-yellow-700 border-yellow-200';
        if ($score >= 30) return 'bg-gray-100 text-gray-600 border-gray-200';
        return 'bg-amber-900/10 text-amber-800 border-amber-300';
    }

    public function getRankIconAttribute()
    {
        $score = (float) $this->total_score;

        if ($score > 85) return 'bi-gem';
        if ($score > 75) return 'bi-trophy-fill';
        if ($score > 50) return 'bi-award-fill';
        if ($score >= 30) return 'bi-star-fill';
        return 'bi-shield-exclamation';
    }
}
