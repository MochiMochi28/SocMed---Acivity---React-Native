<?php

namespace App\Http\Controllers;

use App\Models\ItemPost;
use App\Models\User;
use App\Models\Post;
use App\Models\Video;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $users = User::with('profile')->get();
        return $this->Ok( $users, "retrived");
    }

    public function destroy(int $id){
        $user=User::find($id);
        if(empty($user)){
            return $this->NotFound('User not found');
        }
        $user->delete();
        return $this->Ok($user, 'User removed');
    }

    public function show(int $id){
        $user=User::find($id);
        if(empty($user)){
            return $this->NotFound('User not found');
        }
        return $this->Ok( $user,'retrieve');
    }

    public function user(Request $request) {
        $user=auth()->user();
        $user->profile;
        
        $user->load([
            'post' => function ($query) {
                $query->orderBy('id', 'desc'); 
            },
            'post.item_post.media'
        ]);

        return $this->Ok($user, 'retrieved'); 
    }
    public function users() {
        $users = User::where('id', '!=', auth()->id())
        ->select('id', 'username' )
        ->with(['profile:id,user_id,profile_picture,first_name,last_name'])
        ->get();
        return $this->Ok($users, 'Users retrieved');
    }

    public function viewOtherProfile(int $id) {

        $user = User::with(['post' => function ($query) {
            $query->orderBy('id', 'desc');  
        },'post.item_post.media'])->find($id);
        $user->profile;

        return $this->Ok($user, 'retrieved'); 

    }

    
    public function allUserPosts() {

        $posts = Post::select('id', 'created_by', 'description', 'created_at', 'deleted_at') 
        ->with([
            'user:id,username', 
            'user.profile:id,user_id,profile_picture,first_name,last_name', 
            'item_post.media'
        ])
        ->whereHas('user')
        ->orderBy('id', 'desc') 
        ->get();
 

        return $this->Ok($posts, 'retrieved'); 
    }


}