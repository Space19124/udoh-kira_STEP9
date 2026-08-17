@extends('products_app')

@section('title','出品商品内容の変更')

@section('content')
<div class=''>
        <form method='POST' action="{{ route('confirmEditList')}}" enctype="multipart/form-data">
            @csrf
            <div class="">
                <input type="hidden" name="id" id="id" value="{{ $product->id }}">
            </div>
            <div class="">
                <label for="name">商品名</label><br>
                <input type="text" name="name" id="name" class="textbox">
            </div>
            <div class="">
                <label for="image">商品画像</label><br>
                <input type="file" name='image' id='image' class="textbox">
            </div>
            <div class="">
                <label for='price'>価格</label><br>
                <input type='number' id='price' name="price" class="textbox">
            </div>
            <div class="">
                <label for="stock">在庫</label><br>
                <input type="number" name="stock" id="stock" class="textbox">
            </div>
            <div class="">
                <label for="content">出品商品内容</label><br>
                <input type="text" name="content" id="content" class="textbox">
            </div>
            <button type="submit" class="link">変更を確定</button>
        </form> 
        <a href="{{ route('detailList',$product->id)}}" class="link">戻る</a>

</div>
@endsection