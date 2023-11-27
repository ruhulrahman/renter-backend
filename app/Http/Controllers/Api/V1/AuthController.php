<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller{

    public function register(Request $req){

        $v=validate_ajax([
            //'username'=>'required|unique:users',
            'name'=>'required|string|max:255',
            'email'=>'required|unique:users',
            'password'=>'required|confirmed|min:8'
        ]);

        if($v->error) return $v->msg;

        $user=model('User')::create([
            'name'=>$req->name,
            //'username'=>$req->username,
            'email'=>$req->email,
            'password'=>bcrypt($req->password)
        ]);

        $app=model('Application')::create([
            'creator_id'=>$user->id
        ]);

        $user_type_admin=get_status('user_type_admin');

        $user->app_id=$app->id;
        $user->type_id=$user_type_admin->id;
        $user->update();

        $token=$user->createToken('user-login-token');

        return res_msg('User inforamtion registered successfully!.', 200, [
            'auth_token'=>$token->plainTextToken,
            'user'=>$user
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

            return res_msg('User authenticated successfully!.', 200, [
                'auth_token'=>$token->plainTextToken,
                'user'=>$user
            ]);
            
        }else{
            return res_msg('Invalid login credentials.', 422);
        }

    }

    public function user(Request $req){

        return $req->user();

    }

}
