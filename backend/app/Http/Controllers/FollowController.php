<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function follow(Request $request, $username)
    {
        $me = $request->user();
        $to = User::where('username', $username)->first();

        if (!$to) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        if ((int)$to->id === (int)$me->id) {
            return response()->json([
                'message' => 'You are not allowed to follow yourself'
            ], 422);
        }

        $follow = Follow::where('follower_id', $me->id)->where('following_id', $to->id)->first();


        if ($follow) {
            return response()->json([
                'message' => 'You are already followed',
                'status' => $follow->is_accepted ? 'following' : 'requested'
            ], 422);
        }

        $newFollow = Follow::create([
            'follower_id' => $me->id,
            'following_id' => $to->id,
            'is_accepted'=> !$to->is_private
        ]);

        return response()->json([
            'message' => 'Follow success',
            'status' => $newFollow->is_accepted ? 'following' : 'requested'
        ], 200);
    }

    public function unfollow(Request $request, $username)
    {
        $me = $request->user();
        $to = User::where('username', $username)->first();

        if (!$to){
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $alreadyFollow = Follow::where('follower_id', $me->id)->where('following_id', $to->id)->first();

        if(!$alreadyFollow){
            return response()->json([
                'message' => 'You are not following the user'
            ], 422);
        }

        $alreadyFollow->delete();

        return response()->noContent();

    }

    public function index(Request $request, $username)
    {

        $user = User::where('username', $username)->first();

        if(!$user){
            return response()->json([
               'message' => 'User not found'
            ], 404);
        }

        $following = $user->following()
            ->with('following')
            ->get()
            ->map(fn ($item) => [
                ...$item->following->only(['id', 'full_name', 'username', 'bio', 'is_private']),
                'created_at' => $item->created_at?->format('Y-m-d H:i:s'),
                'is_requested' => !(bool) $item->is_accepted
            ]);

        return response()->json([
            'following' => $following
        ], 200);
    }

    public function accept(Request $request, $username)
    {
        $me = $request->user();
        $to = User::where('username', $username)->first();

        if (!$to) {
            return response()->json([
                'message' => 'User not found'
            ]);
        }

        $follow = Follow::where('follower_id', $to->id)
            ->where('following_id', $me->id)->first();

        if (!$follow) {
            return response()->json(['message' => 'The user is not following you'], 422);
        }

        if ($follow->is_accepted){
            return response()->json([
                'message' => 'Follow request is already accepted'
            ], 422);
        }

        $follow->update([
            'is_accepted' => true
        ]);

        return response()->json([
            'message' => 'Follow request accepted'
        ]);
    }

    public function followers($username)
    {
        $user = User::where('username', $username)->first();

        if(!$user){
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $followers = $user->followers()
            ->with('follower')
            ->get()
            ->map(fn ($item) => [
                ...$item->follower->only(['id', 'full_name', 'username', 'bio', 'is_private']),
                'created_at' => $item->created_at?->format('Y-m-d H:i:s'),
                'is_requested' => !(bool) $item->is_accepted
            ]);

        return response()->json([
            'followers' => $followers
        ], 200);
    }
}
