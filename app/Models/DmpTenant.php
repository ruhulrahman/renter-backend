<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DmpTenant extends Model
{
    protected $table = 'dmp_tenant_reg_forms';
    protected $guarded = ['id'];
    protected $appends = ['avatar'];

    public function app(){
        return $this->belongsTo(Application::class, 'app_id');
    }

    public function apartment(){
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }

    public function unit(){
        return $this->belongsTo(ApartmentUnit::class, 'unit_id');
    }

    public function marital_status(){
        return $this->belongsTo(Status::class, 'marital_status_id');
    }

    public function religious_status(){
        return $this->belongsTo(Status::class, 'religious_status_id');
    }

    public function getAvatarAttribute(){

        if($this->avatar_media_id){
            return tmp_aws_media($this->avatar_media_id);
        }
    }

    public function family_members(){
        return $this->hasMany(FamilyMember::class, 'dmp_tenant_reg_form_id');
    }
}
