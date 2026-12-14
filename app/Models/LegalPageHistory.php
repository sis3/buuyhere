<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LegalPageHistory extends Model
{
    use HasFactory;

    protected $table = 'legal_page_histories';

    protected $fillable = [
        'legal_page_id',
        'version',
        'title',
        'content',
        'summary',
        'modified_by',
        'change_note'
    ];

    protected $casts = [
        'version' => 'integer'
    ];

    public function legalPage()
    {
        return $this->belongsTo(LegalPage::class);
    }

    public function modifier()
    {
        return $this->belongsTo(User::class, 'modified_by');
    }
}
