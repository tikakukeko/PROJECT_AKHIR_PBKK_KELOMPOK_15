<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    public const STATUS_OPEN = 'open';
    public const STATUS_TRIAGED = 'triaged';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_LOCKED = 'locked';

    public const ACTIVE_STATUSES = [
        self::STATUS_OPEN,
        self::STATUS_TRIAGED,
        self::STATUS_IN_PROGRESS,
    ];

    public const STATUS_LABELS = [
        self::STATUS_OPEN => 'Lapor',
        self::STATUS_TRIAGED => 'Triase Prioritas',
        self::STATUS_IN_PROGRESS => 'Ditanggapi',
        self::STATUS_RESOLVED => 'Selesai',
        self::STATUS_LOCKED => 'Terkunci',
    ];

    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';
    public const PRIORITY_CRITICAL = 'critical';

    public const PRIORITY_LABELS = [
        self::PRIORITY_LOW => 'Rendah (Low)',
        self::PRIORITY_MEDIUM => 'Sedang (Medium)',
        self::PRIORITY_HIGH => 'Tinggi (High)',
        self::PRIORITY_CRITICAL => 'Kritis (Critical)',
    ];

    public const IMPACT_LABELS = [
        1 => '1 - Rendah (Individu)',
        2 => '2 - Sedang (Kelompok/Unit)',
        3 => '3 - Tinggi (Banyak Pengguna/Layanan Utama)',
    ];

    public const URGENCY_LABELS = [
        1 => '1 - Rendah (Dapat Menunggu)',
        2 => '2 - Sedang (Perlu Penanganan Hari Ini)',
        3 => '3 - Tinggi (Menghambat Aktivitas Segera)',
    ];

    protected $fillable = [
        'ticket_code',
        'reporter_id',
        'assignee_id',
        'category_id',
        'title',
        'description',
        'impact',
        'urgency',
        'priority_score',
        'priority_level',
        'status',
        'sla_deadline_at',
        'is_escalated',
        'escalated_at',
        'resolved_at',
        'locked_at',
        'resolution_note',
    ];

    protected function casts(): array
    {
        return [
            'impact' => 'integer',
            'urgency' => 'integer',
            'priority_score' => 'integer',
            'sla_deadline_at' => 'datetime',
            'is_escalated' => 'boolean',
            'escalated_at' => 'datetime',
            'resolved_at' => 'datetime',
            'locked_at' => 'datetime',
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(TicketResponse::class)->orderBy('created_at');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(TicketLog::class)->orderByDesc('created_at');
    }

    public function isLocked(): bool
    {
        return $this->status === self::STATUS_LOCKED;
    }

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true);
    }

    public function isSlaBreached(): bool
    {
        if (! $this->isActive()) {
            return $this->is_escalated;
        }

        return now()->greaterThan($this->sla_deadline_at);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function priorityLabel(): string
    {
        return self::PRIORITY_LABELS[$this->priority_level] ?? ucfirst($this->priority_level);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_OPEN => 'bg-secondary',
            self::STATUS_TRIAGED => 'bg-info text-dark',
            self::STATUS_IN_PROGRESS => 'bg-primary',
            self::STATUS_RESOLVED => 'bg-success',
            self::STATUS_LOCKED => 'bg-dark',
            default => 'bg-secondary',
        };
    }

    public function priorityBadgeClass(): string
    {
        return match ($this->priority_level) {
            self::PRIORITY_LOW => 'bg-success-subtle text-success border border-success-subtle',
            self::PRIORITY_MEDIUM => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            self::PRIORITY_HIGH => 'bg-orange text-white',
            self::PRIORITY_CRITICAL => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
