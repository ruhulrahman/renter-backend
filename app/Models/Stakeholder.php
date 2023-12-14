<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stakeholder extends Model
{
    protected $guarded = ['id'];
    protected $appends = ['avatar', 'nid_media'];

    public function address(){
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function address_info(){
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function type(){
        return $this->belongsTo(Status::class, 'type_id');
    }

    public function phone_country(){
        return $this->belongsTo(Country::class, 'phone_country_id');
    }

    public function emg_phone_country(){
        return $this->belongsTo(Country::class, 'emg_phone_country_id');
    }

    public function getAvatarAttribute(){

        if($this->avatar_media_id){
            // return aws_media_url($this->avatar_media_id);
            return tmp_aws_media($this->avatar_media_id);
        }
    }

    public function getNidMediaAttribute(){

        if($this->nid_media_id){
            return tmp_aws_media($this->nid_media_id);
        }
    }
}
