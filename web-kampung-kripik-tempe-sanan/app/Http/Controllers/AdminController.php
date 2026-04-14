<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    // DASHBOARD 
    public function dashboard() {
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_price');
        $totalProducts = Product::count();
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalOrders', 'totalRevenue', 'totalProducts', 'recentOrders'));
    }

    //  MANAJEMEN PRODUK (CRUD) 
    public function products() {
        $products = Product::with('brand')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function productCreate() {
        $brands = Brand::all();
        return view('admin.products.create', compact('brands'));
    }

    public function productStore(Request $request) {
        $request->validate([
            'name' => 'required', 'brand_id' => 'required', 'price' => 'required|numeric',
            'variant' => 'required', 'image_url' => 'required|image|max:2048'
        ]);

        $data = $request->all();
        if ($request->hasFile('image_url')) {
            $file = $request->file('image_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/images'), $filename);
            $data['image_url'] = $filename;
        }

        Product::create($data);
        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambah!');
    }

    public function productEdit($id) {
        $product = Product::find($id);
        $brands = Brand::all();
        return view('admin.products.edit', compact('product', 'brands'));
    }

    public function productUpdate(Request $request, $id) {
        $product = Product::find($id);
        $data = $request->all();

        if ($request->hasFile('image_url')) {
            
            if(File::exists(public_path('assets/images/'.$product->image_url))) {
                File::delete(public_path('assets/images/'.$product->image_url));
            }
            $file = $request->file('image_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/images'), $filename);
            $data['image_url'] = $filename;
        } else {
            unset($data['image_url']);
        }

        $product->update($data);
        return redirect()->route('admin.products')->with('success', 'Produk berhasil diupdate!');
    }

    public function productDestroy($id) {
        $product = Product::find($id);
        if(File::exists(public_path('assets/images/'.$product->image_url))) {
            File::delete(public_path('assets/images/'.$product->image_url));
        }
        $product->delete();
        return redirect()->back()->with('success', 'Produk dihapus!');
    }

    // --- MANAJEMEN PESANAN ---
    public function orders() {
        $orders = Order::with(['user', 'items.product', 'shippingDetail'])->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $id) {
        $order = Order::find($id);
        $order->status = $request->status;
        $order->save();
        return redirect()->back()->with('success', 'Status pesanan diubah!');
    }
}