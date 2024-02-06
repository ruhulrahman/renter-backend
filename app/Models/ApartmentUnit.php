<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApartmentUnit extends Model{

    protected $guarded=['id'];
    protected $appends=['floor_name'];
    protected $with=['unit_type', 'floor'];

    public function app(){
        return $this->belongsTo(Application::class, 'app_id');
    }

    public function apartment(){
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }

    public function unit_type(){
        return $this->belongsTo(Status::class, 'unit_type_id');
    }

    public function floor(){
        return $this->belongsTo(Status::class, 'floor_id');
    }

    public function getFloorNameAttribute(){

        if ($this->floor_number) {
            $floor_number = (int) $this->floor_number;
            return cardinalNumberToOrdinalNumber($floor_number);
        } else {
            return '';
        }
    }

    public function current_tenant(){
        return $this->belongsTo(Stakeholder::class, 'current_tenant_id');
    }

    public function owners(){
        return $this->hasMany(ApartmentOwner::class, 'unit_id');
    }

    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }

}
