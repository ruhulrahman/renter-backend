<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApartmentBlock extends Model{

    use HasFactory;

    protected $guarded=['id'];

    public function app(){
        return $this->belongsTo(Application::class, 'app_id');
    }

    public function apartment(){
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }

}
