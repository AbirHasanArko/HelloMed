<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * AJAX / API cart controller.
 *
 * Provides JSON endpoints for the medicine shopping cart so the
 * frontend can update cart state without a full page reload.
 *
 * All routes are protected by the 'auth' middleware defined in api.php.
 */
class CartController extends Controller
{
    /**
     * Return the current cart contents as JSON.
     *
     * GET /api/cart
     */
    public function index(Request $request): JsonResponse
    {
        $cart      = $request->session()->get('medicine_cart', []);
        $medicines = Medicine::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($cart as $medicineId => $quantity) {
            $medicine = $medicines->get((int) $medicineId);
            if (! $medicine) {
                continue;
            }
            $lineTotal = (float) $medicine->price * (int) $quantity;
            $total    += $lineTotal;
            $items[]   = [
                'medicine_id'   => $medicine->id,
                'name'          => $medicine->name,
                'price'         => (float) $medicine->price,
                'quantity'      => (int) $quantity,
                'stock'         => $medicine->stock_quantity,
                'line_total'    => $lineTotal,
            ];
        }

        return response()->json([
            'items'       => $items,
            'total'       => $total,
            'item_count'  => count($items),
        ]);
    }

    /**
     * Add or increment a medicine in the cart.
     *
     * POST /api/cart/{medicine}
     *
     * Body: { quantity: int }
     */
    public function add(Request $request, Medicine $medicine): JsonResponse
    {
        $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1'],
        ]);

        $qty      = max(1, (int) $request->input('quantity', 1));
        $cart     = $request->session()->get('medicine_cart', []);
        $existing = (int) ($cart[$medicine->id] ?? 0);

        $cart[$medicine->id] = min($medicine->stock_quantity, $existing + $qty);
        $request->session()->put('medicine_cart', $cart);

        return response()->json([
            'success'    => true,
            'message'    => 'Medicine added to cart.',
            'quantity'   => $cart[$medicine->id],
            'item_count' => count($cart),
        ]);
    }

    /**
     * Update a medicine's quantity in the cart.
     *
     * PATCH /api/cart/{medicine}
     *
     * Body: { quantity: int }  — send 0 to remove
     */
    public function update(Request $request, Medicine $medicine): JsonResponse
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $qty  = (int) $request->input('quantity');
        $cart = $request->session()->get('medicine_cart', []);

        if ($qty <= 0) {
            unset($cart[$medicine->id]);
            $message = 'Medicine removed from cart.';
        } else {
            $cart[$medicine->id] = min($medicine->stock_quantity, $qty);
            $message = 'Cart updated.';
        }

        $request->session()->put('medicine_cart', $cart);

        return response()->json([
            'success'    => true,
            'message'    => $message,
            'quantity'   => $cart[$medicine->id] ?? 0,
            'item_count' => count($cart),
        ]);
    }

    /**
     * Remove a medicine from the cart entirely.
     *
     * DELETE /api/cart/{medicine}
     */
    public function remove(Request $request, Medicine $medicine): JsonResponse
    {
        $cart = $request->session()->get('medicine_cart', []);
        unset($cart[$medicine->id]);
        $request->session()->put('medicine_cart', $cart);

        return response()->json([
            'success'    => true,
            'message'    => 'Medicine removed from cart.',
            'item_count' => count($cart),
        ]);
    }
}
