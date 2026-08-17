@extends('products_app')

@section('title','アカウント編集')

@section('content')
<div class=''>
    <form method='POST' action="{{ route('products_confirm_account') }}">
        @csrf
        <div class="">
            <label for="name">ユーザー名</label><br>
            <input type="text" name="name" id="name" class="textbox">
        </div>
        <div class="">
            <label for="email">メールアドレス</label><br>
            <input type="email" name="email" id="eamil" class="textbox">
        </div>
        <div class="">
            <label for="name_kanji">名前（漢字）</label><br>
            <input type="text" name="name_kanji" id="name_kanji" class="textbox">
        </div>
        <div class="">
            <label for="name_kana">名前（カナ）</label><br>
            <input type="text" name="name_kana" id="name_kana" class="textbox">
        </div>
        <button type='submit' class='link'>変更を確定する</button>
    </form>
    <a href="{{ route('products_mypage') }}" class="link">戻る</a>
</div>
@endsection