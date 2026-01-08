<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Category;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::orderByRaw("status='selesai', created_at DESC")
            ->when($request->search, function ($q) use ($request) {
                $q->where('customer_name', 'like', '%'.$request->search.'%');
            })
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.orders.create', compact('categories'));
    }

public function store(Request $request)
{
    $request->validate([
        'customer_name' => 'required',
        'whatsapp'      => 'required',
        'category_id'   => 'required|exists:categories,id',
        'qty'           => 'required|numeric|min:1',
        'total_price'   => 'required|numeric|min:0',
    ]);

    $order = Order::create([
        'customer_name' => $request->customer_name,
        'whatsapp'      => $request->whatsapp,
        'status'        => 'menunggu',
        'total_price'   => $request->total_price,
    ]);

    $category = Category::findOrFail($request->category_id);

    OrderDetail::create([
        'order_id'    => $order->id,
        'category_id' => $category->id,
        'qty'         => $request->qty,
        'price'       => $category->price,
        'subtotal'    => $request->total_price,
    ]);

    // 📱 LINK WA
    $message = "Halo {$order->customer_name},\n\n"
        . "Pesanan laundry Anda sudah kami terima 😊\n\n"
        . "Kode Pesanan : LDR-{$order->id}\n"
        . "Total : Rp " . number_format($order->total_price) . "\n\n"
        . "Terima kasih,\nSmartWash";

    return redirect()
        ->route('admin.orders.index')
        ->with('success', 'Pesanan berhasil ditambahkan')
        ->with('wa_link', waLink($order->whatsapp, $message));
}


   public function updateStatus($id, $status)
{
    $order = Order::findOrFail($id);

    // ✅ UPDATE DULU
    $order->status = $status;
    $order->save();

    if ($status === 'selesai') {
        $message = "Halo {$order->customer_name},\n\n"
            . "Pesanan laundry Anda dengan kode:\n"
            . "LDR-{$order->id}\n\n"
            . "Sudah SELESAI dan siap diambil 🎉\n\n"
            . "Terima kasih,\nSmartWash";

        return redirect()
            ->route('admin.orders.index')
            ->with('wa_link', waLink($order->whatsapp, $message));
    }

    return back()->with('success', 'Status diperbarui');
}


}
