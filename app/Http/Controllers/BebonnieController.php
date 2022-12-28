<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Cms;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\User;
use App\Models\UserFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use DB;
use Illuminate\Support\Facades\View;

class BebonnieController extends Controller
{
    public $data = [];
    public $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->data['category'] = Category::where('status', '1')->get();
    }

    public function index()
    {
        $this->data['banners'] = Banner::where('status', '1')->get();

        $this->data['featureProducts'] = Product::with(['getCategory'])
            ->where('is_featured', 1)
            ->where('status', '1')
            ->inRandomOrder()
            ->take(8)
            ->get();

        $this->data['categoryList'] = Category::with(['getProductList' => function ($q) {
            $q->where('products.status', '1')
                ->orderBy('id', 'desc')
                ->take(4);
        }])
            ->where('status', '1')
            // ->has('getProductList', '>', 1)
            ->whereHas('getProductList')
            ->get();

        return view('bebonnie.index', $this->data);
    }


    public function product($catName = null)
    {

        $category_id = decodeC($this->request->input('c'));
        $this->data['categoryInfo'] = Category::findOrFail($category_id);
        $this->data['categoryList'] = Category::with(['getProductList' => function ($q) {
            $q->where('products.status', '1');
        }])->where('status', '1')->get();

        $productList = Product::where('category_id',  $category_id)->where('status', '1');
        if ($this->request->has('sort')) {
            $sort = $this->request->input('sort');
            if ($sort != '') {
                if ($sort == 'featured') {
                    $productList->where('is_featured', true);
                } elseif ($sort == 'name_asc') {
                    $productList->orderBy('title', 'asc');
                } elseif ($sort == 'name_desc') {
                    $productList->orderBy('title', 'desc');
                } elseif ($sort == 'price_asc') {
                    $productList->orderBy('price', 'asc');
                } elseif ($sort == 'price_desc') {
                    $productList->orderBy('price', 'desc');
                }
            }
        }
        if ($this->request->has('price_range_min') && $this->request->has('price_range_max')) {
            $price_range_min = $this->request->input('price_range_min');
            $price_range_max = $this->request->input('price_range_max');
            if ($price_range_min != '' && $price_range_max != '') {
                $productList->whereBetween('price', [$price_range_min,  $price_range_max]);
            }
        }



        $productList = $productList->get();
        $this->data['productList'] = $productList;
        $this->request->session()->put('activeMenu', $catName);

        $this->data['min_price'] = Product::where('category_id',  $category_id)->where('status', '1')->min('price');
        $this->data['max_price'] = Product::where('category_id',  $category_id)->where('status', '1')->max('price');


        return view('bebonnie.product_list', $this->data);
    }



    public function productDetail($prodName = null)
    {
        $product_id = decodeC($this->request->input('p'));
        $this->data['productInfo'] = Product::with(['getCategory'])->findOrFail($product_id);
        $this->data['featureProducts'] = Product::with(['getCategory'])
            ->where('category_id', $this->data['productInfo']->category_id)
            ->where('is_featured', 1)
            ->inRandomOrder()
            ->take(5)
            ->get();

        return view('bebonnie.product_details', $this->data);
    }



    public function productAutoSearch()
    {
        $term = $this->request->input('term');
        $productList = DB::table('products')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('products.title', 'LIKE', '%' . $term . '%')
            ->orWhere('categories.title', 'LIKE', '%' . $term . '%')
            ->orWhere('categories.heading', 'LIKE', '%' . $term . '%')
            ->where('products.status', '1')
            ->select('products.id as id', 'products.title as label', 'products.title as value')
            ->get()->toArray();
        return response()->json($productList);
    }




    public function productSearchList($catName = null)
    {
        $product_name = $this->request->input('p');
        $this->data['title'] =  $product_name;
        $this->data['categoryList'] = Category::with(['getProductList' => function ($q) {
            $q->where('products.status', '1');
        }])->where('status', '1')->get();

        $productList = Product::where('products.title', 'LIKE', '%' . $product_name . '%')->where('status', '1');
        if ($this->request->has('sort')) {
            $sort = $this->request->input('sort');
            if ($sort != '') {
                if ($sort == 'featured') {
                    $productList->where('is_featured', true);
                } elseif ($sort == 'name_asc') {
                    $productList->orderBy('title', 'asc');
                } elseif ($sort == 'name_desc') {
                    $productList->orderBy('title', 'desc');
                } elseif ($sort == 'price_asc') {
                    $productList->orderBy('price', 'asc');
                } elseif ($sort == 'price_desc') {
                    $productList->orderBy('price', 'desc');
                }
            }
        }
        if ($this->request->has('price_range_min') && $this->request->has('price_range_max')) {
            $price_range_min = $this->request->input('price_range_min');
            $price_range_max = $this->request->input('price_range_max');
            if ($price_range_min != '' && $price_range_max != '') {
                $productList->whereBetween('price', [$price_range_min,  $price_range_max]);
            }
        }



        $productList = $productList->get();
        $this->data['productList'] = $productList;
        $this->request->session()->forget('activeMenu');

        $this->data['min_price'] = Product::where('products.title', 'LIKE', '%' . $product_name . '%')->where('status', '1')->min('price');
        $this->data['max_price'] = Product::where('products.title', 'LIKE', '%' . $product_name . '%')->where('status', '1')->max('price');


        return view('bebonnie.product_search_list', $this->data);
    }





    public function addToCart()
    {
        $prodId = decodeC($this->request->input('p'));
        $qnt = $this->request->input('qnt');

        if (Auth()->check()) {

            /***:- delete temp user id after user login -:***/
            if ($this->request->session()->has('temp_user_id')) {
                $temp_user_id = $this->request->session()->get('temp_user_id');
                Cart::where('temp_user_id', $temp_user_id)->update([
                    'user_id' => Auth()->user()->id
                ]);

                $this->request->session()->forget('temp_user_id');
            }


            Cart::updateOrCreate([
                'user_id' => Auth()->user()->id,
                'product_id' => $prodId
            ], [
                'user_id' => Auth()->user()->id,
                'product_id' => $prodId,
                'qnt' => $qnt
            ]);
        } else {

            /***:- set temp guest user id for add to cart -:***/
            $temp_user_id = 0;
            if ($this->request->session()->has('temp_user_id')) {
                $temp_user_id = $this->request->session()->get('temp_user_id');
            } else {
                $temp_user_id = generateInvoiceNumber(rand(10, 100));
                $this->request->session()->put('temp_user_id', $temp_user_id);
                $temp_user_id = $this->request->session()->get('temp_user_id');
            }

            Cart::updateOrCreate([
                'temp_user_id' => $temp_user_id,
                'product_id' => $prodId
            ], [
                'temp_user_id' => $temp_user_id,
                'product_id' => $prodId,
                'qnt' => $qnt
            ]);
        }
        return back();
    }


    public function cartList()
    {
        if (Auth()->check()) {
            $this->data['cartList'] = Cart::with(['getProductList'])
                ->where('user_id', Auth()->user()->id)
                ->get();
        } else {
            /***:- delete temp user id after user login -:***/
            if ($this->request->session()->has('temp_user_id')) {
                $temp_user_id = $this->request->session()->get('temp_user_id');
                $this->data['cartList'] = Cart::with(['getProductList'])
                    ->where('temp_user_id', $temp_user_id)
                    ->get();
            }
        }
        return view('bebonnie.cart_list', $this->data);
    }


    public function deleteCart($cartId)
    {
        $cartId = decodeC($cartId);
        $cart = Cart::findOrfail($cartId);
        $cart->delete();
        return back();
    }


    public function updateCart()
    {

        $cartId = $this->request->input('cartId');
        $cart = Cart::findOrfail($cartId);

        $cart->qnt  = $this->request->input('qnt');
        $cart->save();

        if (Auth()->check()) {
            $cartList = Cart::with(['getProductList'])
                ->where('user_id', Auth()->user()->id)
                ->get();
        } else {

            if ($this->request->session()->has('temp_user_id')) {
                $temp_user_id = $this->request->session()->get('temp_user_id');
                $cartList = Cart::with(['getProductList'])
                    ->where('temp_user_id', $temp_user_id)
                    ->get();
            }
        }

        $total = 0;
        foreach ($cartList as $key => $item) {
            $total += $item->qnt * $item->getProductList->price;
        }
        return response()->json([
            'status' => true,
            'msg' => 'cart updated successfully.',
            'total' => round($total, 2)
        ]);
    }




    public function order()
    {
        /***:- delete temp user id after user login -:***/
        if ($this->request->session()->has('temp_user_id')) {
            $temp_user_id = $this->request->session()->get('temp_user_id');
            Cart::where('temp_user_id', $temp_user_id)->update([
                'user_id' => Auth()->user()->id
            ]);

            $this->request->session()->forget('temp_user_id');
        }

        $cartList = Cart::with(['getProductList'])
            ->where('user_id', Auth()->user()->id)
            ->get();

        $total = 0;
        $transaction_id = generateInvoiceNumber(rand());

        /***:- create order -:***/
        $order = Order::create([
            'user_id' => Auth()->user()->id,
            'transaction_id' => $transaction_id,
            'status' => 5
        ]);

        /***:- insert order product -:***/
        foreach ($cartList as $key => $item) {
            $total += $item->qnt * $item->getProductList->price;

            OrderProduct::create([
                'order_id' => $order->id,
                'user_id' => Auth()->user()->id,
                'product_id' => $item->getProductList->id,
                'category_id' => $item->getProductList->category_id,
                'price' => $item->getProductList->price,
                'qnt' => $item->qnt,
                'sub_total' => $item->qnt * $item->getProductList->price
            ]);
        }

        /***:- update order total price -:***/
        Order::where([
            'user_id' => Auth()->user()->id,
            'transaction_id' => $transaction_id,
            'id' => $order->id
        ])->update([
            'total_price' => $total,
        ]);

        /***:- empty cart -:***/
        Cart::where('user_id', Auth()->user()->id)
            ->delete();
        $this->data['transaction_id'] = $transaction_id;
        return view('bebonnie.thank_you', $this->data);
    }


    public function orderSuccess()
    {
        $this->data['cartList'] = Cart::with(['getProductList'])
            ->where('user_id', Auth()->user()->id)
            ->get();
        return view('bebonnie.cart_list', $this->data);
    }


    public function login()
    {
        if ($this->request->isMethod('post')) {
            $this->validation('login');
            $credentials = $this->request->only('email', 'password');
            $credentials['status'] = 1;
            $remember_me = $this->request->has('remember') ? true : false;
            if (Auth::attempt($credentials, $remember_me)) {

                /***:- delete temp user id after user login -:***/
                if ($this->request->session()->has('temp_user_id')) {
                    $temp_user_id = $this->request->session()->get('temp_user_id');
                    Cart::where('temp_user_id', $temp_user_id)->update([
                        'user_id' => Auth()->user()->id
                    ]);

                    $this->request->session()->forget('temp_user_id');
                }


                return back();
                // return redirect()->route('dashboard');
            } else {
                return redirect()->route('login')->withInput()->with([
                    'color' => 'danger',
                    'msg' => 'You have entered invalid username or password.'
                ]);
            }
        }

        return view('bebonnie.login', $this->data);
    }


    public function register()
    {
        if ($this->request->isMethod('post')) {

            $this->validation('register');
            $user_data = $this->request->except('_token', '_method', 'cpassword', 'submit');
            $user_data['password'] = bcrypt($user_data['password']);
            $user_data['status'] = 1;
            $user = User::create($user_data);
            $user->assignRole('user');
            return back()->with('alt', [
                'type' => 'success',
                'title' => 'success',
                'msg' => 'Your Registration successfully.',
            ]);
        }
        return view('bebonnie.register', $this->data);
    }


    public function cmsPage($slug)
    {
        $this->data['cms'] = Cms::where('slug', $slug)->first();
        if (!$this->data['cms']) {
            View::share('category', $this->data['category']);
            return abort(404, 'Page not Found.');
        }
        return view('bebonnie.cms', $this->data);
    }


    public function logout()
    {
        Auth()->logout();
        $this->request->session()->forget('temp_user_id');
        $this->request->session()->flush();

        return back()->with('alt', [
            'type' => 'success',
            'title' => 'success',
            'msg' => 'Your have successfully logout.',
        ]);
    }


    public function validation($type, $id = '')
    {
        switch ($type) {
            case 'register':
                $rules = [
                    'first_name' => ['required'],
                    'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
                    'phone' => 'digits:10',
                    'password' => 'required|min:8',
                    'cpassword' => 'required|same:password'
                ];
                $message = [
                    'first_name.required' => 'Please enter the first name.',
                    'cpassword.same' => 'The confirm password must be same as password.',
                    'cpassword.required' => 'Please enter the confirm password.',
                ];
                break;

            case 'login':
                $rules = [
                    'email' => ['required', 'email', 'exists:users'],
                    'password' => 'required',
                ];
                $message = [];
                break;

            case 'changePassword':
                $rules = [
                    'current_pwd' => 'required',
                    'password' => 'required|min:8',
                    'cpassword' => 'required|same:password',
                ];
                $message = [
                    'current_pwd.required' => 'Please fill your current password.',
                    'password.required' => 'Please fill new password.',
                    'cpassword.required' => 'Please fill confirm password.',
                ];
                break;

            case 'updateProfile':
                $rules = [

                    'email' => ['required', 'email', Rule::unique('users')->ignore($id)],

                    'image' => 'mimes:jpeg,jpg,png|max:5048',
                ];
                $message = [
                    //
                ];
                break;

            default:
                # code...
                break;
        }

        Validator::make($this->request->all(), $rules, $message)->validate();
    }
}
