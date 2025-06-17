<?php

namespace App\Http\Controllers;

use App\Models\PostComment;
use Illuminate\Http\Request;

class PostCommentsController extends Controller
{
    public function index(){
        $comments=PostComment::with('post')->get();
        return $this->Ok($comments, "Comment retrieved successfully");
    }

    public function store(Request $request){
        $input = $request->all();
        $input['comment'] = trim($input['comment']);
        $validator=validator()->make($input, [
            'post_id'=>'required|numeric|exists:posts,id',
            'created_by'=>"required|numeric|exists:users,id",
            'comment'=>'required|string|max:500|min:1'
        ]);

        if ($validator->fails()){
            return $this->BadRequest($validator);
        }

        $comment = PostComment::create($validator->validated());
        return $this->Ok($comment,'Comment uploaded');
    }
    public function update(Request $request, PostComment $comment){
        $input = $request->all();
        $input['comment'] = trim($input['comment']);
        $validator=validator()->make($input, [
            'post_id'=>'required|numeric|exists:posts,id',
            'created_by'=>"required|numeric|exists:users,id",
            'comment'=>'required|string|max:500|min:1'
        ]);

        if ($validator->fails()){
            return $this->BadRequest($validator);
        }

        $comment ->update($validator->validated());
        return $this->Ok($comment,'Comment updated');
    }


    public function destroy(Request $request, PostComment $comment){
        $comment->delete();
        return $this->Ok($comment,'comment deleted');
    }

    public function show( PostComment $comment){
        $comment->post->user;
        return $this->Ok($comment,"Retrieved!");
    }
}
