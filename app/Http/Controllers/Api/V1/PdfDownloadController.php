<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// use Barryvdh\DomPDF\Facade\Pdf;
use PDF;
use Rakibhstu\Banglanumber\NumberToBangla;

class PdfDownloadController extends Controller{

    public function index(Request $req, $name, $hash_args=[]){

        $numto = new NumberToBangla();

        // $hashids = new \Hashids\Hashids('sams_pay_export_hash_salt', 30);
        // $args = $hashids->decode($hash_args);

        if($name == 'dmp_tenant_detail_info_id'){

            if (!$req->id && !$req->unit_id) {
                abort(422, 'id and unit id missing');
            }

            info($req->all());

            $tenant = model('DmpTenant')::with(
                'marital_status',
                'religious_status',
                'family_members',
            )->find($req->id);

			$searchingData = new \stdClass;
            $searchingData->generated_at =  date("d M Y");

            foreach($tenant->family_members as $key => $item) {
                $item->sl = $numto->bnNum($key + 1); 
                $item->age = $numto->bnNum($item->age);
                // $item->mobile = $numto->bnNum('-'.$item->mobile);
                // $item->mobile = $numto->bnNum('+880-1638584622');
            }

            $data = [
                'tenant' => $tenant,
                'searchingData' => $searchingData,
            ];

            $pdf = PDF::loadView('pdf.dmp_tenant_registration_info', $data, [], [
                'default_font_size'          => '16',
                'margin_left'                => 0,
                'margin_right'               => 0,
                'margin_top'                 => 0,
                'margin_bottom'              => 0,
                'show_watermark'             => false,
            ]);
            // $fileName = 'invoice-#'.$invoice->invoice_code.'-'.date("d-m-Y-H-i-s");
            $fileName = 'Dmp Tenant Registration Info -'.date("d-m-Y-H-i-s");
            // return $pdf->download($fileName.'.pdf');
            return $pdf->stream($fileName.'.pdf');

        }

    }

}
