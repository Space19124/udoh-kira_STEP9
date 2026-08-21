@extends('products_app')

@section('title','購入画面')

@section('content')
<div class="">
@if(isset($product))
    <div class="">
        <h1>{{ $product -> name }}</h1>
    </div>
    <div class="">
        @if($product -> image)
        <img src="{{ asset('/storage/' . $product -> image) }}" alt="{{ $product -> name }}" width="200">
        @else
        NO IMAGE
        @endif
    </div>
    <div class="">
        <h4>価格</h4>
        <p>{{ $product -> price }}円</p>
        <h4>在庫数</h4>
        <p>{{ $product -> stock}}</p>
    </div>
    <div class=''>
            <form method='POST' action="{{ route('products_confirm')}}" enctype='multipart/form-data'>
                @csrf
                <div class="">
                    <input type="hidden" id="product_id" name="product_id" value="{{ $product -> id }}">
                    <input type="hidden" id="stock" name="stock" value="{{ $product -> stock }}">
                </div>
                <div class="">
                    <label for="quantity">個数</label>
                    <input type="number" id="quantity" name="quantity" class="">
                </div>
                <div class="">
                    <p></p>
                </div>
                <button type='submit' class='link'>購入を確定する</button>
                <a href="{{ route('products_detail',$product -> id)}}" class="link">戻る</a>
            </form>
    </div>
@else
この商品はございません
@endif
</div>

@endsection