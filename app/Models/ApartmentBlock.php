<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApartmentBlock extends Model{

    use HasFactory;

    protected $guarded=['id'];
    protected $with=['block_type'];

    public function app(){
        return $this->belongsTo(Application::class, 'app_id');
    }

    public function apartment(){
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }

    public function block_type(){
        return $this->belongsTo(Status::class, 'block_type_id');
    }

    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }

}
