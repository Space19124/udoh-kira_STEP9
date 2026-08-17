<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Like;

class LikeController extends Controller
{
    // 1. いいねを追加する処理
    public function likeBlog(Request $request, $id)
    {
        $user = auth()->user(); // 現在ログインしているユーザーの取得
        
        // URLのIDからブログデータを確実に取得
        $blog = Blog::findOrFail($id);
        
        // ユーザーがすでにこのブログにいいねしているかの確認
        if (!$blog->likeBy($user)) {
            // いいねしていなければ、likesテーブルに新しいレコードを追加
            Like::create([
                'blog_id' => $blog->id,
                'user_id' => $user->id,
            ]);
        }

        // そのブログに対する現在のいいねの数を返す
        return response()->json([
            'likes_count' => $blog->likes()->count(),
        ]);
    }

    // 2. いいねを削除する処理
    public function unlikeBlog(Request $request, $id)
    {
        $user = auth()->user(); // 現在ログインしているユーザーの取得

        // URLのIDからブログデータを確実に取得
        $blog = Blog::findOrFail($id);

        // ユーザーがこのブログにいいねしているかの確認
        if ($blog->likeBy($user)) {
            // いいねしていれば、likesテーブルからそのレコードを削除
            Like::where('blog_id', $blog->id)
                ->where('user_id', $user->id)
                ->delete();
        }

        // そのブログに対する現在のいいねの数を返す
        return response()->json([
            'likes_count' => $blog->likes()->count(),
        ]);
    }
}
