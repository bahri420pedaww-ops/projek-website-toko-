<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ShippingMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $products = Product::active()->with('primaryImage')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');
        $items = collect($cart)->map(function ($quantity, $productId) use ($products) {
            return [
                'product' => $products->get($productId),
                'quantity' => $quantity,
            ];
        })->filter(function ($item) {
            return $item['product'] !== null;
        })->values();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Produk di keranjang sudah tidak tersedia.');
        }

        return view('checkout', [
            'items' => $items,
            'subtotal' => $items->sum(function ($item) {
                return $item['product']->price * $item['quantity'];
            }),
            'shippingMethods' => ShippingMethod::active()->orderBy('cost')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_method_id' => [
                'required',
                'integer',
                Rule::exists('shipping_methods', 'id')->where('is_active', true),
            ],
            'receiver_name' => ['required', 'string', 'max:255'],
            'receiver_phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+().\\-\\s]+$/'],
            'shipping_address' => ['required', 'string', 'max:2000'],
            'province_name' => ['required', 'string', 'max:255'],
            'city_name' => ['required', 'string', 'max:255'],
            'district_name' => ['required', 'string', 'max:255'],
            'village_name' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'in:transfer,cod'],
            'postal_code' => ['nullable', 'string', 'max:10', 'regex:/^[A-Za-z0-9\\s-]+$/'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        ksort($cart);
        $order = DB::transaction(function () use ($request, $validated, $cart) {
            $shippingMethod = ShippingMethod::active()
                ->whereKey($validated['shipping_method_id'])
                ->firstOrFail();

            $products = Product::query()->whereIn('id', array_keys($cart))
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            if ($products->count() !== count($cart)) {
                abort(422, 'Salah satu produk di keranjang sudah tidak tersedia.');
            }

            $subtotal = 0;
            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);
                if (!$product->is_active || !is_int($quantity) || $quantity < 1 || $quantity > 1000 || $quantity > $product->stock) {
                    abort(422, 'Stok produk tidak mencukupi atau produk sudah tidak aktif.');
                }
                if ($product->price > intdiv(PHP_INT_MAX - $subtotal, $quantity)) {
                    abort(422, 'Nilai pesanan melebihi batas yang dapat diproses.');
                }
                $subtotal += $product->price * $quantity;
            }
            if ($shippingMethod->cost > PHP_INT_MAX - $subtotal) {
                abort(422, 'Nilai pesanan melebihi batas yang dapat diproses.');
            }

            $order = Order::create([
                'order_code' => Order::generateCode(),
                'user_id' => $request->user()->id,
                'shipping_method_id' => $shippingMethod->id,
                'payment_method' => $validated['payment_method'],
                'receiver_name' => $validated['receiver_name'],
                'receiver_phone' => $validated['receiver_phone'],
                'shipping_address' => $validated['shipping_address'],
                'city_name' => $validated['city_name'],
                'province_name' => $validated['province_name'],
                'district_name' => $validated['district_name'],
                'village_name' => $validated['village_name'],
                'postal_code' => $validated['postal_code'] ?? null,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingMethod->cost,
                'discount_total' => 0,
                'grand_total' => $subtotal + $shippingMethod->cost,
                'status' => Order::PENDING,
                'note' => $validated['note'] ?? null,
            ]);

            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                ]);
                $product->decrement('stock', $quantity);
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::PENDING,
                'note' => 'Pesanan dibuat.',
                'changed_by' => $request->user()->id,
            ]);

            return $order;
        });

        Cache::forget('navbar.order_count.' . $order->user_id);
        $request->session()->forget('cart');

        return redirect()->route('checkout.success', $order)->with('success', 'Pesanan berhasil dibuat.');
    }

    public function success(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 404);

        return view('checkout_success', ['order' => $order]);
    }

    public function myOrders(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'string', Rule::in([
                'all',
                Order::PROCESSING,
                Order::SHIPPED,
                Order::COMPLETED,
                Order::CANCELLED,
            ])],
        ]);
        $activeStatus = $filters['status'] ?? 'all';
        $orders = Order::where('user_id', $request->user()->id)
            ->with('items.product.primaryImage')
            ->latest();

        if ($activeStatus !== 'all') {
            $orders->where('status', $activeStatus);
        }

        return view('orders.index', [
            'orders' => $orders->paginate(10)->appends($request->all()),
            'activeStatus' => $activeStatus,
        ]);
    }

    public function cancel(Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $cancelled = DB::transaction(function () use ($order) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (!in_array($order->status, [Order::PENDING, Order::PROCESSING], true)) {
                return false;
            }

            $items = $order->items;
            $products = Product::withTrashed()
                ->whereIn('id', $items->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $order->update(['status' => Order::CANCELLED]);

            foreach ($items as $item) {
                $products->get($item->product_id)->increment('stock', $item->quantity);
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::CANCELLED,
                'note' => 'Pesanan dibatalkan oleh pelanggan.',
                'changed_by' => auth()->id(),
            ]);

            return true;
        });

        if (!$cancelled) {
            return back()->withErrors([
                'status' => 'Pesanan ini tidak dapat dibatalkan.',
            ]);
        }

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibatalkan dan stok telah dikembalikan.');
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load(['items.product.primaryImage']);

        return view('orders.show', ['order' => $order]);
    }
}
