<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    protected $table = 'family_members';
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

    public function dmp_tenant(){
        return $this->belongsTo(ApartmentUnit::class, 'dmp_tenant_reg_form_id');
    }
}
