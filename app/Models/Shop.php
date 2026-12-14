<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'address',
        'city',
        'postal_code',
        'country',
        'phone',
        'email',
        'latitude',
        'longitude',
        'image',
        'is_active',
        'opening_time',
        'closing_time',
        'opening_days',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'opening_days' => 'array',
        'opening_time' => 'datetime:H:i',
        'closing_time' => 'datetime:H:i',
    ];

    protected $appends = [
        'full_address',
        'image_url',
        'opening_hours',
        'opening_days_formatted',
        'coordinates',
        'is_open_now',
        'is_open_today',
        'google_maps_url',
        'openstreetmap_url',
        'next_opening'
    ];

    /**
     * Helper pour obtenir les opening_days sous forme de tableau
     */
    protected function getOpeningDaysArray()
    {
        if (!$this->opening_days) {
            return [];
        }

        // Si c'est déjà un tableau, le retourner
        if (is_array($this->opening_days)) {
            return $this->opening_days;
        }

        // Si c'est une string JSON, la décoder
        if (is_string($this->opening_days) && str_starts_with($this->opening_days, '[')) {
            return json_decode($this->opening_days, true) ?: [];
        }

        return [];
    }

    /**
     * Adresse complète
     */
    public function getFullAddressAttribute()
    {
        return "{$this->address}, {$this->postal_code} {$this->city}, {$this->country}";
    }

    /**
     * URL de l'image
     */
    public function getImageUrlAttribute()
    {
        return \App\Support\Media::url($this->image, ['images/shops/', 'storage/shops/']);
    }

    /**
     * Horaires d'ouverture formatés
     */
    public function getOpeningHoursAttribute()
    {
        if (!$this->opening_time || !$this->closing_time) {
            return 'Sur rendez-vous';
        }

        return $this->opening_time->format('H:i') . ' - ' . $this->closing_time->format('H:i');
    }

    /**
     * Jours d'ouverture formatés
     */
    public function getOpeningDaysFormattedAttribute()
    {
        $openingDays = $this->getOpeningDaysArray();

        if (empty($openingDays)) {
            return 'À confirmer';
        }

        $daysMap = [
            'monday' => 'Lundi',
            'tuesday' => 'Mardi',
            'wednesday' => 'Mercredi',
            'thursday' => 'Jeudi',
            'friday' => 'Vendredi',
            'saturday' => 'Samedi',
            'sunday' => 'Dimanche',
        ];

        return collect($openingDays)
            ->map(fn($day) => $daysMap[$day] ?? ucfirst($day))
            ->join(', ');
    }

    /**
     * Coordonnées sous forme de tableau
     */
    public function getCoordinatesAttribute()
    {
        if ($this->latitude && $this->longitude) {
            return ['lat' => $this->latitude, 'lng' => $this->longitude];
        }
        return null;
    }

    /**
     * Vérifie si la boutique est ouverte aujourd'hui
     */
    public function getIsOpenTodayAttribute()
    {
        $openingDays = $this->getOpeningDaysArray();

        if (empty($openingDays)) {
            return false;
        }

        $today = strtolower(Carbon::now()->locale('fr')->dayName);
        return in_array($today, $openingDays);
    }

    /**
     * Vérifie si la boutique est ouverte en ce moment
     */
    public function getIsOpenNowAttribute()
    {
        if (!$this->is_open_today || !$this->opening_time || !$this->closing_time) {
            return false;
        }

        $now = Carbon::now();
        $openingTime = Carbon::createFromTimeString($this->opening_time->format('H:i'));
        $closingTime = Carbon::createFromTimeString($this->closing_time->format('H:i'));

        return $now->between($openingTime, $closingTime);
    }

    /**
     * Prochaine ouverture
     */
    public function getNextOpeningAttribute()
    {
        if ($this->is_open_now) {
            return 'Ouvert maintenant';
        }

        $openingDays = $this->getOpeningDaysArray();

        if (empty($openingDays)) {
            return 'Sur rendez-vous uniquement';
        }

        $today = strtolower(Carbon::now()->locale('fr')->dayName);
        $daysOfWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        // Trouver le prochain jour d'ouverture
        $currentIndex = array_search($today, $daysOfWeek);

        for ($i = 1; $i <= 7; $i++) {
            $nextDayIndex = ($currentIndex + $i) % 7;
            $nextDay = $daysOfWeek[$nextDayIndex];

            if (in_array($nextDay, $openingDays)) {
                $daysMap = [
                    'monday' => 'Lundi',
                    'tuesday' => 'Mardi',
                    'wednesday' => 'Mercredi',
                    'thursday' => 'Jeudi',
                    'friday' => 'Vendredi',
                    'saturday' => 'Samedi',
                    'sunday' => 'Dimanche',
                ];

                $openingTimeFormatted = $this->opening_time ? $this->opening_time->format('H:i') : '...';
                return "Réouverture {$daysMap[$nextDay]} à " . $openingTimeFormatted;
            }
        }

        return 'Fermé cette semaine';
    }

    /**
     * URL Google Maps
     */
    public function getGoogleMapsUrlAttribute()
    {
        if (!$this->latitude || !$this->longitude) {
            return null;
        }

        return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
    }

    /**
     * URL OpenStreetMap
     */
    public function getOpenStreetMapUrlAttribute()
    {
        if (!$this->latitude || !$this->longitude) {
            return null;
        }

        return "https://www.openstreetmap.org/?mlat={$this->latitude}&mlon={$this->longitude}#map=16/{$this->latitude}/{$this->longitude}";
    }

    /**
     * URL d'itinéraire Waze
     */
    public function getWazeUrlAttribute()
    {
        if (!$this->latitude || !$this->longitude) {
            return null;
        }

        return "https://www.waze.com/ul?ll={$this->latitude},{$this->longitude}&navigate=yes";
    }

    /**
     * Scope pour les boutiques ouvertes un jour spécifique
     */
    public function scopeOpenOn($query, $day)
    {
        $day = strtolower($day);
        return $query->whereJsonContains('opening_days', $day);
    }

    /**
     * Scope pour les boutiques ouvertes maintenant
     */
    public function scopeOpenNow($query)
    {
        $today = strtolower(Carbon::now()->locale('fr')->dayName);
        $currentTime = Carbon::now()->format('H:i:s');

        return $query->whereJsonContains('opening_days', $today)
            ->where('opening_time', '<=', $currentTime)
            ->where('closing_time', '>=', $currentTime);
    }

    /**
     * Scope pour les boutiques ouvertes un jour spécifique
     */
    /* public function scopeOpenOn($query, $day)
    {
        $day = strtolower($day);
        return $query->whereJsonContains('opening_days', $day);
    } */

    /**
     * Scope pour rechercher par ville ou nom
     */
    public function scopeSearch($query, $searchTerm)
    {
        return $query->where(function($q) use ($searchTerm) {
            $q->where('name', 'like', "%{$searchTerm}%")
              ->orWhere('city', 'like', "%{$searchTerm}%")
              ->orWhere('address', 'like', "%{$searchTerm}%")
              ->orWhere('postal_code', 'like', "{$searchTerm}%");
        });
    }

    /**
     * Formate les données pour OpenStreetMap
     */
    public function toMapMarker()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'address' => $this->full_address,
            'opening_hours' => $this->opening_hours,
            'opening_days' => $this->opening_days_formatted,
            'phone' => $this->phone,
            'email' => $this->email,
            'is_open_now' => $this->is_open_now,
            'next_opening' => $this->next_opening,
            'image_url' => $this->image_url,
            'google_maps_url' => $this->google_maps_url,
            'openstreetmap_url' => $this->openstreetmap_url,
            'waze_url' => $this->waze_url,
            'popup_content' => $this->getPopupContent(),
        ];
    }

    /**
     * Contenu HTML pour le popup de la carte
     */
    public function getPopupContent()
    {
        $statusClass = $this->is_open_now ? 'open' : 'closed';
        $statusText = $this->is_open_now ? 'OUVERT' : 'FERMÉ';

        return '
            <div class="shop-popup" style="min-width: 250px;">
                <h5 style="margin-top: 0; color: #0ea8ae;">' . e($this->name) . '</h5>
                <p style="margin: 5px 0;">
                    <i class="fas fa-map-marker-alt" style="color: #666;"></i>
                    ' . e($this->address) . '
                </p>
                <p style="margin: 5px 0;">
                    <i class="fas fa-clock" style="color: #666;"></i>
                    ' . e($this->opening_hours) . '
                </p>
                <p style="margin: 5px 0;">
                    <i class="fas fa-calendar" style="color: #666;"></i>
                    ' . e($this->opening_days_formatted) . '
                </p>
                <span class="shop-status ' . $statusClass . '"
                      style="display: inline-block; padding: 3px 8px; border-radius: 12px;
                             font-size: 12px; font-weight: bold; margin: 5px 0;">
                    ' . $statusText . '
                </span>
                <p style="margin: 5px 0; font-size: 12px; color: #666;">
                    ' . e($this->next_opening) . '
                </p>
                <hr style="margin: 10px 0;">
                <div style="display: flex; gap: 5px;">
                    <a href="' . route('shops.show', $this->slug) . '"
                       class="btn-map"
                       style="flex: 1; background: #0ea8ae; color: white; border: none;
                              padding: 5px 10px; text-align: center; text-decoration: none;
                              border-radius: 4px; font-size: 12px;">
                        <i class="fas fa-info-circle"></i> Détails
                    </a>
                    <a href="' . $this->google_maps_url . '" target="_blank"
                       class="btn-map"
                       style="flex: 1; background: #4285f4; color: white; border: none;
                              padding: 5px 10px; text-align: center; text-decoration: none;
                              border-radius: 4px; font-size: 12px;">
                        <i class="fas fa-map"></i> Itinéraire
                    </a>
                </div>
            </div>
        ';
    }

    /**
     * Récupère les boutiques avec distance calculée
     */
    public static function getWithDistance($latitude, $longitude)
    {
        return self::active()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($shop) use ($latitude, $longitude) {
                $shop->distance = $shop->calculateDistance($latitude, $longitude);
                return $shop;
            })
            ->sortBy('distance');
    }
}
