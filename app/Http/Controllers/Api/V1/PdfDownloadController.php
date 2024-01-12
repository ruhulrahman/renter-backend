<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// use Barryvdh\DomPDF\Facade\Pdf;
use PDF;

class PdfDownloadController extends Controller{

    public function index(Request $req, $name, $hash_args=[]){

        // $hashids = new \Hashids\Hashids('sams_pay_export_hash_salt', 30);
        // $args = $hashids->decode($hash_args);

        if($name == 'dmp_tenant_detail_info_id'){

			$searchingData = new \stdClass;
			// $searchingData->heading = 'Glass Inventory Invoice';

            // $auth_user = model('User')::with('company')->find($req->auth_user_id);
            // $company = $auth_user->company;
            // $searchingData->generated_by = $auth_user->name;
            $searchingData->generated_at =  date("d M Y");

            $pdf = PDF::loadView('pdf.dmp_tenant_registration_info', [], [], [
                'default_font_size'          => '15',
                'margin_left'                => 0,
                'margin_right'               => 0,
                'margin_top'                 => 0,
                'margin_bottom'              => 0,
            ]);
            // $fileName = 'invoice-#'.$invoice->invoice_code.'-'.date("d-m-Y-H-i-s");
            $fileName = 'Dmp Tenant Registration Info -'.date("d-m-Y-H-i-s");
            // return $pdf->download($fileName.'.pdf');
            return $pdf->stream($fileName.'.pdf');

        }

    }

}
