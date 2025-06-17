<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;

class UserprofilesController extends Controller
{
    public function update(Request $request, UserProfile $userProfile){
        $inputs = $request->all();

        if (!empty($inputs['bio'])) {
            $inputs['bio'] = $this->SanitizeName($inputs['bio']);
        }
        
        if (!empty($inputs['first_name'])) {
            $inputs['first_name'] = $this->Sanitize($inputs['first_name']);
        }
        
        if (!empty($inputs['last_name'])) {
            $inputs['last_name'] = $this->Sanitize($inputs['last_name']);
        }
        
        if (!empty($inputs['nickname'])) {
            $inputs['nickname'] = $this->SanitizeName($inputs['nickname']);
        }

        $validator=validator()->make($inputs,[
            'first_name' => 'sometimes|string|max:100',
            'last_name' => 'sometimes|string|max:100',
            'nickname' => 'sometimes|string|max:50',
            'bio' => 'sometimes|string|max:100',
            'birth_date' => 'sometimes|date|before:tomorrow',
            'cover'=>'sometimes|string',
            'profile_picture'=>'sometimes|string'
        ]);

        if ($validator->fails()){
            return $this->BadRequest($validator, "Request did not pass validation");
        }

        $validated = $validator->validated();



        $userProfile->update($validated);
        
        // $userProfile->update($validator->validated());
        return $this->Ok($userProfile, "Profile updated");
    }
}
