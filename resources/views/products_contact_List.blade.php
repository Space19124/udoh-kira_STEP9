@extends('products_app')

@section('title','問い合わせ一覧')

@section('content')
<div class="">
    <p>新しいお問い合わせがありました。</p>
    <ul>
        <li>お名前: {{ $data['name'] ?? '未入力' }}</li>
        <li>内容: {{ $data['message'] ?? '未入力' }}</li>
    </ul>
</div>
@endsection