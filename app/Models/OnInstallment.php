<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnInstallment extends Model
{
    use HasFactory;
    protected $table = 'on_installments';
    protected $fillable = [
        'customer_id',
        'property_id',
        'fileno_id',
        'plotno_id',
        'installment_plan_id',
        'booking_fee',
        'member_fee',
        'down_payment',
        'allotment_fee',
        'registry_fee',
        'annual_charges',
        'total_installments',
        'monthly_installment',
        'agent_id',
        'agent_commission',
        'commission_schedule',
        'trans_code'
    ];

    public function customer(){
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function property(){
        return $this->belongsTo(Property::class, 'property_id', 'id');
    }

    public function fileNumber(){
        return $this->belongsTo(FileNumber::class, 'fileno_id', 'id');
    }

    public function plotNumber(){
        return $this->belongsTo(PlotNumber::class, 'plotno_id', 'id');
    }

    public function plan(){
        return $this->belongsTo(PaymentPlan::class, 'installment_plan_id', 'id');
    }

    public function agent(){
        return $this->belongsTo(Agent::class, 'agent_id', 'id');
    }
}
