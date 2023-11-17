<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
            'userAbilityRules'=>'*'
        ]);

    }

}
