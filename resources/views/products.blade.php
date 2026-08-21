@extends('products_app')

@section('title','メインページ')

@section('content')
<div class='main-content'>
        <div class=''>
            <h1>メインページ</h1> 
        </div>
        <div class="">
            <form method="GET" action="{{ route('products_search') }}">
                <div class="">
                    <input type="text" name="name" id="name" placeholder="商品名の入力"> 
                </div>
                <div class="">
                    <input type="number" name="min-price" id="min-price" placeholder="最低価格"> ~
                    <input type="number" name="max-price" id="max-price" placeholder="最高価格">
                </div>
                <div class="search">
                    <button type="submit" class="link">検索</button>
                </div>
            </form>
        </div>
        <table border="0" class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>商品名</th>
                    <th>商品画像</th>
                    <th>金額</th>
                    <th>出品日</th>
                    <th>出品詳細</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{$product->id}}</td>
                    <td>{{$product->name}}</td>
                    <td>
                        @if($product->image)
                        <img src="{{asset('storage/'.$product->image)}}" alt="{{ $product->name }}" width="100">
                        @else
                        NO IMAGE
                        @endif
                    </td>
                    <td>{{$product->price}}</td>
                    <td>{{$product->created_at->format('Y-m-d')}}</td>
                    <td><a href="{{ route('products_detail',$product->id)}}" class="link">商品詳細</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan='6'>商品がございません</td>
                </tr>
                @endforelse
            </tbody>
        </table>
            
</div>
@endsection