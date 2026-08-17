@extends('products_app')

@section('title','問い合わせフォーム')

@section('content')
<div class=''>
    @if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach( $errors->all() as $message)
            <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
    @endif

        <form method='POST' action="{{route('products_finish')}}">
            @csrf
            <div class="">
                <label for="name">名前</label><br>
                <input type="text" id="name" name="name" class="textbox">
            </div>
            <div class="">
                <label for="email">メールアドレス</label><br>
                <input type="email" id="email" name="email" class="textbox">
            </div>
            <div class="">
                <label for="content">お問い合わせ内容</label><br>
                <textarea id="content" name="content" cols="40" rows="4" class="textbox"></textarea>
            </div>
            <button type='submit' class='link'>お問い合わせを確定する</button>
        </form>
        <div class="">
            <a href="{{ route('products') }}" class="link">戻る</a>
        </div>
</div>
@endsection