<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Order;          
use App\Models\OrderItem;       
use App\Models\ShippingDetail;  
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;  
use Illuminate\Support\Facades\Storage;

class LandingController extends Controller
{
    public function welcome() { return view('welcome'); }
    
    public function index() {
        $brands = Brand::all();
        return view('home', compact('brands'));
    }



    public function rohani() {
        session()->put('back_url', url()->current());
        $brand = Brand::where('name', 'LIKE', '%Rohani%')->first();

        $products = Product::where('brand_id', $brand->id)
                           ->whereNotIn('variant', ['Keju', 'Sapi Panggang', 'Rumput Laut']) 
                           ->get();
        return view('brands.rohani', compact('brand', 'products'));
    }

    public function sariRasa() {
        session()->put('back_url', url()->current());
        $brand = Brand::where('name', 'LIKE', '%Sari Rasa%')->first();
        $products = Product::where('brand_id', $brand->id)
                           ->whereNotIn('variant', ['Keju', 'Barbeque']) 
                           ->get();
        return view('brands.sarirasa', compact('brand', 'products'));
    }

    public function rudi() {
        session()->put('back_url', url()->current());
        $brand = Brand::where('name', 'LIKE', '%Rudi%')->first();
        $products = Product::where('brand_id', $brand->id)
                           ->whereNotIn('variant', ['Barbeque', 'Sambel Setan']) 
                           ->get();
        return view('brands.rudi', compact('brand', 'products'));
    }

    public function sinarMakmur() {
        session()->put('back_url', url()->current());
        $brand = Brand::where('name', 'LIKE', '%Sinar%')->first();
        $products = Product::where('brand_id', $brand->id)
                           ->whereNotIn('variant', ['Balado', 'Barbeque', 'Jeruk Purut']) 
                           ->get();
        return view('brands.sinarmakmur', compact('brand', 'products'));
    }

    public function sananChoir() {
        session()->put('back_url', url()->current());
        $brand = Brand::where('name', 'LIKE', '%Choir%')->first();
        $products = Product::where('brand_id', $brand->id)
                           ->whereNotIn('variant', ['Pedas Manis', 'Barbeque']) 
                           ->get();
        return view('brands.sananchoir', compact('brand', 'products'));
    }

    public function deny() {
        session()->put('back_url', url()->current());
        $brand = Brand::where('name', 'LIKE', '%Deny%')->orWhere('name', 'LIKE', '%Denny%')->first();
        $products = Product::where('brand_id', $brand->id)
                           ->whereNotIn('variant', ['Balado', 'Barbeque']) 
                           ->get();
        return view('brands.deny', compact('brand', 'products'));
    }



    public function bestsellerRohani() {
        $brand = Brand::find(1); 
        $products = Product::where('brand_id', 1)->whereIn('variant', ['Original', 'Balado', 'Barbeque'])->get();
        return view('brands.bestseller_rohani', compact('brand', 'products'));
    }

    public function promoRohani() {
        $brand = Brand::find(1); 
        $products = Product::where('brand_id', 1)->whereIn('variant', ['Sapi Panggang', 'Keju', 'Rumput Laut'])->get();
        return view('brands.promo_rohani', compact('brand', 'products'));
    }

    public function bestsellerSariRasa() {
        $brand = Brand::find(2);
        $products = Product::where('brand_id', 2)->whereIn('variant', ['Original', 'Pizza', 'Balado'])->get();
        return view('brands.bestseller_sarirasa', compact('brand', 'products'));
    }

    public function promoSariRasa() {
        $brand = Brand::find(2);
        $products = Product::where('brand_id', 2)->whereIn('variant', ['Keju', 'Barbeque', 'Jagung Manis'])->get();
        return view('brands.promo_sarirasa', compact('brand', 'products'));
    }

    public function bestsellerRudi() {
        $brand = Brand::find(3);
        $products = Product::where('brand_id', 3)->whereIn('variant', ['Original', 'Balado', 'Jagung Manis'])->get();
        return view('brands.bestseller_rudi', compact('brand', 'products'));
    }

    public function promoRudi() {
        $brand = Brand::find(3);
        $products = Product::where('brand_id', 3)->whereIn('variant', ['Sambel Setan', 'Barbeque'])->get();
        return view('brands.promo_rudi', compact('brand', 'products'));
    }

    public function bestsellerSinarMakmur() {
        $brand = Brand::find(4); 
        $products = Product::where('brand_id', 4)->take(3)->get();
        return view('brands.bestseller_sinarmakmur', compact('brand', 'products'));
    }

    public function promoSinarMakmur() {
        $brand = Brand::find(4);
        $products = Product::where('brand_id', 4)->whereIn('variant', ['Jeruk Purut', 'Balado', 'Barbeque'])->get();
        return view('brands.promo_sinarmakmur', compact('brand', 'products'));
    }

    public function bestsellerSananChoir() {
        $brand = Brand::find(5);
        $products = Product::where('brand_id', 5)->whereIn('variant', ['Original', 'Balado', 'Jagung Bakar'])->take(3)->get();
        return view('brands.bestseller_sananchoir', compact('brand', 'products'));
    }

    public function promoSananChoir() {
        $brand = Brand::find(5);
        $products = Product::where('brand_id', 5)->whereIn('variant', ['Barbeque', 'Pedas Manis'])->get();
        return view('brands.promo_sananchoir', compact('brand', 'products'));
    }

    public function bestsellerDeny() {
        $brand = Brand::find(6);
        $products = Product::where('brand_id', 6)->whereIn('variant', ['Original', 'Ayam Bawang', 'Keju'])->take(3)->get();
        return view('brands.bestseller_deny', compact('brand', 'products'));
    }

    public function promoDeny() {
        $brand = Brand::find(6);
        $products = Product::where('brand_id', 6)->whereIn('variant', ['Barbeque', 'Balado'])->get();
        return view('brands.promo_deny', compact('brand', 'products'));
    }



    public function addToCart(Request $request, $id) { 
        $product = Product::find($id);
        if(!$product) return response()->json(['status' => 'error']);

        $cart = session()->get('cart', []);

        $price = $request->price ? $request->price : $product->price;

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
            
            if($request->price) {
                $cart[$id]['price'] = $request->price;
            }
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $price,
                "image" => $product->image_url,
                "variant" => $product->variant
            ];
        }
        
        session()->put('cart', $cart);
        session()->save(); 
        
        return response()->json(['status' => 'success']);
    }

    public function updateCart(Request $request) {
        if($request->id && $request->change) {
            $cart = session()->get('cart');
            $id = $request->id;

            if(isset($cart[$id])) {
                $cart[$id]['quantity'] += $request->change;
                $itemSubtotal = $cart[$id]['price'] * $cart[$id]['quantity'];

                if ($cart[$id]['quantity'] <= 0) {
                    unset($cart[$id]);
                    session()->put('cart', $cart);
                    
                    $newTotal = 0;
                    foreach($cart as $details) { $newTotal += $details['price'] * $details['quantity']; }

                    return response()->json([
                        'status' => 'removed',
                        'grand_total' => number_format($newTotal, 0, ',', '.')
                    ]);
                }

                session()->put('cart', $cart);
                $newTotal = 0;
                foreach($cart as $details) { $newTotal += $details['price'] * $details['quantity']; }

                return response()->json([
                    'status' => 'success',
                    'new_quantity' => $cart[$id]['quantity'],
                    'item_subtotal' => 'Rp. ' . number_format($itemSubtotal, 0, ',', '.'),
                    'grand_total' => 'Rp. ' . number_format($newTotal, 0, ',', '.')
                ]);
            }
        }
    }

    public function removeCart(Request $request) {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Produk dihapus!');
        }
    }



    public function checkout() {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }
        return view('checkout', compact('cart', 'total'));
    }

    public function processCheckout(Request $request) {
        
        // 1. Validasi Input
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'province' => 'required',
            'zip_code' => 'required',
            'email' => 'required|email',
            'payment_method' => 'required',
        ]);

        $cart = session()->get('cart');
        if(!$cart) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        // 2. Hitung Total
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        // 3. Mulai Transaksi Database
        DB::beginTransaction();

        try {
            // A. Simpan Order
            $order = Order::create([
                'user_id' => auth()->id() ?? null, 
                'total_price' => $total,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'bank_type' => ($request->payment_method == 'Transfer Bank') ? ($request->bank_type ?? 'BCA') : null,
            ]);

            // B. Simpan Detail Pengiriman
            ShippingDetail::create([
                'order_id' => $order->id,
                'name' => $request->name,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'province' => $request->province,
                'zip_code' => $request->zip_code,
                'email' => $request->email,
            ]);

            // C. Simpan Item Produk
            foreach($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                ]);
            }

        
            DB::commit();

            // 4. Redirect
            
            // Jika Transfer Bank
            if ($request->payment_method == 'Transfer Bank') {
                $bankType = $request->bank_type ?? 'BCA'; 
                session()->put('bank_type', $bankType);
                
                
                session()->put('payment_deadline', now()->addHours(24));

                session()->forget('cart'); 
                return redirect()->route('payment.pending');
            }

            // Jika COD
            session()->forget('cart');
            return redirect()->route('payment.success');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }

    // HALAMAN PENDING (KUNING)
    public function paymentPending() {
        $bankType = session('bank_type', 'BCA'); 
        $deadline = session('payment_deadline', now()->addHours(24));
        return view('payment_pending', compact('bankType', 'deadline'));
    }

    // HALAMAN SUKSES (HIJAU)
    public function paymentSuccess() {
        return view('payment_success');
    }


    // HALAMAN PESANAN SAYA
    public function myOrders(Request $request) {
        
        
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk melihat pesanan.');
        }

        
        $status = $request->query('status', 'pending'); 

        $orders = Order::where('user_id', auth()->id())
                       ->where('status', $status)
                       ->with('items.product') 
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('orders.index', compact('orders', 'status'));
    }

    public function about() {
        return view('about'); 
    }
    

    // HALAMAN PROFIL
    public function profile() {
       
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = auth()->user();
        return view('profile', compact('user'));
    }

    public function updateProfile(Request $request) {
        $user = auth()->user(); 

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|numeric', 
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone; 

        if ($request->hasFile('avatar')) {
           
            if ($user->avatar) {
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        return redirect()->back()->with('success', 'Biodata berhasil diperbarui!');
    }

    
} 

