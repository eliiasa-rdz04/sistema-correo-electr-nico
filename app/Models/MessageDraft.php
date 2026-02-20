<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MessageDraft extends Model
{
    protected $fillable = [
        'author_id','to_email','folio','solicitante','oficio_number','subject','body'
    ];

    public function author(): BelongsTo {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function attachments(): HasMany {
        return $this->hasMany(MessageDraftAttachment::class);
    }
}
