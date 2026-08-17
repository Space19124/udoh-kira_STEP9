@extends('app')

@section('title','新規投稿')

@section('content')
<div class="container">
        <form action="{{ route('store')}}" method="POST" enctype='multipart/form-data'><!-- postメゾットでデータの送信を行う
            enctype フォームデータがどのようにエンコードされて送信されるかの定義
            multipart/form-data:フォームが複数の場合からなることを意味し、それぞれが異なる種類のデータを含むことができる　ファイルデータとテキストを一緒に送信するときに使用される-->
            @csrf <!-- クロス・サイド・リクエスト・フォージュリからアプリケーションを簡単に守る　必ず書かないと送信時にエラーが起きてしまう-->
            <div class='form-group'>
                <label for='title'>タイトル</label>
                <input type='text'name='title'id='title'class='form-control'> 
            </div>
            <div class='form-group'>
                <label for='content'>内容</label>
                <textarea name='content' id='content'class='form-control'></textarea>
            </div>
            <div class='form-group'>
                <label for='image'>画像</label>
                <input type='file'name='image'id='image'class='form-control'>
            </div>
            <button type="submit"class='btn btn-primary'>投稿</button>
        </form>
</div>
@endsection