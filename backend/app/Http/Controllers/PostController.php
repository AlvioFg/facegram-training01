<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
           'caption' => 'required',
           'attachments' => 'required|array',
            'attachments.*' => 'mimes:jpg,jpeg,webp,png,gif'
        ]);

        $post = Post::create([
            'caption' => $request->caption,
            'user_id' => $request->user()->id,
        ]);
        foreach ($request->file('attachments') as $attachment){
            $path = $attachment->store('posts', 'public');

            PostAttachment::create([
                'post_id' => $post->id,
                'storage_path' => $path
            ]);
        }

        return response()->json([
            'message' => 'Create post success'
        ], 201);
    }

    public function destroy(Request $request, $id)
    {
        $post = Post::find($id);

        if(!$post){
            return response()->json([
                'message' => 'Post not found'
            ], 404);
        }

        if((int) $post->user_id !== (int) $request->user()->id){
            return response()->json([
                'message' => 'Forbidden access'
            ], 403);
        }

        $post->delete();

        return response()->noContent();
    }

    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page' => 'nullable|integer|min:0',
            'size' => 'nullable|numeric|min:1'
        ]);

        if($validator->fails()){
            return response()->json([
                'message' => 'Invalid field',
                'errors' => $validator->errors()
            ], 422);
        }

        $page = (int) $request->query('page', '0');
        $size = (int) $request->query('size', '10');

        $post = Post::with(['user', 'attachments'])
                ->latest()
                ->skip($page * $size)
                ->take($size)
                ->get();

        return response()->json([
            'page' => $page,
            'size' => $size,
            'posts' => $post
        ], 200);
    }
}
