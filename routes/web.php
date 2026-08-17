<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SampleController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProductsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sample',[SampleController::class,'showSample']);
Route::get('/blog',[BlogController::class,'showBlog'])->name('index');

Route::get('/mypage',[BlogController::class,'mypage'])->name('mypage');

//新規登録画面表示
Route::get('/create',[BlogController::class,'create'])->name('create');
//新規登録処理
Route::post('/store',[BlogController::class,'store'])->name('store');

//詳細画面の表示
Route::get('/blog/{id}',[BlogController::class,'show'])->name('detail');

Route::get('/blog/{id}/edit',[BlogController::class,'edit'])->name('edit');

Route::put('/blog/{id}',[BlogController::class,'update'])->name('update');
//検索処理
Route::get('/search',[BlogController::class , 'search'])->name('search');
//削除機能
Route::delete('/blog/{id}',[BlogController::class,'destroy'])->name('destroy');
Auth::routes();

//いいね追加
Route::post('/blogs/{blog}/like',[LikeController::class,'likeBlog'])->middleware('auth');
//いいね削除
Route::delete('/blogs/{blog}/like',[LikeController::class,'unlikeBlog'])->middleware('auth');

use App\Http\Controllers\ContactController;

//お問い合わせフォーム画面
Route::get('/contact',[ContactController::class,'showForm'])->name('contact.form');

//お問い合わせフォーム送信
Route::post('/contact',[ContactController::class,'submitForm'])->name('contact.submit');


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


//テストECサイト

//一覧画面
Route::get('/products',[ProductsController::class,'showList'])->name('products');

//検索
Route::get('/products/search',[ProductsController::class,'search'])->name('products_search');

//いいね
Route::post('/products/detail/{id}',[ProductsController::class,'likeProduct']);

//いいね削除
Route::delete('/products/detail/{id}',[ProductsController::class,'unlikeProduct']);

//詳細画面
Route::get('/products/detail/{id}',[ProductsController::class,'showDetail'])->name('products_detail');

//購入画面
Route::post('/products/sale/{id}',[ProductsController::class,'checkSale'])->name('products_sale')->middleware('auth');;

//購入確定
Route::post('/products/confirm',[ProductsController::class,'confirmSale'])->name('products_confirm');

//お問い合わせに進む
Route::get('/products/contact',[ProductsController::class,'showContact'])->name('products_contact');

//お問い合わせ確定
Route::post('/products/contact/confirm',[ProductsController::class,'confirmContact'])->name('products_finish');

//マイページ
Route::get('/products/mypage/account',[ProductsController::class,'showMypage'])->name('products_mypage');

//アカウント編集
Route::get('/products/account_edit',[ProductsController::class,'editAccount'])->name('products_account_edit');

//アカウント編集を確定
Route::post('/products/mypage',[ProductsController::class,'confirmAccount'])->name('products_confirm_account');

//商品の新規登録（出品）
Route::get('/products/list',[ProductsController::class,'putUpForSale'])->name('products_List');

//出品を確定する
Route::post('/products/mypage/list/store',[ProductsController::class,'confirmList'])->name('products_confirm_list');

//出品詳細画面
Route::get('/products/list/detail/{id}',[ProductsController::class,'detailList'])->name('detailList');

//出品内容編集
Route::get('/products/list/detail/edit/{id}',[ProductsController::class,'editList'])->name('editList');

//出品内容編集確定
Route::post('/products/list/detail/edit/confirm',[ProductsController::class,'confirmEditList'])->name('confirmEditList');

//出品情報の削除
Route::delete('products/list/detail/delete/{id}',[ProductsController::class,'deleteList'])->name('deleteList');
