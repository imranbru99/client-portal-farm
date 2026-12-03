<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalFarmDiary extends Model
{
    protected $table = 'b0520_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'severity', 'next_step', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
