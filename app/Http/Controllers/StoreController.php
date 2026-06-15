<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class StoreController extends Controller
{
    public function index()
    {
        $products = Product::all();
        // ID aleatorio para la imagen que se muestra en el catálogo
        $randomId = rand(1, 150);
        $response = Http::get("https://pokeapi.co/api/v2/pokemon/{$randomId}");
        $pokemon = $response->json();
        $avatarUrl = $pokemon['sprites']['front_default'];

        return view('store.index', compact('products', 'avatarUrl'));
    }

    public function showPokemon($id)
    {
        $response = Http::get("https://pokeapi.co/api/v2/pokemon/{$id}");
        $pokemon = $response->json();
        return view('store.pokemon', compact('pokemon'));
    }

    public function checkout(Product $product)
    {
        return view('store.checkout', compact('product'));
    }

    public function processCheckout(Request $request, Product $product)
    {
        $response = Http::asForm()
            ->withBasicAuth(config('services.stripe.secret'), '')
            ->post('https://api.stripe.com/v1/payment_intents', [
                'amount' => intval($product->price * 100),
                'currency' => 'usd',
                'payment_method_types[]' => 'card',
                'confirm' => 'false',
            ]);

        $stripeData = $response->json();

        if ($response->successful()) {
            $order = Order::create([
                'product_id' => $product->id,
                'customer_name' => $request->customer_name,
                'total' => $product->price,
                'status' => 'paid',
                'stripe_payment_id' => $stripeData['id'],
            ]);

            $this->notifyTelegram($order, $product);
            return redirect('/')->with('success', '✅ Pedido procesado correctamente.');
        }
        return back()->withErrors('❌ Error al procesar el pago.');
    }

    private function notifyTelegram(Order $order, Product $product)
    {
        $token = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');
        $mensaje = "🛒 Nuevo pedido\nCliente: {$order->customer_name}\nProducto: {$product->name}\nTotal: S/ {$order->total}\nEstado: {$order->status}";
        Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $mensaje,
        ]);
    }
}