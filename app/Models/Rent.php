<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rent extends Model
{
    protected $guarded=['id'];

    public function app(){
        return $this->belongsTo(Application::class, 'app_id');
    }

    public function apartment(){
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }

    public function apartment_block(){
        return $this->belongsTo(ApartmentBlock::class, 'apartment_block_id');
    }

    public function tenancy_agreement(){
        return $this->belongsTo(TenancyAgreement::class, 'tenancy_agreement_id');
    }

    public function payment_status(){
        return $this->belongsTo(Status::class, 'payment_status_id');
    }

    public function payment_method(){
        return $this->belongsTo(Status::class, 'payment_method_id');
    }

    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }

}
