<?php

namespace App\Http\Controllers\Api\V1;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AjaxController extends Controller{

	public function get(Request $req, $name){

		$auth_user=$req->user();
		$auth_app=$auth_user->app;
		$carbon=new Carbon;
		$default_per_page = 10;

		if($name == "auth_user_info"){

			$user = model('User')::with('user_permissions.permission', 'user_role.role', 'university')->find($auth_user->id);

			/* Code Check User is super admin or system admin  */
			$user_is_super_or_system_admin=DB::table('user_roles')->join(
				'roles', 'user_roles.role_id', '=', 'roles.id'
			)->where([
				'user_roles.user_id'=>$user->id
			])->whereIn(
				'roles.role_code', ['super_admin', 'system_admin']
			)->exists();
			/* End of code to Check User is super admin or system admin  */

			if($user_is_super_or_system_admin){

				$permissions = DB::table('permits')->where([
					'active'=>1,
					// ['permits.permit_code', '!=', 'only_territory']
				])->pluck('permit_code');

			}else{

                $permit_ids = model('UserPermission')::where([
                    'user_id' => $user->id,
                    'is_default' => 1,
                ])->pluck('permission_id');

                $permissions = model('Permit')::whereIn('id', $permit_ids)->pluck('permit_code');

			}

			return res_msg('Authenticated user information', 200, [
				'auth_user' => $user,
				'permission_disable' => config('permission.disable_role_permission'),
				'countries' => model('Country')::select('id', 'name', 'iso_3166_2')->get(),
				'permissions' => $permissions,
			]);

		}if($name == "get_common_dropdown_list"){

            $dropdowns = new \stdClass;

			$dropdowns->countryList = model('Country')::select('*', 'id as value', 'name as label')->get();
			$dropdowns->userTypes = get_statuses('user_types');
			$dropdowns->apartmentOwnerTypes = get_statuses('apartment_owner_types');
			$dropdowns->apartmentUnitTypes = get_statuses('apartment_unit_types');
			$dropdowns->stackeholderTypes = get_statuses('stackeholder_types');
			$dropdowns->floorList = get_statuses('floor_list');
			$dropdowns->maritalStatusList = get_statuses('marital_statuses');
			$dropdowns->religiousStatusList = get_statuses('religious_statuses');
			$dropdowns->agreementStatusList = get_statuses('tenant_agreement_statuses');
			$dropdowns->paymentStatusList = get_statuses('payment_statuses');

			return res_msg('Common dropdown list', 200, [
                'dropdowns' => $dropdowns
			]);

		} else if($name=="apartment_form_init_data"){

            $owner_types=get_statuses('apartment_owner_types');
            $apartment_unit_types=get_statuses('apartment_unit_types');

            $numbers = [];

            for($i=0; $i < 210; $i++){
                $number = addOrdinalNumberSuffix($i);
                array_push($numbers, $number);
            }

            return res_msg('Apartment form init data', 200, [
                'owner_types'=>$owner_types,
				'apartment_unit_types'=>$apartment_unit_types,
				'number' => $numbers,
            ]);

        }elseif($name=="get_countries"){

			return res_msg('All country list', 200, [
				'countries'=>\DB::table('countries')->select(
					'id', 'name', 'name AS label'
				)->orderBy('name')->get()
			]);

		}elseif($name=="dashboard_apartments"){

			$apartments=model('Apartment')::where([
				'app_id'=>$auth_app->id
			])->latest()->take(6)->get();

			foreach($apartments as $row){
				$row->parsed_created_at=$carbon->parse($row->created_at)->diffForHumans();
			}

			return res_msg('Apartments data to show on dashboard', 200, [
				'dashboard_apartments'=>$apartments
			]);

		}elseif($name=="get_apartment_edit_data"){

			$hashids=hashids($req->hashids, FALSE);
			$apartment=model('Apartment')::with('address', 'owner')->find($hashids[0]);

			if(empty($apartment)){
				return res_msg('Invalid apartment information', 403);
			}

            if ($apartment->owner_id) {
                model('Stakeholder')::find($apartment->owner_id);
            }

			$form_data=[
				'id'=>$apartment->id,
				'name'=>$apartment->name,
				'owner_type'=>$apartment->owner_type_id,
				'owner_id'=>$apartment->owner_id,
				'owner_name'=>$apartment->owner ? $apartment->owner->name : '',
				'floor_number'=>$apartment->floor_number,
				'address_id'=>$apartment->address_id,
				'address'=>[
					'address'=>'',
					'house_or_holding'=>'',
					'road'=>'',
					'area'=>'',
					'country'=>NULL,
					'district'=>'',
					'city'=>'',
					'postal_code'=>''
				],
			];

			if($apartment->address) $addr=$apartment->address;

			if(isset($addr)){
				$form_data['address']=[
					'id'=>$addr->id,
					'address'=>$addr->address,
					'house_or_holding'=>$addr->house_or_holding,
					'road'=>$addr->road,
					'area'=>$addr->area,
					'country'=>$addr->country_id,
					'district'=>$addr->district,
					'city'=>$addr->city,
					'postal_code'=>$addr->postal_code
				];
			}

			// foreach($apartment->blocks as $block){

			// 	$row_block=[
			// 		'block_type'=>$block->block_type_id,
			// 		'block_name'=>$block->block_name,
			// 		'is_rental'=>$block->is_rental?TRUE:FALSE
			// 	];

			// 	array_push($form_data['blocks'], $row_block);

			// }

			return res_msg('Apartment related edit data', 200, $form_data);

		} else if ($name=="get_unit_list_by_apertment_id") {

			$apartment = model('Apartment')::with('address')->find($req->apartment_id);

			$query = model('ApartmentUnit')::with(
                'apartment',
                'unit_type',
                'current_tenant',
            )->where([
				'apartment_id' => $apartment->id
            ]);

            if ($req->unit_name) {
                $query->where('unit_name', 'like', "%$req->unit_name%");
            }

            $list = $query->latest()
            ->paginate($default_per_page);

            foreach($list as $item) {
                $ower_ids = model('ApartmentOwner')::where('unit_id', $item->id)->pluck('owner_id');
                $item->owners = model('Stakeholder')::with('phone_country', 'emg_phone_country', 'address.country')->whereIn('id', $ower_ids)->get();

                $owner_ids = [];
                foreach($item->owners as $ower_row) {
                    $ower_row->initials = avatar_text($ower_row->name);
                    $ower_row->color = 'h-purple';
                    // $ower_row->phone = $ower_row->phone;
                    array_push($owner_ids, $ower_row->id);
                }

                $item->owner_ids = $owner_ids;

                // $newOwersArray = [];

                // foreach($item->owners as $ower_row) {
                //     $owner = [];
                //     $owner['id'] = $ower_row->owner_id;
                //     $owner['initials'] = $ower_row->owner->name;
                //     $owner['color'] = 'info';

                //     array_push($newOwersArray, $owner);
                // }

                // $item->owners_list = $newOwersArray;
                // $item->owners = $item->owners_list;
            }

			return res_msg('Fetch data list', 200, [
				'list' => $list,
				'apartment' => $apartment,
			]);

		} else if ($name=="get_stakeholder_list") {

            $house_owner_status = get_status('stackholder_type_house_owner');
            $tenant_status = get_status('stackholder_type_renter');

			$query = model('Stakeholder')::where('app_id', $auth_app->id);

			$ownerList = (clone $query)->where('type_id', $house_owner_status->id)
            ->select('id', 'name', 'id as value', 'name as label')->get();

			$tenantList = (clone $query)->where('type_id', $tenant_status->id)
            ->select('id', 'name', 'id as value', 'name as label')->get();

            // $apartment = model('Apartment')::where('app_id', $auth_app->id)->first();
            $apartment = model('Apartment')::find($req->apartment_id);

            $floor_number = (int) $apartment->floor_number;

            $floorList = [];

            for($i=0; $i < $floor_number; $i++){

                $data = [];
                $data['id'] = $i;
                $data['value'] = $i;
                $data['label'] = addOrdinalNumberSuffix($i);
                $data['name'] = $data['label'];
                array_push($floorList, $data);
            }

			return res_msg('Fetch data list', 200, [
				'ownerList' => $ownerList,
				'tenantList' => $tenantList,
				'floorList' => $floorList,
			]);

		} else if ($name=="get_apartment_renter_list") {

            $renter_status = get_status('stackholder_type_renter');

			$list = model('Stakeholder')::where('type_id', $renter_status->id)
            ->select('id', 'name', 'id as value', 'name as label')->get();

			return res_msg('Fetch data list', 200, [
				'list' => $list,
			]);

		} else if ($name=="get_apartment_unit_by_id") {

			$data = model('ApartmentUnit')::find($req->id);

			return res_msg('Fetch data list', 200, [
				'data' => $data,
			]);

		} else if ($name=="get_unit_owners_list_by_unit_id") {

            $v=validate_ajax_v2([
				// 'unit_id'=>'required|exists:apartment_units,id',
				'unit_id'=>'required',
			],[
				'unit_id.required'=>'The unit id is required',
			]);

			if($v->error) return $v->msg;

            $house_owner_status = get_status('stackholder_type_house_owner');

			$apartmentUnit = model('ApartmentUnit')::find($req->unit_id);

			$apartment = model('Apartment')::with('address')->find($apartmentUnit->apartment_id);

			$owner_ids = model('ApartmentOwner')::where([
				'app_id' => $auth_app->id,
				'apartment_id' => $apartmentUnit->apartment_id,
				'unit_id' => $apartmentUnit->id,
            ])->pluck('owner_id');

			$query = model('Stakeholder')::with('phone_country', 'emg_phone_country', 'address_info.country')->where([
				'app_id' => $auth_app->id,
				'type_id' => $house_owner_status->id,
            ]);

            $query->whereIn('id', $owner_ids);

            if ($req->search_field) {
                $query->where(function ($q) use ($req) {
                    $q->where('name', 'like', "%$req->search_field%")
                    ->orwhere('phone', 'like', "%$req->search_field%")
                    ->orwhere('email', $req->search_field)
                    ->orwhere('nid', $req->search_field)
                    ->orwhere('emg_phone', $req->search_field)
                    ->orwhere('emg_phone', $req->search_field)
                    ->orwhere('emg_email', $req->search_field);
                });
            }

            $list = $query->latest()
            ->paginate($default_per_page);


            foreach($list as $ower_row) {
                $ower_row->initials = avatar_text($ower_row->name);
            }

			return res_msg('Fetch data list', 200, [
				'list' => $list,
				'apartment' => $apartment,
				'apartmentUnit' => $apartmentUnit,
			]);

		} else if ($name=="get_tenant_list_by_unit_id") {

            $v=validate_ajax_v2([
				'unit_id'=>'required',
			],[
				'unit_id.required'=>'The unit id is required',
			]);

			if($v->error) return $v->msg;

            $house_owner_status = get_status('stackholder_type_house_owner');

			$apartmentUnit = model('ApartmentUnit')::find($req->unit_id);

			$apartment = model('Apartment')::with('address')->find($apartmentUnit->apartment_id);

            $stackholder_type_renter = get_status('stackholder_type_renter');

			$query = model('Stakeholder')::with('address_info.country', 'phone_country', 'emg_phone_country')->where([
				'app_id' => $auth_app->id,
				'apartment_id' => $apartmentUnit->apartment_id,
				'unit_id' => $apartmentUnit->id,
				'type_id' => $stackholder_type_renter->id,
            ]);

            if ($req->search_field) {
                $query->where(function ($q) use ($req) {
                    $q->where('name', 'like', "%$req->search_field%")
                    ->orwhere('phone', 'like', "%$req->search_field%")
                    ->orwhere('email', $req->search_field)
                    ->orwhere('nid', $req->search_field)
                    ->orwhere('emg_name', $req->search_field)
                    ->orwhere('emg_phone', $req->search_field);
                });
            }

            $list = $query->latest()
            ->paginate($default_per_page);

            foreach($list as $item) {
                $item->initials = avatar_text($item->name);

                $calling_code = $item->phone_country ? $item->phone_country->calling_code : '';
                $item->mobile = "+$calling_code$item->phone";

                $emg_calling_code = $item->emg_phone_country ? $item->emg_phone_country->calling_code : '';
                $item->emg_mobile = "+$emg_calling_code$item->emg_phone";

                if ($item->emg_name || $item->emg_email || $item->emg_phone) {
                    $item->has_emergency_contact = TRUE;
                } else {
                    $item->has_emergency_contact = FALSE;
                }

                $item->dmp_tenant_count = model('DmpTenant')::where([
                    'app_id' => $item->app_id,
                    'apartment_id' => $item->apartment_id,
                    'unit_id' => $item->unit_id,
                    'tenant_id' => $item->id,
                ])->count();

                if ($item->address_info) {
                    $item->has_address = TRUE;
                    $item->care_of = $item->address_info->care_of;
                    $item->address = $item->address_info->address;
                    $item->district = $item->address_info->district;
                    $item->postal_code = $item->address_info->postal_code;
                    $item->city = $item->address_info->city;
                    $item->country_id = $item->address_info->country_id;
                    $item->county_name = $item->address_info->country ? $item->address_info->country->name : '';
                } else {
                    $item->has_address = FALSE;
                    $item->care_of = '';
                    $item->address = '';
                    $item->district = '';
                    $item->postal_code = '';
                    $item->city = '';
                    $item->country_id = '';
                    $item->county_name = '';
                }
            }

			return res_msg('Fetch data list', 200, [
				'list' => $list,
				'apartment' => $apartment,
				'apartmentUnit' => $apartmentUnit,
			]);

		} else if ($name=="get_dmp_tenant_list_by_tenant_id") {

            $v=validate_ajax_v2([
				'tenant_id'=>'required',
			],[
				'tenant_id.required'=>'The tenant id is required',
			]);

			if($v->error) return $v->msg;

            $house_owner_status = get_status('stackholder_type_house_owner');

			$stakeholder = model('Stakeholder')::find($req->tenant_id);
			$apartmentUnit = model('ApartmentUnit')::find($stakeholder->unit_id);

			$apartment = model('Apartment')::with('address')->find($apartmentUnit->apartment_id);

			$query = model('DmpTenant')::with('marital_status', 'religious_status', 'family_members')->where([
				'app_id' => $auth_app->id,
				'apartment_id' => $apartmentUnit->apartment_id,
				'unit_id' => $apartmentUnit->id,
				'tenant_id' => $stakeholder->id,
            ]);

            if ($req->search_field) {
                $query->where(function ($q) use ($req) {
                    $q->where('tenant_name', 'like', "%$req->search_field%")
                    ->orwhere('mobile', 'like', "%$req->search_field%")
                    ->orwhere('email', $req->search_field)
                    ->orwhere('nid', $req->search_field)
                    ->orwhere('emg_mobile', $req->search_field);
                });
                // $query->where(function ($q) use ($req) {
                //     $q->where('name', 'like', "%$req->search_field%")
                //     ->orwhere('phone', 'like', "%$req->search_field%")
                //     ->orwhere('email', $req->search_field)
                //     ->orwhere('nid', $req->search_field)
                //     ->orwhere('emg_phone', $req->search_field)
                //     ->orwhere('emg_phone', $req->search_field)
                //     ->orwhere('emg_email', $req->search_field);
                // });
            }

            $list = $query->latest()
            ->paginate($default_per_page);

            foreach($list as $ower_row) {
                $ower_row->initials = avatar_text($ower_row->tenant_name);
            }

			return res_msg('Fetch data list', 200, [
				'list' => $list,
				'apartment' => $apartment,
				'apartmentUnit' => $apartmentUnit,
				'tenantInfo' => $stakeholder,
			]);

		} else if ($name=="get_tenant_agreements_by_unit_id") {

            $v=validate_ajax_v2([
				'unit_id'=>'required',
			],[
				'unit_id.required'=>'The unit id is required',
			]);

			if($v->error) return $v->msg;

            $stackholder_type_renter = get_status('stackholder_type_renter');

            $apartmentUnit = model('ApartmentUnit')::with('current_tenant')->find($req->unit_id);
			$apartment = model('Apartment')::with('address')->find($apartmentUnit->apartment_id);

			$unitTenants = model('Stakeholder')::where([
                'app_id' => $apartmentUnit->app_id,
                'apartment_id' => $apartmentUnit->apartment_id,
                'unit_id' => $apartmentUnit->id,
                'type_id' => $stackholder_type_renter->id,
            ])->select('id', 'id as value', 'name', 'name as label')->get();

			$query = model('TenantAgreement')::with('tenant', 'agreement_status')
            ->where([
                'app_id' => $auth_app->id,
                'apartment_id' => $apartmentUnit->apartment_id,
                'unit_id' => $req->unit_id,
            ]);

            if ($req->search_field) {
                $query->where(function ($q) use ($req) {
                    $q->where('tenant_name', 'like', "%$req->search_field%")
                    ->orwhere('mobile', 'like', "%$req->search_field%")
                    ->orwhere('email', $req->search_field)
                    ->orwhere('nid', $req->search_field)
                    ->orwhere('emg_mobile', $req->search_field);
                });
            }

            $list = $query->latest()
            ->paginate($default_per_page);

            foreach($list as $ower_row) {
                $ower_row->tenant_name = $ower_row->tenant->name;
                $ower_row->avatar = $ower_row->tenant->avatar;
                $ower_row->initials = avatar_text($ower_row->tenant->name);
            }

			return res_msg('Fetch data list', 200, [
				'list' => $list,
				'apartment' => $apartment,
				'apartmentUnit' => $apartmentUnit,
				'unitTenants' => $unitTenants,
			]);

		} else if ($name=="get_tab_wise_invoices_data") {

			$query = model('Invoice')::with('apartment.address_info', 'tenant', 'unit', 'tenant.phone_country', 'payment_status')
            ->where([
                'app_id' => $auth_app->id,
            ]);

            if ($req->search_field) {

                $tenant_ids = model('Stakeholder')::where([
                    'app_id' => $auth_app->id,
                    ['name', 'like', "%$req->search_field%"]
                ])->pluck('id');

                $unit_ids = model('ApartmentUnit')::where([
                    'app_id' => $auth_app->id,
                    ['unit_name', 'like', "%$req->search_field%"],
                ])->orWhere([
                    ['floor_number', 'like', "%$req->search_field%"]
                ])->pluck('id');

                $query->where(function ($q) use ($tenant_ids, $unit_ids, $req) {
                    $q->whereIn('tenant_id', $tenant_ids)
                    ->orwhere('total', 'like', "%$req%")
                    ->orwhereIn('unit_id', $unit_ids);
                });
            }

            if ($req->tab == 'due') {

                $payment_status_due = get_status('payment_status_due');
                $query->where('payment_status_id', $payment_status_due->id);

            } else if ($req->tab == 'paid') {

                $payment_status_paid = get_status('payment_status_paid');
                $query->where('payment_status_id', $payment_status_paid->id);

            } else if ($req->tab == 'partial_paid') {

                $payment_status_partial_paid = get_status('payment_status_partial_paid');
                $query->where('payment_status_id', $payment_status_partial_paid->id);

            }

            $list = $query->latest()
            ->paginate($default_per_page);

            foreach($list as $row) {
                $row->full_address = getFullAddress($row->apartment->address_info);
                $row->tenant_name = $row->tenant->name;
                $row->avatar = $row->tenant->avatar;
                $row->initials = avatar_text($row->tenant->name);
            }

			return res_msg('Fetch data list', 200, [
				'list' => $list,
			]);

		} else if ($name=="get_apartment_dropdown_list") {

			$apartmentList = model('Apartment')::where('app_id', $auth_app->id)->select('id', 'id as value', 'name', 'name as label')->get();

			return res_msg('Fetch data list', 200, [
				'apartmentList' => $apartmentList,
			]);

		} else if ($name=="get_paid_invoice_list") {

            $payment_status_paid = get_status('payment_status_paid');

			$query = model('Invoice')::with('apartment', 'tenant', 'unit', 'tenant', 'payment_status')
            ->where([
                'app_id' => $auth_app->id,
                'payment_status_id' => $payment_status_paid->id,
            ]);

            if ($req->search_field) {
                $query->where(function ($q) use ($req) {
                    $q->where('tenant_name', 'like', "%$req->search_field%")
                    ->orwhere('mobile', 'like', "%$req->search_field%")
                    ->orwhere('email', $req->search_field)
                    ->orwhere('nid', $req->search_field)
                    ->orwhere('emg_mobile', $req->search_field);
                });
            }

            $list = $query->latest()
            ->paginate($default_per_page);

            foreach($list as $ower_row) {
                $ower_row->tenant_name = $ower_row->tenant->name;
                $ower_row->avatar = $ower_row->tenant->avatar;
                $ower_row->initials = avatar_text($ower_row->tenant->name);
            }

			return res_msg('Fetch data list', 200, [
				'list' => $list,
			]);

		} else if ($name=="get_unit_dropdown_list_by_apertment_id") {

			$list = model('ApartmentUnit')::with(
                'unit_type',
                'current_tenant',
            )->where([
				'app_id' => $auth_app->id,
				'apartment_id' => $req->apartment_id
            ])->orderBy('floor_number')->select(
                'id', 'id as value', 'unit_name as label', 'floor_number', 'current_tenant_id'
            )->get();

            $agreement_active = get_status('agreement_active');

            foreach($list as $item) {
                $item->agreement = model('TenantAgreement')::where([
                    'app_id' => $auth_app->id,
                    'apartment_id' => $req->apartment_id,
                    'unit_id' => $item->id,
                    'tenant_id' => $item->current_tenant_id,
                    'agreement_status_id' => $agreement_active->id,
                ])->first();
            }

			return res_msg('Fetch data list', 200, [
				'list' => $list,
			]);

		}

		return response(['msg' => 'Name argument not specified.'], 403);

	}

	public function post(Request $req, $name){

		$auth_user = $req->user();
		$auth_app=$auth_user->app;
		$carbon = new Carbon;

		if($name=="test"){

			return res_msg('Working...');

		} else if ($name=="add_edit_apartment"){

			$v=validate_ajax([
				'id'=>'nullable|exists:apartments',
				'name'=>'required|string|max:255',
				'owner_type'=>'required|exists:statuses,id',
				'floor_number'=>'required',
				'address_id'=>'nullable|exists:addresses,id',
				// 'blocks'=>'nullable|array',
				// 'blocks.*.unit_type'=>'required|exists:statuses,id',
				// 'blocks.*.unit_name'=>'nullable|string|max:255',
			],[
				'name.required'=>'The apartment name field is required.',
				// 'blocks.*.unit_type.required'=>'Please select all apartment block\'s type.'
			]);

			if($v->error) return $v->msg;

			if($req->id){

				$apartment=model('Apartment')::find($req->id);

				$apartment->fill([
					'name'=>$req->name,
					'owner_type_id'=>$req->owner_type
				]);

                $apartment->save();

                $apartmentOwnerTypeStatus =  model('Status')::find($req->owner_type);

                if ($apartmentOwnerTypeStatus->code == 'apartment_owner_type_join_ownership') {

                    $apartment->owner_id = NULL;
                    $apartment->save();

                } else {

                    if ($req->owner_name) {

                        if ($apartment->owner_id) {

                            $stackHolder = model('Stakeholder')::find($apartment->owner_id);
                            $stackHolder->update([
                                'name' => $req->owner_name,
                            ]);

                        } else {

                            $stackHolderOwnerStatus = get_status('stackholder_type_house_owner');

                            $stackHolder = model('Stakeholder')::create([
                                'app_id' => $auth_app->id,
                                'name' => $req->owner_name,
                                'type_id' => $stackHolderOwnerStatus->id,
                            ]);
                        }

                        $apartment->owner_id = $stackHolder->id;
                        $apartment->save();
                    }
                }

				$msg="Apartment related information updated successfully!.";

			}else{

				$apartment=model('Apartment')::create([
					'app_id'=>$auth_app->id,
					'name'=>$req->name,
					'owner_type_id'=>$req->owner_type,
					'floor_number'=>$req->floor_number,
					'creator_id'=>$auth_user->id
				]);

                if ($req->owner_name) {

                    $stackHolderOwnerStatus = get_status('stackholder_type_house_owner');

                    $stackHolder = model('Stakeholder')::create([
                        'app_id' => $auth_app->id,
                        'name' => $req->owner_name,
                        'type_id' => $stackHolderOwnerStatus->id,
                    ]);

                    $apartment->owner_id = $stackHolder->id;
                    $apartment->save();
                }

				$msg="New Apartment information created successfully!.";

			}

			if($req->address_id){

				$addr=model('Address')::find($req->address_id);
				$req_addr=$req->address;

				$addr->fill([
					'address'=>empty($req_addr['address'])?NULL:$req_addr['address'],
					'house_or_holding'=>empty($req_addr['house_or_holding'])?NULL:$req_addr['house_or_holding'],
					'road'=>empty($req_addr['road'])?NULL:$req_addr['road'],
					'area'=>empty($req_addr['area'])?NULL:$req_addr['area'],
					'district'=>empty($req_addr['district'])?NULL:$req_addr['district'],
					'city'=>empty($req_addr['city'])?NULL:$req_addr['city'],
					'postal_code'=>empty($req_addr['postal_code'])?NULL:$req_addr['postal_code'],
					'country_id'=>empty($req_addr['country'])?NULL:$req_addr['country']
				]);

				$addr->update();

			}else{

				$req_addr=$req->address;

				$addr=model('Address')::create([
					'address'=>empty($req_addr['address'])?NULL:$req_addr['address'],
					'house_or_holding'=>empty($req_addr['house_or_holding'])?NULL:$req_addr['house_or_holding'],
					'road'=>empty($req_addr['road'])?NULL:$req_addr['road'],
					'area'=>empty($req_addr['area'])?NULL:$req_addr['area'],
					'district'=>empty($req_addr['district'])?NULL:$req_addr['district'],
					'city'=>empty($req_addr['city'])?NULL:$req_addr['city'],
					'postal_code'=>empty($req_addr['postal_code'])?NULL:$req_addr['postal_code'],
					'country_id'=>empty($req_addr['country'])?NULL:$req_addr['country']
				]);

				$apartment->address_id=$addr->id;
				$apartment->update();

			}

			// $apartment->units()->delete();

			// foreach($req->blocks as $row){

			// 	model('ApartmentUnit')::create([
			// 		'app_id'=>$auth_app->id,
			// 		'apartment_id'=>$apartment->id,
			// 		'unit_type_id'=>$row['unit_type'],
			// 		'unit_name'=>isset($row['unit_name'])?$row['unit_name']:NULL,
			// 		'is_rental'=>(isset($row['is_rental']) && $row['is_rental']=='true')?1:0,
			// 		'creator_id'=>$auth_user->id
			// 	]);

			// }

			return res_msg($msg);

		} else if ($name=="store_stock_holder_data"){

			$v=validate_ajax_v2([
				'name'=>'required|string|max:255',
			],[
				'name.required'=>'The name field is required',
			]);

			if($v->error) return $v->msg;

            if ($req->stackholder_type == 'owner') {
                $stackHolderStatus = get_status('stackholder_type_house_owner');
            } else {
                $stackHolderStatus = get_status('stackholder_type_renter');
            }

            $stackHolder = model('Stakeholder')::create([
                'app_id' => $auth_app->id,
                'name' => $req->name,
                'type_id' => $stackHolderStatus->id,
                'phone_country_id' => $req->phone_country_id ? $req->phone_country_id : NULL,
                'phone' => $req->phone ? $req->phone : NULL,
                'email' => $req->email ? $req->email : NULL,
                'nid' => $req->nid ? $req->nid : NULL,
                'emg_name' => $req->emg_name ? $req->emg_name : NULL,
                'emg_phone_country_id' => $req->emg_phone_country_id ? $req->emg_phone_country_id : NULL,
                'emg_phone' => $req->emg_phone ? $req->emg_phone : NULL,
                'emg_email' => $req->emg_email ? $req->emg_email : NULL,
                'creator_id' => $auth_user->id
            ]);

            if ($req->nid_attachment instanceof \Illuminate\Http\UploadedFile) {

                $media = upload_aws_media($req->nid_attachment, [
                    'model' => get_class($stackHolder),
                    'model_id' => $stackHolder->id,
                ]);

                $stackHolder->nid_media_id = $media ? $media->id : NULL;
                $stackHolder->save();
            }

            if ($req->avatar_attachment instanceof \Illuminate\Http\UploadedFile) {

                $media = upload_aws_media($req->avatar_attachment, [
                    'model' => get_class($stackHolder),
                    'model_id' => $stackHolder->id,
                ]);

                $stackHolder->avatar_media_id = $media ? $media->id : NULL;
                $stackHolder->save();
            }

            if ($req->has_address == 'true') {

                $address = model('Address')::create([
                    'model' => get_class($stackHolder),
                    'model_id' => $stackHolder->id,
                    'care_of' => $req->care_of ? $req->care_of : NULL,
                    'address' => $req->address ? $req->address : NULL,
                    'district' => $req->district ? $req->district : NULL,
                    'city' => $req->city ? $req->city : NULL,
                    'postal_code' => $req->postal_code ? $req->postal_code : NULL,
                    'country_id' => $req->country_id ? $req->country_id : NULL,
                    'latitude' => $req->latitude ? $req->latitude : NULL,
                    'longitude' => $req->longitude ? $req->longitude : NULL,
                ]);

                $stackHolder->address_id = $address->id;
                $stackHolder->save();
            }

			return res_msg('Data has been saved successfully', 200, [
                'stack_holder_id' => $stackHolder->id
            ]);

		} else if ($name=="update_stock_holder_data"){

			$v=validate_ajax_v2([
				'name'=>'string|max:255',
				// 'type_id'=>'required|exists:statuses,id',
			],[
				'name.required'=>'The name field is required',
                // 'type_id.required'=>'Type id is missing',
			]);

			if($v->error) return $v->msg;

            if ($req->stackholder_type == 'owner') {
                $stackHolderStatus = get_status('stackholder_type_house_owner');
            } else {
                $stackHolderStatus = get_status('stackholder_type_renter');
            }

            $stackHolder = model('Stakeholder')::find($req->id);

            $stackHolder->update([
                'name' => $req->name,
                // 'type_id' => $stackHolderStatus->id,
                'phone_country_id' => $req->phone_country_id ? $req->phone_country_id : NULL,
                'phone' => $req->phone ? $req->phone : NULL,
                'email' => $req->email ? $req->email : NULL,
                'nid' => $req->nid ? $req->nid : NULL,
                'emg_name' => $req->emg_name ? $req->emg_name : NULL,
                'emg_phone_country_id' => $req->emg_phone_country_id ? $req->emg_phone_country_id : NULL,
                'emg_phone' => $req->emg_phone ? $req->emg_phone : NULL,
                'emg_email' => $req->emg_email ? $req->emg_email : NULL,
            ]);

            if ($req->has_address == 'true') {

                $address = model('Address')::find($req->address_id);
                $address->update([
                    'care_of' => $req->care_of ? $req->care_of : NULL,
                    'address' => $req->address ? $req->address : NULL,
                    'district' => $req->district ? $req->district : NULL,
                    'city' => $req->city ? $req->city : NULL,
                    'postal_code' => $req->postal_code ? $req->postal_code : NULL,
                    'country_id' => $req->country_id ? $req->country_id : NULL,
                    'latitude' => $req->latitude ? $req->latitude : NULL,
                    'longitude' => $req->longitude ? $req->longitude : NULL,
                ]);
            }

			return res_msg('Data has been updated successfully', 200, [
                'stack_holder_id' => $stackHolder->id
            ]);

		} else if ($name=="store_unit_tenant_data"){

			$v=validate_ajax_v2([
				'name'=>'required|string|max:255',
			],[
				'name.required'=>'The name field is required',
			]);

			if($v->error) return $v->msg;

            if ($req->stackholder_type == 'owner') {
                $stackHolderStatus = get_status('stackholder_type_house_owner');
            } else {
                $stackHolderStatus = get_status('stackholder_type_renter');
            }

            $stackHolder = model('Stakeholder')::create([
                'app_id' => $auth_app->id,
                'apartment_id' => $req->apartment_id,
                'unit_id' => $req->unit_id,
                'name' => $req->name,
                'type_id' => $stackHolderStatus->id,
                'phone_country_id' => $req->phone_country_id ? $req->phone_country_id : NULL,
                'phone' => $req->phone != 'null' ? $req->phone : NULL,
                'email' => $req->email != 'null' ? $req->email : NULL,
                'nid' => $req->nid != 'null' ? $req->nid : NULL,
                'emg_name' => $req->emg_name != 'null' ? $req->emg_name : NULL,
                'emg_phone_country_id' => $req->emg_phone_country_id ? $req->emg_phone_country_id : NULL,
                'emg_phone' => $req->emg_phone != 'null' ? $req->emg_phone : NULL,
                'emg_email' => $req->emg_email != 'null' ? $req->emg_email : NULL,
                'creator_id' => $auth_user->id
            ]);

            if ($req->nid_attachment instanceof \Illuminate\Http\UploadedFile) {

                $media = upload_aws_media($req->nid_attachment, [
                    'model' => get_class($stackHolder),
                    'model_id' => $stackHolder->id,
                ]);

                $stackHolder->nid_media_id = $media ? $media->id : NULL;
                $stackHolder->save();
            }

            if ($req->avatar_attachment instanceof \Illuminate\Http\UploadedFile) {

                $media = upload_aws_media($req->avatar_attachment, [
                    'model' => get_class($stackHolder),
                    'model_id' => $stackHolder->id,
                ]);

                $stackHolder->avatar_media_id = $media ? $media->id : NULL;
                $stackHolder->save();
            }

            if ($req->has_address == 'true') {

                $address = model('Address')::create([
                    'model' => get_class($stackHolder),
                    'model_id' => $stackHolder->id,
                    'care_of' => $req->care_of != 'null' ? $req->care_of : NULL,
                    'address' => $req->address != 'null' ? $req->address : NULL,
                    'district' => $req->district != 'null' ? $req->district : NULL,
                    'city' => $req->city != 'null' ? $req->city : NULL,
                    'postal_code' => $req->postal_code != 'null' ? $req->postal_code : NULL,
                    'country_id' => $req->country_id ? $req->country_id : NULL,
                    'latitude' => $req->latitude != 'null' ? $req->latitude : NULL,
                    'longitude' => $req->longitude != 'null' ? $req->longitude : NULL,
                ]);

                $stackHolder->address_id = $address->id;
                $stackHolder->save();
            }

			return res_msg('Data has been saved successfully', 200, [
                'stack_holder_id' => $stackHolder->id
            ]);

		} else if ($name=="update_unit_tenant_data"){

			$v=validate_ajax_v2([
				'name'=>'string|max:255',
				// 'type_id'=>'required|exists:statuses,id',
			],[
				'name.required'=>'The name field is required',
                // 'type_id.required'=>'Type id is missing',
			]);

			if($v->error) return $v->msg;

            if ($req->stackholder_type == 'owner') {
                $stackHolderStatus = get_status('stackholder_type_house_owner');
            } else {
                $stackHolderStatus = get_status('stackholder_type_renter');
            }

            $stackHolder = model('Stakeholder')::find($req->id);

            $stackHolder->update([
                'name' => $req->name,
                // 'type_id' => $stackHolderStatus->id,
                'phone_country_id' => $req->phone_country_id ? $req->phone_country_id : NULL,
                'phone' => $req->phone != 'null' ? $req->phone : NULL,
                'email' => $req->email != 'null' ? $req->email : NULL,
                'nid' => $req->nid != 'null' ? $req->nid : NULL,
                'emg_name' => $req->emg_name != 'null' ? $req->emg_name : NULL,
                'emg_phone_country_id' => $req->emg_phone_country_id ? $req->emg_phone_country_id : NULL,
                'emg_phone' => $req->emg_phone != 'null' ? $req->emg_phone : NULL,
                'emg_email' => $req->emg_email != 'null' ? $req->emg_email : NULL,
            ]);

            $address = model('Address')::find($req->address_id);

            info($address);

            if ($address) {
                $address->update([
                    'care_of' => $req->care_of != 'null' ? $req->care_of : NULL,
                    'address' => $req->address != 'null' ? $req->address : NULL,
                    'district' => $req->district != 'null' ? $req->district : NULL,
                    'city' => $req->city != 'null' ? $req->city : NULL,
                    'postal_code' => $req->postal_code != 'null' ? $req->postal_code : NULL,
                    'country_id' => $req->country_id != 'null' ? $req->country_id : NULL,
                    'latitude' => $req->latitude != 'null' ? $req->latitude : NULL,
                    'longitude' => $req->longitude != 'null' ? $req->longitude : NULL,
                ]);
            } else {

                if ($req->has_address == 'true') {

                    $address = model('Address')::create([
                        'model' => get_class($stackHolder),
                        'model_id' => $stackHolder->id,
                        'care_of' => $req->care_of != 'null' ? $req->care_of : NULL,
                        'address' => $req->address != 'null' ? $req->address : NULL,
                        'district' => $req->district != 'null' ? $req->district : NULL,
                        'city' => $req->city != 'null' ? $req->city : NULL,
                        'postal_code' => $req->postal_code != 'null' ? $req->postal_code : NULL,
                        'country_id' => $req->country_id ? $req->country_id : NULL,
                        'latitude' => $req->latitude != 'null' ? $req->latitude : NULL,
                        'longitude' => $req->longitude != 'null' ? $req->longitude : NULL,
                    ]);

                    $stackHolder->address_id = $address->id;
                    $stackHolder->save();
                }
            }

			return res_msg('Data has been updated successfully', 200, [
                'stack_holder_id' => $stackHolder->id
            ]);

		} else if ($name=="store_apartment_unit_data"){

			$v=validate_ajax_v2([
				'apartment_id'=>'required',
				'owner_ids'=>'required|array',
				'unit_type_id'=>'required|exists:statuses,id',
				'floor_number'=>'required',
				'unit_name'=>'required|string|min:2,max:255',
				// 'current_tenant_id'=>'required|exists:stakeholders,id',
			],[
                'apartment_id.required'=>'apartment_id is missing',
                'owner_id.required'=>'Please select at least one apartment owner',
                'unit_type_id.required'=>'Please select apartment unit type',
				'unit_name.required'=>'The unit name field is required',
                'floor_number.required'=>'Please select a floor',
                // 'current_tenant_id.required'=>'Please select tenant',
			]);

			if($v->error) return $v->msg;

            $apartmentUnit = model('ApartmentUnit')::create([
                'app_id' => $auth_app->id,
                'apartment_id' => $req->apartment_id,
                'floor_number' => $req->floor_number,
                'unit_type_id' => $req->unit_type_id,
                'unit_name' => $req->unit_name ? $req->unit_name : NULL,
                'square_feet' => $req->square_feet ? $req->square_feet : 0,
                'is_rental' => $req->is_rental == 'true' ? 1 : 0,
                'rental_purpose' => $req->rental_purpose,
                'current_tenant_id' => $req->current_tenant_id ? $req->current_tenant_id : NULL,
                'creator_id' => $auth_user->id
            ]);

			if (!$apartmentUnit->is_rental) {
				$apartmentUnit->current_tenant_id = NULL;
				$apartmentUnit->save();
			}

            foreach($req->owner_ids as $owner_id) {

                model('ApartmentOwner')::create([
                    'app_id' => $auth_app->id,
                    'apartment_id' => $req->apartment_id,
                    'unit_id' => $apartmentUnit->id,
                    'owner_id' => $owner_id,
                ]);
            }

			return res_msg('Apartment Unit data has been saved successfully');

		} else if ($name=="update_apartment_unit_data"){

			$v=validate_ajax_v2([
				'owner_ids'=>'required|array',
				'unit_type_id'=>'required|exists:statuses,id',
				'floor_number'=>'required',
				'unit_name'=>'required|string|min:2,max:255',
				// 'current_tenant_id'=>'required|exists:stakeholders,id',
			],[
                'owner_ids.required'=>'Please select at least one apartment owner',
                'unit_type_id.required'=>'Please select apartment unit type',
				'unit_name.required'=>'The unit name field is required',
                'floor_number.required'=>'Please select a floor',
                // 'current_tenant_id.required'=>'Please select tenant',
			]);

			if($v->error) return $v->msg;

            $apartmentUnit = model('ApartmentUnit')::find($req->id);
            if ($apartmentUnit) {

                $apartmentUnit->update([
                    'floor_number' => $req->floor_number,
                    'unit_type_id' => $req->unit_type_id,
                    'unit_name' => $req->unit_name ? $req->unit_name : NULL,
                    'square_feet' => $req->square_feet ? $req->square_feet : 0,
                    'is_rental' => $req->is_rental == 'true' ? 1 : 0,
                    'rental_purpose' => $req->rental_purpose,
                    'current_tenant_id' => $req->current_tenant_id ? $req->current_tenant_id : NULL,
                    'editor_id' => $auth_user->id
                ]);

				if (!$apartmentUnit->is_rental) {
					$apartmentUnit->current_tenant_id = NULL;
					$apartmentUnit->save();
				}

                model('ApartmentOwner')::where('unit_id', $apartmentUnit->id)->delete();

                foreach($req->owner_ids as $owner_id) {

                    model('ApartmentOwner')::create([
                        'app_id' => $auth_app->id,
                        'apartment_id' => $req->apartment_id,
                        'unit_id' => $apartmentUnit->id,
                        'owner_id' => $owner_id,
                    ]);
                }
            }

			return res_msg('Data has been updated successfully');

		} else if ($name=="delete_apartment_unit_data"){

			$v=validate_ajax_v2([
				'id'=>'required|exists:apartment_units,id',
			]);

			if($v->error) return $v->msg;

            $apartmentUnit = model('ApartmentUnit')::find($req->id);

            if ($apartmentUnit) {

                model('ApartmentOwner')::where('unit_id', $apartmentUnit->id)->delete();

                $apartmentUnit->delete();
            }

			return res_msg('Data has been deleted successfully');

		} else if ($name=="delete_apartment_unit_owner_data"){

			$v=validate_ajax_v2([
				'unit_id'=>'required',
				'id'=>'required',
			]);

			if($v->error) return $v->msg;

            $apartmentOwner = model('ApartmentOwner')::where([
                'unit_id' => $req->unit_id,
                'owner_id' => $req->id,
            ])->first();

            if ($apartmentOwner) {
                if ($apartmentOwner->nid_media_id) {
                    delete_aws_media($apartmentOwner->nid_media_id);
                }

                if ($apartmentOwner->avatar_media_id) {
                    delete_aws_media($apartmentOwner->avatar_media_id);
                }

                if ($apartmentOwner->address_id) {
                    model('Address')::where('id', $apartmentOwner->address_id)->delete();
                }

                $apartmentOwner->delete();
            }

			return res_msg('Data has been deleted successfully');

		} else if ($name=="store_unit_owner_data"){

			$v=validate_ajax_v2([
				'name'=>'required|string|min:2|max:255',
			],[
				'name.required'=>'The name field is required',
			]);

			if($v->error) return $v->msg;

            $stackHolderOwnerStatus = get_status('stackholder_type_house_owner');

            $stackHolder = model('Stakeholder')::create([
                'app_id' => $auth_app->id,
                'name' => $req->name,
                'type_id' => $stackHolderOwnerStatus->id,
                'phone_country_id' => $req->phone_country_id ? $req->phone_country_id : NULL,
                'phone' => $req->phone ? $req->phone : NULL,
                'email' => $req->email ? $req->email : NULL,
                'nid' => $req->nid ? $req->nid : NULL,
                'emg_name' => $req->emg_name ? $req->emg_name : NULL,
                'emg_phone_country_id' => $req->emg_phone_country_id ? $req->emg_phone_country_id : NULL,
                'emg_phone' => $req->emg_phone ? $req->emg_phone : NULL,
                'emg_email' => $req->emg_email ? $req->emg_email : NULL,
                'creator_id' => $auth_user->id
            ]);

            if ($req->nid_attachment instanceof \Illuminate\Http\UploadedFile) {

                $media = upload_aws_media($req->nid_attachment, [
                    'model' => get_class($stackHolder),
                    'model_id' => $stackHolder->id,
                ]);

                $stackHolder->nid_media_id = $media ? $media->id : NULL;
                $stackHolder->save();
            }

            if ($req->avatar_attachment instanceof \Illuminate\Http\UploadedFile) {

                $media = upload_aws_media($req->avatar_attachment, [
                    'model' => get_class($stackHolder),
                    'model_id' => $stackHolder->id,
                ]);

                $stackHolder->avatar_media_id = $media ? $media->id : NULL;
                $stackHolder->save();
            }

            if ($req->has_address == 'true') {

                $address = model('Address')::create([
                    'model' => get_class($stackHolder),
                    'model_id' => $stackHolder->id,
                    'care_of' => $req->care_of ? $req->care_of : NULL,
                    'address' => $req->address ? $req->address : NULL,
                    'district' => $req->district ? $req->district : NULL,
                    'city' => $req->city ? $req->city : NULL,
                    'postal_code' => $req->postal_code ? $req->postal_code : NULL,
                    'country_id' => $req->country_id ? $req->country_id : NULL,
                    'latitude' => $req->latitude ? $req->latitude : NULL,
                    'longitude' => $req->longitude ? $req->longitude : NULL,
                ]);

                $stackHolder->address_id = $address->id;
                $stackHolder->save();
            }


            $apartmentUnit = model('ApartmentUnit')::find($req->unit_id);

            model('ApartmentOwner')::create([
                'app_id' => $auth_app->id,
                'apartment_id' => $apartmentUnit->apartment_id,
                'unit_id' => $apartmentUnit->id,
                'owner_id' => $stackHolder->id,
            ]);

			return res_msg('Data has been saved successfully', 200, [
                'stackHolder' => $stackHolder
            ]);

		} else if ($name=="update_unit_owner_data"){

			$v=validate_ajax_v2([
				'name'=>'required|string|max:255',
			],[
				'name.required'=>'The name field is required',
			]);

			if($v->error) return $v->msg;

            $stackHolder = model('Stakeholder')::find($req->id);

            $stackHolder->update([
                'name' => $req->name,
                'phone_country_id' => $req->phone_country_id != 'null' ? $req->phone_country_id : NULL,
                'phone' => $req->phone != 'null' ? $req->phone : NULL,
                'email' => $req->email != 'null' ? $req->email : NULL,
                'nid' => $req->nid != 'null' ? $req->nid : NULL,
                'emg_name' => $req->emg_name != 'null' ? $req->emg_name : NULL,
                'emg_phone_country_id' => $req->emg_phone_country_id != 'null' ? $req->emg_phone_country_id : NULL,
                'emg_phone' => $req->emg_phone != 'null' ? $req->emg_phone : NULL,
                'emg_email' => $req->emg_email != 'null' ? $req->emg_email : NULL,
            ]);

            if ($req->nid_attachment instanceof \Illuminate\Http\UploadedFile) {

                if ($stackHolder->nid_media_id) {
                    delete_aws_media($stackHolder->nid_media_id);
                }

                $media = upload_aws_media($req->nid_attachment, [
                    'model' => get_class($stackHolder),
                    'model_id' => $stackHolder->id,
                ]);

                $stackHolder->nid_media_id = $media ? $media->id : NULL;
                $stackHolder->save();
            }

            if ($req->avatar_attachment instanceof \Illuminate\Http\UploadedFile) {

                if ($stackHolder->avatar_media_id) {
                    delete_aws_media($stackHolder->avatar_media_id);
                }

                $media = upload_aws_media($req->avatar_attachment, [
                    'model' => get_class($stackHolder),
                    'model_id' => $stackHolder->id,
                ]);

                $stackHolder->avatar_media_id = $media ? $media->id : NULL;
                $stackHolder->save();
            }

            if ($req->has_address == 'true') {

                if ($stackHolder->address_id) {

                    $address = model('Address')::find($stackHolder->address_id);

                    $address->update([
                        'care_of' => $req->care_of ? $req->care_of : NULL,
                        'address' => $req->address ? $req->address : NULL,
                        'district' => $req->district ? $req->district : NULL,
                        'city' => $req->city ? $req->city : NULL,
                        'postal_code' => $req->postal_code ? $req->postal_code : NULL,
                        'country_id' => $req->country_id ? $req->country_id : NULL,
                        'latitude' => $req->latitude ? $req->latitude : NULL,
                        'longitude' => $req->longitude ? $req->longitude : NULL,
                    ]);

                } else {

                    $address = model('Address')::create([
                        'model' => get_class($stackHolder),
                        'model_id' => $stackHolder->id,
                        'care_of' => $req->care_of ? $req->care_of : NULL,
                        'address' => $req->address ? $req->address : NULL,
                        'district' => $req->district ? $req->district : NULL,
                        'city' => $req->city ? $req->city : NULL,
                        'postal_code' => $req->postal_code ? $req->postal_code : NULL,
                        'country_id' => $req->country_id ? $req->country_id : NULL,
                        'latitude' => $req->latitude ? $req->latitude : NULL,
                        'longitude' => $req->longitude ? $req->longitude : NULL,
                    ]);

                    $stackHolder->address_id = $address->id;
                    $stackHolder->save();
                }
            }

			return res_msg('Data has been updated successfully', 200, [
                'stackHolder' => $stackHolder
            ]);

		} else if ($name=="store_dmp_tenant_data"){

			$v=validate_ajax_v2([
				// 'unit_id'=>'required',
				'tenant_name'=>'required|string|min:2|max:255',
			],[
				// 'unit_id.required'=>'The unit id is required',
				'tenant_name.required'=>'The tenant name field is required',
			]);

			if($v->error) return $v->msg;

            $tenant = model('Stakeholder')::find($req->tenant_id);

            $apartmentUnit = model('ApartmentUnit')::find($tenant->unit_id);

            if (!$apartmentUnit) {
                return response(['msg' => 'Apartment Unit not found'], 403);
            }

            if ($req->dob && $req->dob != 'null') {
                $date = explode(" GMT", $req->dob);
                $dob = new Carbon($date[0]);
            } else {
                $dob = NULL;
            }

            if ($req->present_house_rent_date && $req->present_house_rent_date != 'null') {
                $date = explode(" GMT", $req->present_house_rent_date);
                $present_house_rent_date = new Carbon($date[0]);
            } else {
                $present_house_rent_date = NULL;
            }

            $dmpTenant = model('DmpTenant')::create([
                'app_id' => $auth_app->id,
                'apartment_id' => $apartmentUnit->apartment_id,
                'unit_id' => $apartmentUnit->id,
                'dmp_division' => $req->dmp_division,
                'dmp_station' => $req->dmp_station,
                'flat_or_floor' => $req->flat_or_floor != 'null' ? $req->flat_or_floor : NULL,
                'house_or_holding' => $req->house_or_holding != 'null' ? $req->house_or_holding : NULL,
                'road' => $req->road != 'null' ? $req->road : NULL,
                'area' => $req->area != 'null' ? $req->area : NULL,
                'post_code' => $req->post_code != 'null' ? $req->post_code : NULL,
                'tenant_name' => $req->tenant_name != 'null' ? $req->tenant_name : NULL,
                'father_name' => $req->father_name != 'null' ? $req->father_name : NULL,
                'dob' => $dob,
                'marital_status_id' => $req->marital_status_id && $req->marital_status_id != 'null' ? $req->marital_status_id : NULL,
                'permanent_address' => $req->permanent_address != 'null' ? $req->permanent_address : NULL,
                'temporary_address' => $req->temporary_address != 'null' ? $req->temporary_address : NULL,
                'profession_and_work_address' => $req->profession_and_work_address != 'null' ? $req->profession_and_work_address : NULL,
                'religious_status_id' => $req->religious_status_id && $req->religious_status_id != 'null' ? $req->religious_status_id : NULL,
                'educational_qualification' => $req->educational_qualification != 'null' ? $req->educational_qualification : NULL,
                'mobile' => $req->mobile != 'null' ? $req->mobile : NULL,
                'email' => $req->email != 'null' ? $req->email : NULL,
                'nid' => $req->nid != 'null' ? $req->nid : NULL,
                'passport' => $req->passport != 'null' ? $req->passport : NULL,
                'emg_name' => $req->emg_name != 'null' ? $req->emg_name : NULL,
                'emg_relation' => $req->emg_relation != 'null' ? $req->emg_relation : NULL,
                'emg_address' => $req->emg_address != 'null' ? $req->emg_address : NULL,
                'emg_mobile' => $req->emg_mobile != 'null' ? $req->emg_mobile : NULL,
                'servant_name' => $req->servant_name != 'null' ? $req->servant_name : NULL,
                'servant_nid' => $req->servant_nid != 'null' ? $req->servant_nid : NULL,
                'servant_mobile' => $req->servant_mobile != 'null' ? $req->servant_mobile : NULL,
                'servant_permanent_address' => $req->servant_permanent_address != 'null' ? $req->servant_permanent_address : NULL,
                'driver_name' => $req->driver_name != 'null' ? $req->driver_name : NULL,
                'driver_nid' => $req->driver_nid != 'null' ? $req->driver_nid : NULL,
                'driver_mobile' => $req->driver_mobile != 'null' ? $req->driver_mobile : NULL,
                'driver_permanent_address' => $req->driver_permanent_address != 'null' ? $req->driver_permanent_address : NULL,
                'prev_owner_name' => $req->prev_owner_name != 'null' ? $req->prev_owner_name : NULL,
                'prev_owner_mobile' => $req->prev_owner_mobile != 'null' ? $req->prev_owner_mobile : NULL,
                'prev_owner_address' => $req->prev_owner_address != 'null' ? $req->prev_owner_address : NULL,
                'prev_house_leave_reason' => $req->prev_house_leave_reason != 'null' ? $req->prev_house_leave_reason : NULL,
                'present_owner_name' => $req->present_owner_name != 'null' ? $req->present_owner_name : NULL,
                'present_owner_mobile' => $req->present_owner_mobile != 'null' ? $req->present_owner_mobile : NULL,
                'present_house_rent_date' => $present_house_rent_date,
                'creator_id' => $auth_user->id
            ]);

            foreach ($req->family_members as $item) {

                model('FamilyMember')::create([
                    'app_id' => $auth_app->id,
                    'apartment_id' => $apartmentUnit->apartment_id,
                    'unit_id' => $apartmentUnit->id,
                    'dmp_tenant_reg_form_id' => $dmpTenant->id,
                    'name' => $item['name'],
                    'age' => $item['age'],
                    'profession' => $item['profession'],
                    'mobile' => $item['mobile'],
                ]);
            }

            // if ($req->nid_attachment instanceof \Illuminate\Http\UploadedFile) {

            //     $media = upload_aws_media($req->nid_attachment, [
            //         'model' => get_class($dmpTenant),
            //         'model_id' => $dmpTenant->id,
            //     ]);

            //     $dmpTenant->nid_media_id = $media ? $media->id : NULL;
            //     $dmpTenant->save();
            // }

            if ($req->avatar_attachment instanceof \Illuminate\Http\UploadedFile) {

                $media = upload_aws_media($req->avatar_attachment, [
                    'model' => get_class($dmpTenant),
                    'model_id' => $dmpTenant->id,
                ]);

                $dmpTenant->avatar_media_id = $media ? $media->id : NULL;
                $dmpTenant->save();
            }

			return res_msg('Data has been saved successfully', 200);

		} else if ($name=="update_dmp_tenant_data"){

			$v=validate_ajax_v2([
				'id'=>'required',
				'unit_id'=>'required',
				'tenant_name'=>'required|string|min:2|max:255',
			],[
				'unit_id.required'=>'The unit id is required',
				'tenant_name.required'=>'The tenant name field is required',
			]);

			if($v->error) return $v->msg;

            $dmpTenant = model('DmpTenant')::find($req->id);

            if (!$dmpTenant) {
                return response(['msg' => 'Data not found by this id'], 403);
            }

            if ($req->dob && $req->dob != 'null') {
                $date = explode(" GMT", $req->dob);
                $dob = new Carbon($date[0]);
            } else {
                $dob = NULL;
            }

            if ($req->present_house_rent_date && $req->present_house_rent_date != 'null') {
                $date = explode(" GMT", $req->present_house_rent_date);
                $present_house_rent_date = new Carbon($date[0]);
            } else {
                $present_house_rent_date = NULL;
            }

            $dmpTenant->update([
                'dmp_division' => $req->dmp_division != 'null' ? $req->dmp_division : NULL,
                'dmp_station' => $req->dmp_station != 'null' ? $req->dmp_station : NULL,
                'flat_or_floor' => $req->flat_or_floor != 'null' ? $req->flat_or_floor : NULL,
                'house_or_holding' => $req->house_or_holding != 'null' ? $req->house_or_holding : NULL,
                'road' => $req->road != 'null' ? $req->road : NULL,
                'area' => $req->area != 'null' ? $req->area : NULL,
                'post_code' => $req->post_code != 'null' ? $req->post_code : NULL,
                'tenant_name' => $req->tenant_name != 'null' ? $req->tenant_name : NULL,
                'father_name' => $req->father_name != 'null' ? $req->father_name : NULL,
                'dob' => $dob,
                'marital_status_id' => $req->marital_status_id && $req->marital_status_id != 'null' ? $req->marital_status_id : NULL,
                'permanent_address' => $req->permanent_address != 'null' ? $req->permanent_address : NULL,
                'temporary_address' => $req->temporary_address != 'null' ? $req->temporary_address : NULL,
                'profession_and_work_address' => $req->profession_and_work_address != 'null' ? $req->profession_and_work_address : NULL,
                'religious_status_id' => $req->religious_status_id && $req->religious_status_id != 'null' ? $req->religious_status_id : NULL,
                'educational_qualification' => $req->educational_qualification != 'null' ? $req->educational_qualification : NULL,
                'mobile' => $req->mobile != 'null' ? $req->mobile : NULL,
                'email' => $req->email != 'null' ? $req->email : NULL,
                'nid' => $req->nid != 'null' ? $req->nid : NULL,
                'passport' => $req->passport != 'null' ? $req->passport : NULL,
                'emg_name' => $req->emg_name != 'null' ? $req->emg_name : NULL,
                'emg_relation' => $req->emg_relation != 'null' ? $req->emg_relation : NULL,
                'emg_address' => $req->emg_address != 'null' ? $req->emg_address : NULL,
                'emg_mobile' => $req->emg_mobile != 'null' ? $req->emg_mobile : NULL,
                'servant_name' => $req->servant_name != 'null' ? $req->servant_name : NULL,
                'servant_nid' => $req->servant_nid != 'null' ? $req->servant_nid : NULL,
                'servant_mobile' => $req->servant_mobile != 'null' ? $req->servant_mobile : NULL,
                'servant_permanent_address' => $req->servant_permanent_address != 'null' ? $req->servant_permanent_address : NULL,
                'driver_name' => $req->driver_name != 'null' ? $req->driver_name : NULL,
                'driver_nid' => $req->driver_nid != 'null' ? $req->driver_nid : NULL,
                'driver_mobile' => $req->driver_mobile != 'null' ? $req->driver_mobile : NULL,
                'driver_permanent_address' => $req->driver_permanent_address != 'null' ? $req->driver_permanent_address : NULL,
                'prev_owner_name' => $req->prev_owner_name != 'null' ? $req->prev_owner_name : NULL,
                'prev_owner_mobile' => $req->prev_owner_mobile != 'null' ? $req->prev_owner_mobile : NULL,
                'prev_owner_address' => $req->prev_owner_address != 'null' ? $req->prev_owner_address : NULL,
                'prev_house_leave_reason' => $req->prev_house_leave_reason != 'null' ? $req->prev_house_leave_reason : NULL,
                'present_owner_name' => $req->present_owner_name != 'null' ? $req->present_owner_name : NULL,
                'present_owner_mobile' => $req->present_owner_mobile != 'null' ? $req->present_owner_mobile : NULL,
                'present_house_rent_date' => $present_house_rent_date,
            ]);

            if ($req->avatar_attachment instanceof \Illuminate\Http\UploadedFile) {

                delete_aws_media($dmpTenant->avatar_media_id);

                $media = upload_aws_media($req->avatar_attachment, [
                    'model' => get_class($dmpTenant),
                    'model_id' => $dmpTenant->id,
                ]);

                $dmpTenant->avatar_media_id = $media ? $media->id : NULL;
                $dmpTenant->save();
            }

            model('FamilyMember')::where([
                'app_id' => $auth_app->id,
                'apartment_id' => $dmpTenant->apartment_id,
                'unit_id' => $dmpTenant->unit_id,
                'dmp_tenant_reg_form_id' => $dmpTenant->id
            ])->delete();

            foreach ($req->family_members as $item) {

                if ($item['name'] || $item['age'] || $item['profession'] || $item['mobile']) {

                    model('FamilyMember')::create([
                        'app_id' => $auth_app->id,
                        'apartment_id' => $dmpTenant->apartment_id,
                        'unit_id' => $dmpTenant->unit_id,
                        'dmp_tenant_reg_form_id' => $dmpTenant->id,
                        'name' => $item['name'],
                        'age' => $item['age'],
                        'profession' => $item['profession'],
                        'mobile' => $item['mobile'],
                    ]);

                }
            }

            // if ($req->nid_attachment instanceof \Illuminate\Http\UploadedFile) {

            //     $media = upload_aws_media($req->nid_attachment, [
            //         'model' => get_class($dmpTenant),
            //         'model_id' => $dmpTenant->id,
            //     ]);

            //     $dmpTenant->nid_media_id = $media ? $media->id : NULL;
            //     $dmpTenant->save();
            // }

			return res_msg('Data has been saved successfully', 200);

		} else if ($name=="delete_unit_tenant_data"){

			$v=validate_ajax_v2([
				'unit_id'=>'required',
				'id'=>'required',
			]);

			if($v->error) return $v->msg;

            $stakeholder = model('Stakeholder')::where([
                'app_id' => $auth_app->id,
                'id' => $req->id,
            ])->first();

            if ($stakeholder->avatar_media_id) {
                delete_aws_media($stakeholder->avatar_media_id);
            }

            if ($stakeholder->nid_media_id) {
                delete_aws_media($stakeholder->nid_media_id);
            }

            if ($stakeholder) {

                model('Address')::where([
                    'id' => $stakeholder->address_id,
                ])->delete();

                $stakeholder->delete();
            }

			return res_msg('Data has been deleted successfully');

		} else if ($name=="delete_unit_dmp_tenant_data"){

			$v=validate_ajax_v2([
				'tenant_id'=>'required',
				'id'=>'required',
			]);

			if($v->error) return $v->msg;

            $dmpTenant = model('DmpTenant')::where([
                'app_id' => $auth_app->id,
                'tenant_id' => $req->tenant_id,
                'id' => $req->id,
            ])->first();

            if ($dmpTenant) {

                model('FamilyMember')::where([
                    'app_id' => $auth_app->id,
                    'apartment_id' => $dmpTenant->apartment_id,
                    'unit_id' => $dmpTenant->unit_id,
                    'tenant_id' => $dmpTenant->tenant_id,
                    'dmp_tenant_reg_form_id' => $dmpTenant->id
                ])->delete();

                // if ($dmpTenant->nid_media_id) {
                //     delete_aws_media($dmpTenant->nid_media_id);
                // }

                if ($dmpTenant->avatar_media_id) {
                    delete_aws_media($dmpTenant->avatar_media_id);
                }

                $dmpTenant->delete();
            }

			return res_msg('Data has been deleted successfully');

		} else if ($name=="store_tenant_agreement_data"){

			$v=validate_ajax_v2([
				// 'apartment_id'=>'required',
				'unit_id'=>'required',
				'tenant_id'=>'required|exists:stakeholders,id',
				'agreement_status_id'=>'required|exists:statuses,id',
				// 'start_date'=>'required',
				// 'end_date'=>'required|string|min:2,max:255',
			],[
                // 'apartment_id.required'=>'Apartment id is missing',
                'unit_id.required'=>'Unit id is missing',
                'tenant_id.required'=>'Tenant is missing',
                'tenant_id.exists'=>'Please add Tenant before agreement',
                'agreement_status_id.required'=>'Please select agreement status',
                // 'start_date.required'=>'Start date field is required',
				// 'end_date.required'=>'End date field is required',
			]);

			if($v->error) return $v->msg;

            $apartmentUnit = model('ApartmentUnit')::find($req->unit_id);

            $tenantAgreement = model('TenantAgreement')::create([
                'app_id' => $auth_app->id,
                'apartment_id' => $apartmentUnit ? $apartmentUnit->apartment_id : NULL,
                'unit_id' => $req->unit_id,
                'tenant_id' => $req->tenant_id,
                'agreement_status_id' => $req->agreement_status_id,
                'start_date' => getDateFromObject($req->start_date),
                'end_date' => getDateFromObject($req->end_date),
                'rent_amount' => $req->rent_amount ? $req->rent_amount : 0,
                'service_charge' => $req->service_charge ? $req->service_charge : 0,
                'adv_amount' => $req->adv_amount ? $req->adv_amount : 0,
                'gas_bill_required' => $req->gas_bill_required == 'true' ? 1 : 0,
                'electricity_bill_required' => $req->electricity_bill_required == 'true' ? 1 : 0,
                'water_bill_required' => $req->water_bill_required == 'true' ? 1 : 0,
                'parking_included' => $req->parking_included == 'true' ? 1 : 0,
                'parking_charge' => $req->parking_charge ? $req->parking_charge : 0,
                'creator_id' => $auth_user->id
            ]);

            if ($req->agreement_doc instanceof \Illuminate\Http\UploadedFile) {

                $media = upload_aws_media($req->agreement_doc, [
                    'model' => get_class($tenantAgreement),
                    'model_id' => $tenantAgreement->id,
                ]);

                $tenantAgreement->agreement_doc_media_id = $media ? $media->id : NULL;
                $tenantAgreement->save();
            }

			return res_msg('Tenant agreement data has been saved successfully');

		} else if ($name=="update_tenant_agreement_data"){

			$v=validate_ajax_v2([
				// 'apartment_id'=>'required',
				'unit_id'=>'required',
				'tenant_id'=>'required|exists:stakeholders,id',
				'agreement_status_id'=>'required|exists:statuses,id',
				// 'start_date'=>'required',
				// 'end_date'=>'required|string|min:2,max:255',
			],[
                // 'apartment_id.required'=>'Apartment id is missing',
                'unit_id.required'=>'Unit id is missing',
                'tenant_id.required'=>'Tenant is missing',
                'agreement_status_id.required'=>'Please select agreement status',
                // 'start_date.required'=>'Start date field is required',
				// 'end_date.required'=>'End date field is required',
			]);

			if($v->error) return $v->msg;
            $tenantAgreement = model('TenantAgreement')::find($req->id);

            if ($tenantAgreement) {

                $agreement_active = get_status('agreement_active');
                $agreement_inactive = get_status('agreement_inactive');
                $agreement_status = model('Status')::find($req->agreement_status_id);

                $tenantAgreement->update([
                    'tenant_id' => $req->tenant_id,
                    // 'agreement_status_id' => $req->agreement_status_id,
                    'start_date' => $req->start_date ? new Carbon($req->start_date) : NULL,
                    'end_date' => $req->end_date ? new Carbon($req->end_date) : NULL,
                    'rent_amount' => $req->rent_amount ? $req->rent_amount : 0,
                    'service_charge' => $req->service_charge ? $req->service_charge : 0,
                    'adv_amount' => $req->adv_amount ? $req->adv_amount : 0,
                    'gas_bill_required' => $req->gas_bill_required == 'true' ? 1 : 0,
                    'electricity_bill_required' => $req->electricity_bill_required == 'true' ? 1 : 0,
                    'water_bill_required' => $req->water_bill_required == 'true' ? 1 : 0,
                    'parking_included' => $req->parking_included == 'true' ? 1 : 0,
                    'parking_charge' => $req->parking_charge ? $req->parking_charge : 0,
                ]);

                $apartmentUnit = model('ApartmentUnit')::find($req->unit_id);
                $apartmentUnit->current_tenant_id = $tenantAgreement->tenant_id;
                $apartmentUnit->save();

                if ($agreement_status->code == 'agreement_active') {

                    model('TenantAgreement')::where([
                        'app_id' => $tenantAgreement->app_id,
                        'apartment_id' => $tenantAgreement->apartment_id,
                        'unit_id' => $tenantAgreement->unit_id,
                        'agreement_status_id' => $agreement_status->id,
                        ['id', '!=', $tenantAgreement->id]
                    ])->update([
                        'agreement_status_id' => $agreement_inactive->id,
                    ]);
                }

                $tenantAgreement->agreement_status_id = $req->agreement_status_id;
                $tenantAgreement->save();

                if ($req->agreement_doc instanceof \Illuminate\Http\UploadedFile) {

                    if ($tenantAgreement->agreement_doc_media_id) {
                        delete_aws_media($tenantAgreement->agreement_doc_media_id);
                    }

                    $media = upload_aws_media($req->agreement_doc, [
                        'model' => get_class($tenantAgreement),
                        'model_id' => $tenantAgreement->id,
                    ]);

                    $tenantAgreement->agreement_doc_media_id = $media ? $media->id : NULL;
                    $tenantAgreement->save();
                }
            }

			return res_msg('Data has been updated successfully');

		} else if ($name=="delete_tenant_agreement_data"){

			$v=validate_ajax_v2([
				'id'=>'required|exists:tenant_agreements,id',
			]);

			if($v->error) return $v->msg;

            $tenantAgreement = model('TenantAgreement')::find($req->id);

            if ($tenantAgreement) {
                $tenantAgreement->delete();
            }

			return res_msg('Data has been deleted successfully');

		} else if ($name=="store_invoice_data"){

			$v=validate_ajax_v2([
				'apartment_id'=>'required',
				'unit_id'=>'required',
				'tenant_id'=>'required|exists:stakeholders,id',
				'payment_status_id'=>'required|exists:statuses,id',
				// 'tenant_agreement_id'=>'required',
				'invoice_date'=>'required',
				'rent_amount'=>'required',
			],[
                'apartment_id.required'=>'Apartment id is missing',
                'unit_id.required'=>'Unit id is missing',
                'tenant_id.required'=>'Tenant is missing',
                'tenant_id.exists'=>'Please add Tenant before agreement',
                'payment_status_id.exists'=>'Please Select Payment Status',
                // 'tenant_agreement_id.required'=>'Please select tenant agreement id',
                'invoice_date.required'=>'Invoice date field is required',
				'rent_amount.required'=>'Rent amount field is required',
			]);

			if($v->error) return $v->msg;

            $apartmentUnit = model('ApartmentUnit')::find($req->unit_id);

            $invoice = model('Invoice')::create([
                'app_id' => $auth_app->id,
                'apartment_id' => $req->apartment_id ? $req->apartment_id : NULL,
                'floor_number' => $req->floor_number,
                'unit_id' => $req->unit_id,
                'tenant_id' => $req->tenant_id,
                'invoice_date' => getDateFromObject($req->invoice_date),
                'rent_amount' => $req->rent_amount ? $req->rent_amount : 0,
                'service_charge' => $req->service_charge ? $req->service_charge : 0,
                'gas_bill' => $req->gas_bill ? $req->gas_bill : 0,
                'electricity_bill' => $req->electricity_bill ? $req->electricity_bill : 0,
                'water_bill' => $req->water_bill ? $req->water_bill : 0,
                'parking_charge' => $req->parking_charge ? $req->parking_charge : 0,
                'other_charge' => $req->other_charge ? $req->other_charge : 0,
                'total' => $req->total ? $req->total : 0,
                'paid_amount' => $req->paid_amount ? $req->paid_amount : 0,
                'due' => $req->due ? $req->due : 0,
                'payment_status_id' => $req->payment_status_id,
                'creator_id' => $auth_user->id
            ]);

			return res_msg('Invoice data has been saved successfully');

		} else if ($name=="update_invoice_data"){

			$v=validate_ajax_v2([
				'id'=>'required',
				'apartment_id'=>'required',
				'unit_id'=>'required',
				'tenant_id'=>'required|exists:stakeholders,id',
				'payment_status_id'=>'required|exists:statuses,id',
				// 'tenant_agreement_id'=>'required',
				'invoice_date'=>'required',
				'rent_amount'=>'required',
			],[
                'apartment_id.required'=>'Apartment id is missing',
                'unit_id.required'=>'Unit id is missing',
                'tenant_id.required'=>'Tenant is missing',
                'tenant_id.exists'=>'Please add Tenant before agreement',
                'payment_status_id.exists'=>'Please Select Payment Status',
                // 'tenant_agreement_id.required'=>'Please select tenant agreement id',
                'invoice_date.required'=>'Invoice date field is required',
				'rent_amount.required'=>'Rent amount field is required',
			]);

			if($v->error) return $v->msg;

            $invoice = model('Invoice')::find($req->id);

            if ($invoice) {

                $invoice->update([
                    'apartment_id' => $req->apartment_id ? $req->apartment_id : NULL,
                    'floor_number' => $req->floor_number,
                    'unit_id' => $req->unit_id,
                    'tenant_id' => $req->tenant_id,
                    'invoice_date' => getDateFromObject($req->invoice_date),
                    'rent_amount' => $req->rent_amount ? $req->rent_amount : 0,
                    'service_charge' => $req->service_charge ? $req->service_charge : 0,
                    'gas_bill' => $req->gas_bill ? $req->gas_bill : 0,
                    'electricity_bill' => $req->electricity_bill ? $req->electricity_bill : 0,
                    'water_bill' => $req->water_bill ? $req->water_bill : 0,
                    'parking_charge' => $req->parking_charge ? $req->parking_charge : 0,
                    'other_charge' => $req->other_charge ? $req->other_charge : 0,
                    'total' => $req->total ? $req->total : 0,
                    'paid_amount' => $req->paid_amount ? $req->paid_amount : 0,
                    'due' => $req->due ? $req->due : 0,
                    'payment_status_id' => $req->payment_status_id,
                ]);
            }

			return res_msg('Invoice has been updated successfully');

		} else if ($name=="delete_invoice_data"){

			$v=validate_ajax_v2([
				'id'=>'required|exists:invoices,id',
			]);

			if($v->error) return $v->msg;

            $invoice = model('Invoice')::find($req->id);
            $invoice->delete();

			return res_msg('Invoice has been deleted successfully');

		}

		return response(['msg' => 'Name argument not specified.'], 403);

	}

}
