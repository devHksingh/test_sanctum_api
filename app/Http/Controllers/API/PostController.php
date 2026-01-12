<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //display all posts
        $data['posts'] =Post::all();
        return response()->json(
            [
            'status' => true,
            'posts' => $data['posts'],
            'posts' => $data,
            'message' => 'Posts retrieved successfully'
            ]
        ,200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // add new post
        /**
         * first validate the incoming request data
         * then create a new post
         * finally return a json response
         */
        $validateUser = Validator::make(
            $request->all(),
            [
                'title' => 'required|max:255',
                'description' => 'required',
                'image'=> 'required|mimes:png,jpg,jpeg,gif|max:4096'
            ]
        );

        if ($validateUser->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validateUser->errors()
            ], 422);
        }

        // $post = Post::create($request->all());
        $post = new Post();
        $post->title = $request->title;
        $post->description = $request->description;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . $file->getClientOriginalName() . '.' . $extension;
            $file->move(public_path('/uploads'), $filename);
            $post->image = $filename;
        }
        // save post
        $post->save();

        return response()->json([
            'status' => true,
            'message' => 'Post created successfully',
            'post' => $post
        ], 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //show single post by id
        $post = Post::find($id);
        if (is_null($post)) {
            return response()->json([
                'status' => false,
                'message' => 'Post not found'
            ], 404);
        }
        $data['post'] = Post::select('id','title','description','image')->where('id', $id)->first();
        return response()->json([
            'status' => true,
            'message' => 'Post retrieved successfully',
            'post' => $post,
            'data' => $data['post']
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //first validate the incoming request data
        //then update the post
        //finally return a json response
        $validateUser = Validator::make(
            $request->all(),
            [
                'title' => 'optional|max:255',
                'description' => 'optional',
                'image'=> 'mimes:png,jpg,jpeg,gif|max:4096' // how much size allowed 4mb
            ]
        );
        if ($validateUser->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validateUser->errors()
            ], 422);
        }
        $post = Post::find($id);
        if (is_null($post)) {
            return response()->json([
                'status' => false,
                'message' => 'Post not found'
            ], 404);
        }
        // update post
        // if user uploads new image then we need to update that too (delete old image if user uploads new one)

        if($request->hasFile('image')){
            // delete old image
            // check if old image exists then delete it
            if($post->image){
                $oldImage = public_path('/uploads/').$post->image;
                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }
        }
        $post->save();

        $post->title = $request->title;
        $post->description = $request->description;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . $file->getClientOriginalName() . '.' . $extension;
            $file->move(public_path('/uploads'), $filename);
            $post->image = $filename;
        }
        $post->save();

        return response()->json([
            'status' => true,
            'message' => 'Post updated successfully',
            'post' => $post
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //delete post by id 
        // first find the post by id then delete it from database and also delete the image from uploads folder
        $post = Post::find($id);
        if (is_null($post)) {
            return response()->json([
                'status' => false,
                'message' => 'Post not found'
            ], 404);
    }
        // delete the image from uploads folder
        if ($post->image) {
            $oldImage = public_path('/uploads/') . $post->image;
            if (file_exists($oldImage)) {
                unlink($oldImage);
            }
        }
        $post->delete();
        return response()->json([
            'status' => true,
            'message' => 'Post deleted successfully'
        ], 204);
    }
}