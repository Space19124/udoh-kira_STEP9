<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    //
    protected $fillable =[
        'user_id',
        'product_id',
        'quantity',
    ];

    public function getOwnSale($user_id){
        $sales = $this->where('user_id','=',$user_id)
        ->with('user')
        ->get();

        return $sales;
    }
}
