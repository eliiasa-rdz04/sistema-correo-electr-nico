<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageFolderPlacement extends Model
{
    protected $fillable = ['message_id','user_id','folder_id'];

    public function message(): BelongsTo { return $this->belongsTo(Message::class); }
    public function folder(): BelongsTo { return $this->belongsTo(Folder::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
