<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalFarmParty extends Model
{
    protected $table = 'b0520_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'approved_flag', 'source_name', 'sequence_no'];

    protected $casts = ['credit_ok' => 'boolean', 'approved_flag' => 'boolean'];
}
