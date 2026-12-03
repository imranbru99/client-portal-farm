<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalFarmCash extends Model
{
    protected $table = 'b0520_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'tax_amount', 'money_state', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
