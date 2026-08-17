<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\Like; 

class Blog extends Model
{
    //
    use HasFactory;
    protected $fillable = ['id','title','content','image','created_at','uploaded_at','user_id'];
    
    //ログインユーザー以外のブログを取得
    public function getOtherBlog($user_id)
    {
        //blogsテーブルのデータで$user_idがログインユーザーと異なるデータを取得
        $blogs = $this->where('user_id','!=',$user_id)
        ->with('user')
        ->get();
        //blogs = $this->whereNot('user_id',$user_id)->get()でもＯＫ

        //取得したブログを返却
        return $blogs;
    }
    // 【追加】ログインユーザー自身のブログを取得する静的メソッド
    public static function getOwnBlog($user_id)
    {
        // self:: を使ってクエリを組み立てて返却します
        return self::where('user_id', $user_id)
            ->with('user')
            ->get();
    }


    //ユーザーとのリレーションを定義
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //いいねとのリレーションを定義
    public function likes()
    {
        //１つのブログに対していいねは複数
        return $this->hasMany('App\Models\Like');
    }

    //特定のユーザーがそのブログ投稿にいいねをしているかどうかの確認
    public function likeBy(User $user)
    {
        //特定のユーザーがそのブログ投稿に対していいねをしているか確認し、
        //現在の投稿に関するいいねのリレーションを返却する
        return $this->likes()->where('user_id',$user->id)->exists();
    }

}