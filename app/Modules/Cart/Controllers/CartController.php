<?php
namespace App\Modules\Cart\Controllers;
use App\Modules\Cart\Services\CartService;
use App\Modules\Order\Services\OrderService;
use App\Modules\Order\Requests\StoreOrderRequest;
use Illuminate\Http\Request;
class CartController
{
    public function index(Request $request, CartService $service)
    {
        return view('cart.index', ['cart' => $service->getActiveCart($request->user())->load('orders.seller', 'orders.items.product')]);
    }
    public function store(StoreOrderRequest $request, CartService $service)
    {
        $service->addToCart($request->user(), (int) $request->validated('product_id'), (int) $request->validated('quantity'));
        return redirect()->route('cart.index')->with('success', 'Product added to cart.');
    }
    public function update(Request $request, int $item, CartService $service)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:1|max:1000000']);
        $service->updateItem($request->user(), $item, (int) $data['quantity']);
        return back()->with('success', 'Cart updated.');
    }
    public function destroy(Request $request, int $item, CartService $service)
    {
        $service->removeItem($request->user(), $item);
        return back()->with('success', 'Item removed.');
    }
    public function checkout(Request $request, OrderService $service)
    {
        $data = $request->validate(['cart_id' => 'required|integer']);
        $service->checkout($request->user(), (int) $data['cart_id']);
        return redirect()->route('cart.history')->with('success', 'Orders placed.');
    }
    public function history(Request $request)
    {
        return view('cart.history', ['carts' => $request->user()->carts()->where('status', 'completed')->with('orders.seller', 'orders.items')->latest('checked_out_at')->paginate(10)]);
    }
}
