<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalFarmRecord extends Model
{
    protected $table = 'b0520_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'handler_name', 'tax_amount', 'sequence_no'];

    protected $casts = ['irrigated' => 'boolean', 'tax_amount' => 'decimal:2'];
}
