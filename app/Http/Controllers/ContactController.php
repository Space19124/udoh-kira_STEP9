<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use app\Http\Requests\ContactRequest;
use illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('contact');
    }

    //問い合わせフォームの内容を送信
    public function submitForm(ContactRequest $request)
    {
        $data = $request->validated();
        try {
            //管理者にメールを送信
            Mail::to(env('ADMIN_EMAIL'))->send(new ContactMail($data));  
        } catch (\Exception $e) {
            //送信失敗時のエラーハンドリング
            \Log::error('メール送信エラー:',$e->getMessage());
            return back()->with('error','メール送信に失敗しました。後でもう一度お試しください。');
        }
        //一覧画面にリダイレクトし、成功メッセージを表示する
        return redirect()->route('index')
            ->with('success','お問い合わせが送信されました！');
    }     
}

