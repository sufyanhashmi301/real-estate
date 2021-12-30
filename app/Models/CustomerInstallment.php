<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerInstallment extends Model
{
    use HasFactory;
    protected $table = 'customer_installments';
    protected $fillable = [
        'customer_id',
        'property_id',
        'monthly_installment',
        'due_date',
        'status',
        'OI_ID'
    ];
}
