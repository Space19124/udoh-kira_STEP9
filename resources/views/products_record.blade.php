@extends('products_app')

@section('title','出品登録')

@section('content')
<div class=''>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach( $errors->all() as $message)
            <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form method='POST' action="{{ route('products_confirm_list') }}" enctype="multipart/form-data">
        @csrf
        <div class="">
            <label for="name">商品</label><br>
            <input type="text" id="name" name="name" class="textbox1">
        </div>
        <div class="">
            <label for="image">商品画像</label><br>
            <input type="file" id="image" name="image" class="">
        </div>
        <div class="">
            <label for="price">金額</label><br>
            <input type="number" name="price" id="price" class="textbox1">円
        </div>
        <div class="">
            <label for="stock">在庫</label><br>
            <input type="number" id="stock"  name="stock" class="textbox1">個
        </div>
        <div class="">
            <label for="content">商品詳細</label><br>
            <textarea id="content" name="content" col="40" row="4" class="textbox"></textarea>
        </div>
        <button type='submit' class='link'>出品を確定する</button>
            
    </form>
    <a href="{{ route('products_mypage') }}" class="link">戻る</a>
</div>
@endsection