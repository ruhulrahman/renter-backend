<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $guarded = ['id'];

    public function app(){
        return $this->belongsTo(Application::class, 'app_id');
    }

    public function apartment(){
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }

    public function unit(){
        return $this->belongsTo(ApartmentUnit::class, 'unit_id');
    }

    public function tenant(){
        return $this->belongsTo(Stakeholder::class, 'tenant_id');
    }

    public function tenant_agreement(){
        return $this->belongsTo(TenancyAgreement::class, 'tenant_agreement_id');
    }

    public function payment_status(){
        return $this->belongsTo(Status::class, 'payment_status_id');
    }
}
