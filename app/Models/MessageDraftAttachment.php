<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageDraftAttachment extends Model
{
    protected $fillable = ['message_draft_id','original_name','stored_path','mime','size'];

    public function draft(): BelongsTo {
        return $this->belongsTo(MessageDraft::class, 'message_draft_id');
    }
}
