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

    public function agent(){
        return $this->belongsTo(Agent::class, 'agent_id', 'id');
    }
}
