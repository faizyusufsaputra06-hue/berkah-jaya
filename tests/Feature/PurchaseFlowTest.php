<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PurchaseFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(int $stok = 10): Product
    {
        return Product::create([
            'nama_produk' => 'Beras Premium',
            'kategori'    => 'Beras',
            'harga'       => 65000,
            'stok'        => $stok,
            'satuan'      => 'kg',
            'deskripsi'   => 'Beras pulen berkualitas untuk keluarga.',
            'gambar'      => 'beras_premium.jpg',
        ]);
    }

    public function test_user_can_add_product_to_cart_and_checkout(): void
    {
        $product = $this->createProduct(10);

        $this->post(route('keranjang.add', $product), ['qty' => 3])
            ->assertRedirect();

        $this->get(route('keranjang.index'))
            ->assertStatus(200)
            ->assertSee('Beras Premium');

        $response = $this->post(route('checkout.store'), [
            'nama_pembeli'       => 'Budi Santoso',
            'telepon'            => '081234567890',
            'metode_pengambilan' => 'antar',
            'alamat'             => 'Jl. Merdeka No. 12, Pekalongan',
            'metode_pembayaran'  => 'tunai',
            'catatan'            => 'Antar sore',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame('Budi Santoso', $order->nama_pembeli);
        $this->assertEquals(195000, (float) $order->total_harga);
        $this->assertSame('baru', $order->status);

        $response->assertRedirect(route('pesanan.show', $order->kode_pesanan));

        $this->get(route('pesanan.show', $order->kode_pesanan))
            ->assertStatus(200)
            ->assertSee($order->kode_pesanan)
            ->assertSee('Beras Premium');

        $this->assertSame(7, $product->fresh()->stok);
        $this->assertEmpty(session('cart', []));
    }

    public function test_cannot_add_quantity_exceeding_stock(): void
    {
        $product = $this->createProduct(2);

        $this->post(route('keranjang.add', $product), ['qty' => 5])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertEmpty(session('cart', []));
    }

    public function test_checkout_requires_address_when_delivery_selected(): void
    {
        $product = $this->createProduct(5);
        $this->post(route('keranjang.add', $product), ['qty' => 1]);

        $this->post(route('checkout.store'), [
            'nama_pembeli'       => 'Siti',
            'telepon'            => '081234567890',
            'metode_pengambilan' => 'antar',
            'alamat'             => '',
            'metode_pembayaran'  => 'qris',
        ])->assertSessionHasErrors('alamat');

        $this->assertSame(0, Order::count());
        $this->assertSame(5, $product->fresh()->stok);
    }

    public function test_admin_cancelling_order_restores_product_stock(): void
    {
        $product = $this->createProduct(10);
        $this->post(route('keranjang.add', $product), ['qty' => 4]);
        $this->post(route('checkout.store'), [
            'nama_pembeli'       => 'Ani',
            'telepon'            => '081234567890',
            'metode_pengambilan' => 'ambil_di_toko',
            'metode_pembayaran'  => 'tunai',
        ]);

        $order = Order::firstOrFail();
        $this->assertSame(6, $product->fresh()->stok);

        // Tamu tidak bisa mengakses halaman pesanan admin
        $this->get(route('admin.pesanan.index'))->assertRedirect(route('login'));

        $admin = User::create([
            'name'     => 'Admin',
            'email'    => 'admin@berkahjaya.test',
            'password' => Hash::make('admin12345'),
        ]);

        $this->withSession(['admin_id' => $admin->id])
            ->patch(route('admin.pesanan.status', $order), ['status' => 'dibatalkan'])
            ->assertRedirect(route('admin.pesanan.show', $order));

        $this->assertSame('dibatalkan', $order->fresh()->status);
        $this->assertSame(10, $product->fresh()->stok);
    }
}
