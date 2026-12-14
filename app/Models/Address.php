<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Address extends Model
{
    use HasFactory;

    // Types d'adresse
    const TYPE_SHIPPING = 'shipping';
    const TYPE_BILLING = 'billing';

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_id',
        'type',
        'first_name',
        'last_name',
        'company',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postal_code',
        'country',
        'phone',
        'email',
        'is_default',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_default' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Les valeurs par défaut pour les attributs du modèle.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'type' => self::TYPE_SHIPPING,
        'country' => 'Malaysia',
        'is_default' => false,
    ];

    /**
     * Boot du modèle.
     */
    protected static function boot()
    {
        parent::boot();

        // Quand on crée une adresse par défaut, désactiver les autres du même type
        static::creating(function ($address) {
            if ($address->is_default) {
                self::where('customer_id', $address->customer_id)
                    ->where('type', $address->type)
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }
        });

        // Quand on met à jour une adresse en par défaut, désactiver les autres
        static::updating(function ($address) {
            if ($address->isDirty('is_default') && $address->is_default) {
                self::where('customer_id', $address->customer_id)
                    ->where('type', $address->type)
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }
        });
    }

    /**
     * Relation avec le client.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relation avec les commandes (adresse de livraison).
     */
    public function shippingOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'shipping_address_id');
    }

    /**
     * Relation avec les commandes (adresse de facturation).
     */
    public function billingOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'billing_address_id');
    }

    /**
     * Scope pour les adresses de livraison.
     */
    public function scopeShipping($query)
    {
        return $query->where('type', self::TYPE_SHIPPING);
    }

    /**
     * Scope pour les adresses de facturation.
     */
    public function scopeBilling($query)
    {
        return $query->where('type', self::TYPE_BILLING);
    }

    /**
     * Scope pour les adresses par défaut.
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Scope pour un type spécifique.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Accesseur pour le nom complet.
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    /**
     * Accesseur pour l'adresse complète formatée.
     */
    public function getFullAddressAttribute(): string
    {
        $parts = [];

        if (!empty($this->address_line_1)) {
            $parts[] = $this->address_line_1;
        }

        if (!empty($this->address_line_2)) {
            $parts[] = $this->address_line_2;
        }

        $cityParts = [];
        if (!empty($this->city)) {
            $cityParts[] = $this->city;
        }

        if (!empty($this->postal_code)) {
            $cityParts[] = $this->postal_code;
        }

        if (!empty($cityParts)) {
            $parts[] = implode(' ', $cityParts);
        }

        if (!empty($this->state)) {
            $parts[] = $this->state;
        }

        if (!empty($this->country)) {
            $parts[] = $this->country;
        }

        return implode(', ', $parts);
    }

    /**
     * Accesseur pour l'adresse sur une ligne (pour les formulaires).
     */
    public function getSingleLineAddressAttribute(): string
    {
        $address = $this->address_line_1;

        if (!empty($this->address_line_2)) {
            $address .= ', ' . $this->address_line_2;
        }

        return $address;
    }

    /**
     * Accesseur pour le téléphone formaté.
     */
    public function getFormattedPhoneAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', $this->phone);

        if (strlen($phone) === 10) {
            // Format ivoirient: +225
            return substr($phone, 0, 3) . '-' . substr($phone, 3, 3) . ' ' . substr($phone, 6);
        }

        if (strlen($phone) === 11) {
            // Format avec indicatif: 60-12-345 6789
            return substr($phone, 0, 2) . '-' . substr($phone, 2, 2) . '-' . substr($phone, 4, 3) . ' ' . substr($phone, 7);
        }

        return $this->phone;
    }

    /**
     * Accesseur pour le type formaté.
     */
    public function getFormattedTypeAttribute(): string
    {
        return $this->type === self::TYPE_SHIPPING ? 'Shipping Address' : 'Billing Address';
    }

    /**
     * Accesseur pour l'icône du type.
     */
    public function getTypeIconAttribute(): string
    {
        return $this->type === self::TYPE_SHIPPING ? 'fas fa-truck' : 'fas fa-file-invoice';
    }

    /**
     * Accesseur pour la classe CSS du badge de type.
     */
    public function getTypeBadgeClassAttribute(): string
    {
        return $this->type === self::TYPE_SHIPPING ? 'bg-info' : 'bg-warning';
    }

    /**
     * Accesseur pour vérifier si c'est une adresse par défaut.
     */
    public function getIsDefaultBadgeAttribute(): string
    {
        if ($this->is_default) {
            return '<span class="badge bg-success"><i class="fas fa-star me-1"></i>Default</span>';
        }

        return '<span class="badge bg-secondary">Alternative</span>';
    }

    /**
     * Accesseur pour les initiales du nom.
     */
    public function getInitialsAttribute(): string
    {
        $initials = '';

        if (!empty($this->first_name)) {
            $initials .= strtoupper(substr($this->first_name, 0, 1));
        }

        if (!empty($this->last_name)) {
            $initials .= strtoupper(substr($this->last_name, 0, 1));
        }

        return $initials ?: 'NA';
    }

    /**
     * Méthode pour définir cette adresse comme adresse par défaut.
     */
    public function setAsDefault(): bool
    {
        return $this->update(['is_default' => true]);
    }

    /**
     * Méthode pour vérifier si cette adresse peut être supprimée.
     * Ne peut pas supprimer si utilisée dans des commandes.
     */
    public function canBeDeleted(): bool
    {
        $usedInShipping = $this->shippingOrders()->exists();
        $usedInBilling = $this->billingOrders()->exists();

        return !$usedInShipping && !$usedInBilling;
    }

    /**
     * Méthode pour dupliquer cette adresse.
     */
    public function duplicate(array $overrides = []): Address
    {
        $attributes = $this->toArray();

        // Supprimer les attributs non remplissables
        unset($attributes['id'], $attributes['created_at'], $attributes['updated_at']);

        // Appliquer les overrides
        $attributes = array_merge($attributes, $overrides);

        // S'assurer que la copie n'est pas par défaut
        $attributes['is_default'] = false;

        return self::create($attributes);
    }

    /**
     * Méthode pour convertir en adresse de facturation.
     */
    public function convertToBilling(): bool
    {
        return $this->update(['type' => self::TYPE_BILLING]);
    }

    /**
     * Méthode pour convertir en adresse de livraison.
     */
    public function convertToShipping(): bool
    {
        return $this->update(['type' => self::TYPE_SHIPPING]);
    }

    /**
     * Méthode pour vérifier si l'adresse est complète (tous les champs requis remplis).
     */
    public function isComplete(): bool
    {
        $requiredFields = [
            'first_name',
            'last_name',
            'address_line_1',
            'city',
            'state',
            'postal_code',
            'country',
            'phone',
        ];

        foreach ($requiredFields as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Méthode pour obtenir un résumé de l'adresse (pour les emails, etc.).
     */
    public function getSummary(): string
    {
        $summary = "{$this->full_name}\n";
        $summary .= "{$this->single_line_address}\n";
        $summary .= "{$this->city}, {$this->postal_code}\n";
        $summary .= "{$this->state}, {$this->country}\n";
        $summary .= "Phone: {$this->formatted_phone}";

        if (!empty($this->company)) {
            $summary = "{$this->company}\n" . $summary;
        }

        return $summary;
    }

    /**
     * Méthode pour comparer avec une autre adresse.
     */
    public function isSameAs(Address $otherAddress): bool
    {
        $fieldsToCompare = [
            'first_name',
            'last_name',
            'company',
            'address_line_1',
            'address_line_2',
            'city',
            'state',
            'postal_code',
            'country',
            'phone',
        ];

        foreach ($fieldsToCompare as $field) {
            if ($this->$field !== $otherAddress->$field) {
                return false;
            }
        }

        return true;
    }
}
