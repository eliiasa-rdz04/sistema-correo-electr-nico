<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'sender_id', 'recipient_id', 'subject', 'body', 'read_at', 'archived_at','folio', 'solicitante', 'oficio_number',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    public function sender(): BelongsTo { return $this->belongsTo(User::class, 'sender_id'); }
    public function recipient(): BelongsTo { return $this->belongsTo(User::class, 'recipient_id'); }

    public function attachments() {
    return $this->hasMany(\App\Models\MessageAttachment::class);
    }
    public function placements() {
    return $this->hasMany(\App\Models\MessageFolderPlacement::class);
    }



}
