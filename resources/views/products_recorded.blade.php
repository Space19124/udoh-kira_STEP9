@extends('products_app')

@section('title','出品商品の詳細')

@section('content')
<div class="">
            @if(isset($product))
                <h2>{{$product->name}}</h2>
                <p>
                    @if($product->image)
                    <img src="{{asset('storage/'.$product->image)}}" alt="{{ $product->name }}" width="100">
                    @else
                    NO IMAGE
                    @endif
                </p>
                <h6>{{$product->created_at->format('Y-m-d')}}</h6>
                <h2>{{$product->price}}円</h2>
                <h3>在庫数：{{ $product->stock }}</h3>
                <h3>商品詳細文</h3>
                <p>{{ $product->content }}</p>
                <a href="{{ route('editList',['id'=>$product->id]) }}" class="link">出品内容の編集</a>
                <form action="{{route('deleteList',$product->id) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method("DELETE")
                    <button type="submit" class="link" onclick="return confirm('本当に削除しますか?');">削除</button>
                </form>
            @else
                商品が見つかりません
            @endif
</div>
<div class=''>
        <a href="{{ route('products_mypage')}}" class="link">戻る</a>
</div>
@endsection