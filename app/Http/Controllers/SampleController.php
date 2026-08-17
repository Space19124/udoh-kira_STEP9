<?php

namespace App\Http\Controllers;

use App\Models\Sample; //Sampleモデルをこのファイルで使用できるようにする
use Illuminate\Http\Request;
class SampleController extends Controller
{
    public function showSample()
    {
        //サンプルデータの取得
        $samples = Sample::all();//Eloquent（samples::）を使用してsamplesテーブルのレコードを取得するためのコード

        //ビューにデータを渡す
        return view('sample',compact('samples'));
        //compact('samples')は13行目で定義した変数をビューに渡すために使用
    }
}
