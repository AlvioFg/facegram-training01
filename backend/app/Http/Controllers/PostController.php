<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostAttachment;
use Illuminate\Http\Request;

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
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $post = Post::find($id);

        if(!$post){
            return response()->json([
                'message' => 'Post not found'
            ], 404);
        }

        if($post->user_id !== (int) $request->user()->id){
            return response()->json([
                'message' => 'Forbidden access'
            ], 403);
        }

        $post->delete();

        return response()->noContent();
    }
}
