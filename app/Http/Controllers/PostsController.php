<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Video;
use App\Models\ItemPost;
use App\Models\Image;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    public function index(){
        $post=Post::with('user')->get();
        return $this->Ok($post, 'retrieved');
    }
    public function store(Request $request){
        $inputs= $request->all();
        $inputs['description']=trim($inputs['description']);

        $validator = validator()->make($inputs, [
            "description"=>"sometimes|max:255|string",
            "items" => "sometimes|array",
            "items.*" => "array",
            "items.*.title" => "string|required|max:255",
            "items.*.filename" => "string|required",
            "items.*.thumbnail" => "string|required",
        ]);

        if($validator->fails()){
            return $this->BadRequest($validator);
        }

        $post=$request->user()->post()->create([
            "created_by" => auth()->id(),
            "description"=> $validator->validated()["description"],
        ]);

        if (!$request->has('items') || empty($request->items)) {
            return $this->created($post);
        }
    
        $items=$validator->validated()["items"];
      

        foreach ($items as $item) {
        
            $fileName = $item['filename'];     
            $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $item_type = "image";
            } else{
                $item_type = "video";
            }
            
            $item_type == "image" 
            ?$media = Image::create([
                'title' => $item['title'],
                'url' => $item['filename'],
            ])     
            : $media = Video::create([
                'title' => $item['title'],
                'url' => $item['filename'],
                'thumbnail' => $item['thumbnail'],
            ]);
               

            $post->item_post()->create([
                'media_type'=>$item_type,
                'media_id'=>$media->id,
            ]);

        }

        return $this->created($post->load('item_post'));
    }

    public function update(Request $request, Post $post){
        $inputs= $request->all();

        if (isset($inputs['description'])) {
            $inputs['description']=trim($inputs['description']);
        }

        $validator = validator()->make($inputs, [
            "description"=>"sometimes|max:255|string",
            "items" => "sometimes|array",
            "items.*" => "array",
            'items.*.item_post_id' => 'sometimes|integer',
            "items.*.title" => "string|sometimes|max:255",
            "items.*.filename" => "string|sometimes",
            "items.*.thumbnail" => "string|sometimes",

        ]);

        if($validator->fails()){
            return $this->BadRequest($validator);
        }
 
        $validated = $validator->validated();

        if (isset($validated['description'])) {
            $post->update([
               'description'=> $validated['description']
            ]);
        }

        $items=$validator->validated()['items'];
        
        if (isset($items)) {
            foreach ($items as $item){

                $itemPost = ItemPost::findOrFail($item['item_post_id']);
                $media = $itemPost->media;
    
                if ($media instanceof Image) {
                    $media->update([
                        'title' => $item['title'] ?? $media->title,
                        'url' => $item['filename'] ?? $media->url,
                    ]);
                } elseif ($media instanceof Video) {
                    $media->update([
                        'title' => $item['title'] ?? $media->title,
                        'url' => $item['filename'] ?? $media->url,
                        'thumbnail' => $item['thumbnail'] ?? $media->thumbnail,
                    ]);
                }
            }
        }  
        return $this->Ok($post->fresh()->load('item_post'));
    }


    public function destroy(int $id){
        $post=Post::find($id);
        if(empty($post)){
            return $this->NotFound('post not found');
        }
        $post->delete();
        return $this->Ok($post, 'post removed');
    }

    public function show(Post $post){
        $post->user;
        return $this->Ok($post);
    }
}
