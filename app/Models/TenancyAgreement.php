<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenancyAgreement extends Model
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

    public function stakeholder(){
        return $this->belongsTo(Stakeholder::class, 'stakeholder_id');
    }

    public function agreement_status(){
        return $this->belongsTo(Status::class, 'agreement_status_id');
    }

}
