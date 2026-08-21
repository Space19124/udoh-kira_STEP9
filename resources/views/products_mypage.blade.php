@extends('products_app')

@section('title','マイページ')

@section('content')
<div class=''>
        <h1 class="title">MyPage</h1>
    <div class="mypageLink">    
            <a href="{{ route('products_account_edit') }}" class="link">アカウント情報の編集</a>
            <a href="{{ route('products_List')}}" class="link">出品する</a>
    </div>
        <div class="">
            <h2>出品商品一覧</h2>
            <table  border="0" class="table1">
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
                        <td>{{$product->id }}</td>
                        <td>{{$product->name}}</td>
                        <td>
                            @if($product->image)
                            <img src="{{asset('storage/'.$product->image)}}" alt="{{ $product->name }}" width="100">
                            @else
                            NO IMAGE
                            @endif
                        </td>
                         <td>{{$product->price}}円</td>
                        <td>{{$product->created_at->format('Y-m-d')}}</td>
                        <td><a href="{{ route('detailList',$product->id)}}" class="link">商品詳細</a></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">商品がございません</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <h2>購入商品一覧</h2>
            <table border="0" class="table">
                <thead>
                    <tr>
                        <td>ID</td>
                        <td>商品名</td>
                        <td>商品画像</td>
                        <td>金額</td>
                        <td>個数</td>
                        <td>購入日</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <td>{{ $sale->product->id }}</td>
                    <td>{{ $sale->product->name}}</td>
                    <td>
                        @if($sale->product->image)
                        <img src="{{ asset('storage/'.$sale->product->image)}}" alt="{{ $sale->product->name}}" width="100">
                        @else
                        NO IMAGE
                        @endif
                    </td>
                    <td>{{ $sale->product->price}}</td>
                    <td>{{ $sale->quantity}}</td>
                    <td>{{ $sale->created_at->format('Y-m-d') }}</td>
                    @empty
                    <tr><td colspan='6'>購入した商品はございません</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
            <a href="{{ route('products')}}" class="link">戻る</a>
</div>
@endsection