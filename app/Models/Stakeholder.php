<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stakeholder extends Model
{
    protected $guarded = ['id'];

    public function address(){
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function type(){
        return $this->belongsTo(Status::class, 'type_id');
    }
}
