<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product_Like;

class Product extends Model
{
    protected $fillable =[
        'name',
        'stock',
        'price',
        'image',
        'user_id',
        'content'
    ];

    public function getOwnProduct($user_id){
        $products = $this->where('user_id','=',$user_id)
        ->with('user')
        ->orderBy('id','asc')
        ->get();

        return $products;
    }

    public function getOtherProduct($user_id){

        $products = $this->where('user_id','!=', $user_id)
        ->with('user')
        ->orderBy('id','asc')
        ->get();

        return $products;
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany('App\Models\Product_Like');
    }

    public function likeBy(User $user)
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }
}
