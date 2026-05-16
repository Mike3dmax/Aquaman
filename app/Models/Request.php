<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Request extends Model
{
    protected $table = 'requests';

    protected $fillable = [
        'user_id',
        'document_type_id',
        'status',
        'reference_code',
        'purpose',
        'supporting_documents',
        'admin_notes',
        'approved_by',
        'approved_at',
        'released_at',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'released_at' => 'datetime',
            'supporting_documents' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function isReadyForPdf(): bool
    {
        if (!in_array($this->status, ['approved', 'ready', 'released'])) {
            return false;
        }
        if ($this->documentType->fee > 0 && $this->payment) {
            return $this->payment->status === 'paid';
        }
        return true;
    }
}
