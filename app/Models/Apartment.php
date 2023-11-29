<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apartment extends Model{

    use HasFactory;

    protected $guarded=['id'];

    public function app(){
        return $this->belongsTo(Application::class, 'app_id');
    }

    public function blocks(){
        return $this->hasMany(ApartmentBlock::class, 'apartment_id');
    }

    public function address(){
        return $this->belongsTo(Address::class, 'address_id');
    }

}
