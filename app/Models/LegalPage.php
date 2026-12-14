<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class LegalPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'content',
        'summary',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'version',
        'published_at',
        'last_modified_at',
        'last_modified_by'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'last_modified_at' => 'datetime',
        'version' => 'integer'
    ];

    public function modifier()
    {
        return $this->belongsTo(User::class, 'last_modified_by');
    }

    public function histories()
    {
        return $this->hasMany(LegalPageHistory::class)->orderBy('version', 'desc');
    }

    public function getExcerptAttribute()
    {
        return $this->summary ?? Str::limit(strip_tags($this->content), 200);
    }

    public function getFormattedContentAttribute()
    {
        return nl2br(e($this->content));
    }

    public function isPublished()
    {
        return !is_null($this->published_at) && $this->published_at <= now();
    }

    public static function getByType($type)
    {
        return self::where('type', $type)
            ->where('published_at', '<=', now())
            ->first();
    }

    public function createVersion($userId, $changeNote = null)
    {
        // Sauvegarder la version actuelle dans l'historique
        LegalPageHistory::create([
            'legal_page_id' => $this->id,
            'version' => $this->version,
            'title' => $this->title,
            'content' => $this->content,
            'summary' => $this->summary,
            'modified_by' => $userId,
            'change_note' => $changeNote
        ]);

        // Incrémenter la version
        $this->version += 1;
        $this->last_modified_at = now();
        $this->last_modified_by = $userId;
    }
}
