<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{   //コンストラクタ
    public function __construct(
        private Blog $blog = new Blog,
    ){}

    //マイページ画面表示
    public function mypage()
    {
        //ログインユーザーIDを取得
        $user_id = Auth()->id();
        //モデルで自身のブログを取得する
        $blogs = $this->blog->getOwnBlog($user_id);
        //viewにデータを渡す
        return view('mypage',compact('blogs'));
    }

    public function showBlog()
        {   //ログインユーザーIDを取得
            $user_id = Auth()->id();
            //ログインユーザー以外のブログを取得し、ユーザー情報を一緒に取得
            $blogs = $this->blog->getOtherBlog($user_id);
            //viewにデータを渡す
            return view('index',compact('blogs'));
        }

    //新規登録画面の表示
    public function create()
    {
        return view('create');
    }

    //投稿データの保存 
    public function store(Request $request)
    {
        //バリデーション ユーザーから入力されたデータが期待されたルールや形式に従っているかどうかを検証するプロセス
            $validateData = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',//必須ではないのでnullableで設定、image:画像のみ、mimes:ファイルの拡張子の制限、max:ファイルサイズの制限
        ]);

        //画像ファイルの処理
        if ($request->hasFile('image')){//hasFile()で画像ファイルの有無を確認
            $imagePath = $request->file('image')->store('image','public');//ある場合file()でファイルの取得
            $validateData['image'] = $imagePath;
        }

        $validateData['user_id'] = auth()->id();

        //投稿データの保存 入力された情報をDBに保存する処理
        Blog::create($validateData);

        //リダイレクト 問題なく投稿完了したら、一覧画面に戻るようにして、メッセージを表示する
        return redirect()->route('index')->with('success','ブログが投稿されました');
    }
        //詳細画面を表示
        public function show($id)//引数に＄idに設定　blogsテーブルのid
        {
            //$blog = Blog::findOrFail($id);
            //データベースから特定のデータの取得を試みるが、該当するデータがない場合は自動的に例外を投げる
            $blog = Blog::with('user')->findOrFail($id);
            return view('detail',compact('blog'));
        }
        
        //更新画面の表示
        public function edit($id){
            $blog = Blog::findOrFail($id);
            return view('edit',compact('blog'));
        }

        //更新処理
        public function update(Request $request, $id){
        $request->validate([
            'title' =>'required|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $blog = Blog::findOrFail($id);
        $blog->title = $request->input('title');//blogsのtitleカラムの設定
        $blog->content = $request->input('content');//同様、フォームから送信された値の取得

        //画像がアップロードされた場合
        if ($request->hasFile('image')){
            //既存の画像の削除
            if($blog->image){
                Storage::delete('public/' . $blog->image);
            }

            //画像の保存
            $imagePath = $request->file('image')->store('image', 'public');
            $blog->image = $imagePath;
        }

        $blog->save();

        return redirect()->route('detail',$id)
            ->with('success','記事の更新されました');
    }

    public function search(Request $request)
    {
        $query = Blog::query();//クエリービルダーを初期化
        //タイトルの入力欄に入力された値を変数に代入
        $titleSearch = $request->input('title');
        //日付の入力欄に入力された値を変数に代入
        $dataSearch = $request->input('created_at');

        //検索するタイトルキーワードが入力された場合
        if ($request -> filled('title')){
            //部分一致条件追加して検索
            $query -> where('title','like','%'. $titleSearch .'%');
        }

        //検索する日付が入力された場合
        if ($request->filled('created_at')){
            //一致条件を追加して検索
            $query->whereDate('created_at',$dateSearch);
        }
        $blogs = $query->get();
        return view('index',compact('blogs'));
    }

    public function destroy($id){
        $blog = Blog::findOrFail($id);
        $blog -> delete();

        return redirect()->route('index')
            ->with('success','記事が削除されました');
    }
}
