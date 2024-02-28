<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apartment extends Model{

    protected $guarded=['id'];
    protected $with=['owner_type'];

    public function app(){
        return $this->belongsTo(Application::class, 'app_id');
    }

    public function owner_type(){
        return $this->belongsTo(Status::class, 'owner_type_id');
    }

    public function owner(){
        return $this->belongsTo(Stakeholder::class, 'owner_id');
    }

    public function address_info(){
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function address(){
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function units(){
        return $this->hasMany(ApartmentUnit::class, 'apartment_id');
    }

    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }

}
