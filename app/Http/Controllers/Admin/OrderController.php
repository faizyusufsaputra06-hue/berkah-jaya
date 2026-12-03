<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $orders = Order::query()
            ->withCount('items')
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('kode_pesanan', 'like', "%{$q}%")
                  ->orWhere('nama_pembeli', 'like', "%{$q}%")
                  ->orWhere('telepon', 'like', "%{$q}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders'   => $orders,
            'q'        => $q,
            'status'   => $status,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Order $pesanan)
    {
        $pesanan->load('items');

        return view('admin.orders.show', [
            'order'    => $pesanan,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, Order $pesanan)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(Order::STATUSES))],
        ]);

        $newStatus = $data['status'];

        DB::transaction(function () use ($pesanan, $newStatus) {
            $order = Order::with('items')->lockForUpdate()->findOrFail($pesanan->id);
            $oldStatus = $order->status;

            if ($oldStatus === $newStatus) {
                return;
            }

            // Kembalikan stok jika pesanan dibatalkan dari status aktif.
            if ($oldStatus !== 'dibatalkan' && $newStatus === 'dibatalkan') {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::where('id', $item->product_id)->increment('stok', $item->qty);
                    }
                }
            }

            // Kurangi kembali stok jika pesanan yang dibatalkan diaktifkan lagi.
            if ($oldStatus === 'dibatalkan' && $newStatus !== 'dibatalkan') {
                foreach ($order->items as $item) {
                    if (! $item->product_id) {
                        continue;
                    }

                    $product = Product::lockForUpdate()->find($item->product_id);
                    if (! $product || $product->stok < $item->qty) {
                        throw ValidationException::withMessages([
                            'status' => "Stok {$item->nama_produk} tidak mencukupi untuk mengaktifkan kembali pesanan ini.",
                        ]);
                    }
                    $product->decrement('stok', $item->qty);
                }
            }

            $order->update(['status' => $newStatus]);
        });

        return redirect()->route('admin.pesanan.show', $pesanan)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function destroy(Order $pesanan)
    {
        $pesanan->delete();

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Data pesanan berhasil dihapus.');
    }
}
