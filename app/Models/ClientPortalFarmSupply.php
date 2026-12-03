<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalFarmSupply extends Model
{
    protected $table = 'b0520_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'contact_name', 'contract_until', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
