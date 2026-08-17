@extends('products_app')

@section('title','商品詳細')

@section('content')
<div class="main-content">
    <script src="{{ asset ('js/product_like.js') }}"></script>
    @if(isset($product))
        <div class="">
            <h1>{{ $product->name }}</h1>
        </div>
        <div>
            @if($product->image)
            <img src="{{asset('/storage/' . $product->image)}}" alt="{{ $product->name }}" width="200">
            @else
            NO IMAGE
            @endif
        </div>
        <div class="">
            <h6>{{ $product->updated_at->format('Y-m-d') }}</h6><br>        
            <h2>{{ $product->price }} 円</h2>
            <h3>在庫数:{{$product->stock}}</h3>
        </div>
        <div class="">
            <h3>商品詳細</h3>
            <p>{{ $product -> content }}</p>
        </div>
        <div class="">
            <button id="like-btn" class=""
                data-product-id="{{ $product -> id }}"
                @if($product->likeBy(Auth::user())) style="color:yellow;" @endif>
                <i class="fas fa-star"></i>
            </button>
            <span id="like-count">{{$product->likes()->count()}}</span>
        </div>
        <form method='POST' action="{{ route('products_sale',$product -> id)}}" enctype="multipart/form-data">
            @csrf
            <button type="submit" class='link'>購入画面に移る</button>
        </form>
    @else
        商品が見つかりません
    @endif
        <a href="{{ route ('products')}}" class="link">戻る</a>
</div>
@endsection