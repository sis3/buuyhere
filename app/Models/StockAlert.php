<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Demande « Prévenez-moi quand ce produit est disponible ».
 */
class StockAlert extends Model
{
    public const CHANNEL_EMAIL = 'email';
    public const CHANNEL_WHATSAPP = 'whatsapp';
    public const CHANNEL_BOTH = 'both';

    public const STATUS_PENDING = 'pending';
    public const STATUS_NOTIFIED = 'notified';
    public const STATUS_CANCELLED = 'cancelled';

    public const CHANNEL_LABELS = [
        self::CHANNEL_EMAIL => 'Email',
        self::CHANNEL_WHATSAPP => 'WhatsApp',
        self::CHANNEL_BOTH => 'Email et WhatsApp',
    ];

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'En attente',
        self::STATUS_NOTIFIED => 'Prévenue',
        self::STATUS_CANCELLED => 'Désinscrite',
    ];

    protected $fillable = [
        'product_id', 'customer_id', 'name', 'email', 'phone', 'channel', 'status',
        'token', 'email_sent_at', 'whatsapp_sent_at', 'notified_at', 'ip',
    ];

    protected $casts = [
        'email_sent_at' => 'datetime',
        'whatsapp_sent_at' => 'datetime',
        'notified_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (StockAlert $alert) {
            $alert->token = $alert->token ?: Str::random(40);
            $alert->status = $alert->status ?: self::STATUS_PENDING;
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /* ---------- Canaux ---------- */

    public function wantsEmail(): bool
    {
        return in_array($this->channel, [self::CHANNEL_EMAIL, self::CHANNEL_BOTH], true) && filled($this->email);
    }

    public function wantsWhatsapp(): bool
    {
        return in_array($this->channel, [self::CHANNEL_WHATSAPP, self::CHANNEL_BOTH], true) && filled($this->phone);
    }

    /** Email encore à envoyer. */
    public function emailDue(): bool
    {
        return $this->status === self::STATUS_PENDING && $this->wantsEmail() && ! $this->email_sent_at;
    }

    /** Message WhatsApp encore à envoyer (l'admin l'envoie en un clic). */
    public function whatsappDue(): bool
    {
        return $this->status === self::STATUS_PENDING && $this->wantsWhatsapp() && ! $this->whatsapp_sent_at;
    }

    /** Passe la demande en « prévenue » quand tous les canaux demandés sont faits. */
    public function refreshStatus(): void
    {
        if ($this->status !== self::STATUS_PENDING) {
            return;
        }

        $emailDone = ! $this->wantsEmail() || $this->email_sent_at;
        $whatsappDone = ! $this->wantsWhatsapp() || $this->whatsapp_sent_at;

        if ($emailDone && $whatsappDone) {
            $this->status = self::STATUS_NOTIFIED;
            $this->notified_at = now();
        }

        $this->save();
    }

    /* ---------- Affichage ---------- */

    public function getChannelLabelAttribute(): string
    {
        return self::CHANNEL_LABELS[$this->channel] ?? $this->channel;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: ($this->email ?: ($this->phone ?: 'Client'));
    }

    /* ---------- Filtres ---------- */

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /** Demandes dont le produit est disponible et dont le WhatsApp reste à envoyer. */
    public function scopeWhatsappToSend(Builder $query): Builder
    {
        return $query->pending()
            ->whereIn('channel', [self::CHANNEL_WHATSAPP, self::CHANNEL_BOTH])
            ->whereNotNull('phone')
            ->whereNull('whatsapp_sent_at')
            ->whereHas('product', fn ($q) => $q->available());
    }
}
