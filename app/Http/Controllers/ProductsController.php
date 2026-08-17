<?php

namespace App\Http\Controllers;

use App\Models\Product; // モデルのuse宣言を追加（環境に合わせてパスを確認してください）
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductContactRequest;
use Illuminate\Support\Facades\Mail;   
use App\Mail\ContactMail;  
use App\Http\Requests\UserRequest; 
use App\Models\User;
use App\Models\Product_Like;

class ProductsController extends Controller
{
    public function purchase(Request $request)
        {//リクエストから必要なデータを取得
         $product_id = $request->input('product_id');
         $quantity = $request->input('quantity');
         //product_idをもとに購入された商品情報を取得
         $product = Product::find($product_id);

         //購入個数が在庫を上回る場合、処理終了
         if ($product->stock < $quantity){
            return response()->json(['message'=>'在庫が不足しています。'],400);
         }
         //トランスアクション開始
         DB::beginTransaction();
         try{
            //購入情報を注文テーブルに追加
            $sale = Sale::create([
                'user_id'=>Auth::id(),
                'product_id'=>$product_id,
                'quantity'=>$quantity,
            ]);
            // 商品の在庫を購入個数分減らす。
            $product->decrement('stock',$quantity);
            //DB更新処理実行
            DB::commit();
        }catch(\Exception $e) {
            DB::rollBack();
            // 画面に本当のエラー原因（$e->getMessage()）をそのまま返却する
            return response()->json(['message' => $e->getMessage()], 500); 
        }
        
            //try内処理が成功した場合、成功メッセージを返却
            return response()->json(['message'=>'購入が完了しました。','order'=>$sale],201);
        } 
    

        //ログインの後products.blade.phpを表示
        public function showList()
        {
            $user_id = Auth::id();

            $productModel = new Product();

            $products = $productModel->getOtherProduct($user_id);

            return view('products',compact('products'));
        }

        public function search(\Illuminate\Http\Request $request){

            $query = Product::where('user_id', '!=', Auth::id());
            
            $nameSearch = $request->input('name');

            $minPrice = $request->input('min-price');

            $maxPrice = $request->input('max-price');

            if($request -> filled('name')){
                $query->where('name','like','%'. $nameSearch . '%');
            }

            $query ->when($minPrice && $maxPrice ,function($q) use($minPrice , $maxPrice){
                return $q -> whereBetween('price',[$minPrice,$maxPrice]);
            });

            $query->when($minPrice && !$maxPrice, function($q) use($minPrice){
                return $q -> where('price', '>=' ,$minPrice);
            });

            $query->when(!$minPrice && $maxPrice, function($q) use($maxPrice){
                return $q -> where('price', '<=' ,$maxPrice);
            });

            $products = $query->get();
            return view('products',compact('products'));

        }

        public function showDetail($id)
        {
            $user_id = Auth::id();

            $product = Product::findOrFail($id);

            return view('products_detail',compact('product'));
        }

        public function checkSale($id){
            $user_id = Auth::id();

            $product = Product::findOrFail($id);

            return view('products_sale',compact('product'));
        }

        public function confirmSale(Request $request)
        {
            $product_id = $request->input('product_id');
            $quantity = $request->input('quantity');

            $product = Product::find($product_id);

            if($product->stock < $quantity){
                return response()->json(['message'=>'在庫が不足しています。'],400);
            }

            DB::beginTransaction();
            try{
                $sale = Sale::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product_id,
                    'quantity' => $quantity,
                ]);

                $product -> decrement('stock',$quantity);

                DB::commit();
            }catch(\Exception $e) {
                DB::rollBack();
                return response()->json(['message'=> $e->getMessage()],500);
            }
            
            return redirect('/products')->with('success',"購入が完了しました");
        }

        public function showContact(){
            $user_id = Auth::id();
            return view('products_contact');
        }

        public function confirmContact(ProductContactRequest $request){
            $data = $request->validated();
            try{
            
                Mail::to(env('ADMIN_EMAIL'))->send(new ContactMail($data));
            }catch(\Exception $e){

                dd($e->getMessage(), $e->getTraceAsString());

                \Log::error('メール送信エラー',['error' => $e -> getMessage()]);
                return back()->with('error','メール送信に失敗しました。');
            }
            return redirect()->route('products')
                ->with('success','お問い合わせが送信されました。');
        }

        public function showMypage(){
            $user_id = Auth::id();

            $productModel = new Product();

            $products = $productModel->getOwnProduct($user_id);

            $saleModel = new Sale();

            $sales = $saleModel->getOwnSale($user_id);

            return view('products_mypage',compact('products','sales'));
        }

        public function editAccount(){
            $user_id = Auth::id();
            return view('products_account_edit');
        }

        public function confirmAccount(UserRequest $request){
            $validateData = $request -> validated();

            $user = User::findOrFail(auth()->id());
            $user -> name = $request->input('name');
            $user -> email = $request ->input('email');
            $user -> name_kanji = $request ->input('name_kanji');
            $user -> name_kana = $request ->input('name_kana');

            $user->save();

            return redirect()->route('products_mypage')
            ->with('success','アカウント更新が完了しました。');
        }

        public function putUpForSale(){
            $user_id = Auth::id();
            return view('products_record');
        }

        public function confirmList(ProductRequest $request){
            $validateData = $request->validated();
    
               if ($request->hasFile('image')){
                $imagePath = $request->file('image')->store('products','public');
                $validateData['image'] = $imagePath;
               }
    
               $validateData['user_id'] = Auth::id();
    
               Product::create($validateData);

               return redirect()->route('products_mypage');
        }

        public function detailList($id){
            $user_id = Auth::id();

            $product = Product::FindOrFail($id);

            return view('products_recorded',compact("product"));
        }

        public function editList($id){
            $user_id = Auth::id();

            $product = Product::findOrFail($id);

            return view('products_recorded_detail',compact('product'));
        }

        public function confirmEditList(Request $request){
            $request->validate([
                'id' => 'required',
                'name'=>'required|max:255',
                'image'=>'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'price'=>'required|max:255',
                'stock'=>'required|max:255',
                'content'=>'required'
            ]);

            $product = Product::findOrFail($request->input('id'));

            $product->name =  $request->input('name');
            $product->price = $request->input('price');
            $product->stock = $request->input('stock');
            $product->content = $request->input('content');

            if($request->hasFile('image')){
                if($product->image){
                    \Storage::delete('public/'.$product->image);
                }

                $imagePath = $request->file('image')->store('products','public');
                $product->image = $imagePath;
            }
 

            $product->save();

            return redirect('/products/list/detail')
            ->with('success',"{$product->name}の出品内容の変更が完了しました");
        }

        public function likeProduct(Request $request,$id)
        {
            $user = Auth::user();

            $product = Product::findOrFail($id);

            if (!$product->likeBy($user)) {
                Product_Like::create([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                ]);
            }

            return response()->json([
                'like_count' => $product->likes()->count(),
            ]);
        }

        public function unlikeProduct(Request $request ,$id)
        {
            $user = Auth::user();

            $product = Product::findOrFail($id);

            if($product->likeBy($user)) {
                Product_Like::where('product_id',$product->id)
                            ->where('user_id',$user->id)
                            ->delete();
            }

            return response()->json([
                'like_count' => $product->likes()->count(),
            ]);
        }

        public function deleteList($id){
            $product = Product::findOrFail($id);
            $product -> delete();

            return redirect()->route('products_mypage')
                ->with('success','出品情報を削除しました。');
        }
}
