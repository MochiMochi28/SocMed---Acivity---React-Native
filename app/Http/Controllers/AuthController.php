<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request){
        $validator = validator()->make($request->all(), [
            "login" => "required",
            "password" => "required"
        ]);

        if ($validator->fails()) {
            return $this->BadRequest($validator);   
        }

        $inputs = $validator->validated();
        $loginField = filter_var($inputs["login"], FILTER_VALIDATE_EMAIL) ? "email" : "username";
       
        if (!Auth::attempt([$loginField => $inputs["login"], "password" => $inputs["password"]])) {
            return $this->Unauthorized();
        }

        $user = Auth::user();
        $token=$user->createToken("API Token")->accessToken;

        return $this->Ok(["user"=>$user, "token"=>$token], "Logged in success!");
    }

    public function register(Request $request){
        $inputs = $request->all();
        $inputs["username"]=$this->Sanitize($inputs["username"]);
        $inputs["first_name"]=$this->Sanitize($inputs["first_name"]);
        $inputs["last_name"]=$this->Sanitize($inputs["username"]);
        $inputs["email"]= trim($inputs["username"]);

        $validator = validator()->make($request->all(), [
            "username" => "required|min:4|max:32|unique:users",
            "email" => "required|max:255|regex:/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|unique:users",
            "first_name" => "required|string|max:255",  
            "last_name" => "required|string|max:255",
            "birth_date" => "required|date|before:tomorrow",
            "password" => "required|min:8|max:64|confirmed",

        ]);

        if ($validator->fails()) {
            return $this->BadRequest($validator);
        }

        $user = User::create($validator->validated());
        $user->profile()->create($validator->validated());
        $user->profile;

        return $this->Created($user, "Registered!");
    }

    public function checkToken(Request $request){
        $user = $request->user();
        $user->profile;
        return $this->Ok($user);
    }
    public function logout(Request $request){
        $user = $request->user();
        $user->currentAccessToken()->delete();
        return $this->Ok(null, "Logout!");
    }

    public function changepassword(){
        echo "Not yet ready";
    }
}