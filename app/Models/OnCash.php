<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnCash extends Model
{
    use HasFactory;
    protected $table = 'on_cashes';
    protected $fillable = [
        'select_customer_id',
        'select_property_id',
        'select_fileno_id',
        'select_plotno_id',
        'registry_fee',
        'agents',
        'target_details',
    ];
}
