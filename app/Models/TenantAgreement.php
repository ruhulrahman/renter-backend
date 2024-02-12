<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantAgreement extends Model
{
    protected $guarded=['id'];
    protected $appends = ['document_url'];

    public function app(){
        return $this->belongsTo(Application::class, 'app_id');
    }

    public function apartment(){
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }

    public function unit(){
        return $this->belongsTo(ApartmentUnit::class, 'unit_id');
    }

    public function tenant(){
        return $this->belongsTo(Stakeholder::class, 'tenant_id');
    }

    public function agreement_status(){
        return $this->belongsTo(Status::class, 'agreement_status_id');
    }

    public function getDocumentUrlAttribute(){

        if($this->agreement_doc_media_id){
            return tmp_aws_media($this->agreement_doc_media_id);
        }
    }

}
