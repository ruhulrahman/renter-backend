<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller{

    public function register(Request $req){

        $v=validate_ajax_v2([
            'username'=>'required|unique:users',
            'email'=>'required|unique:users',
            'password'=>'required|min:8'
        ]);

        if($v->error) return $v->msg;

        $user=model('User')::create([
            'name'=>$req->username,
            'username'=>$req->username,
            'email'=>$req->email,
            'password'=>bcrypt($req->password)
        ]);

        $app=model('Application')::create([
            'creator_id'=>$user->id
        ]);

        $user_type_admin=get_status('user_type_admin');

        $user->app_id=$app->id;
        $user->type_id=$user_type_admin->id;

        $token=$user->createToken('user-login-token');

        return response([
            'accessToken'=>$token->plainTextToken,
            'userData'=>$user,
            'userAbilityRules'=>[
                'action'=> 'visit',
                'subject'> 'Page',
            ]
        ]);

    }

    public function login(Request $req){

        $v=validate_ajax_v2([
            'email'=>'required',
            'password'=>'required|min:8'
        ]);

        if($v->error) return $v->msg;

        $user=model('User')::where(function($q)use($req){
            $q->where('email', $req->email)->orWhere('username', $req->email);
        })->first();

        if(empty($user)){
            return res_msg('Invalid login credentials.', 422);
        }

        if(Hash::check($req->password, $user->password)){

            $token=$user->createToken('user-login-token');

            return response([
                'accessToken'=>$token->plainTextToken,
                'userData'=>$user,
                'userAbilityRules'=>[
                    'action'=> 'visit',
                    'subject'=> 'Page',
                ]
            ]);
            
        }else{
            return res_msg('Invalid login credentials.', 422);
        }

    }

}
