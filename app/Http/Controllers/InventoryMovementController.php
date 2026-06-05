<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryMovementController extends Controller
{
    public function index()
    {
        $movements = InventoryMovement::with('product')
            ->latest('moved_at')
            ->paginate(15);

        return view('inventory.index', compact('movements'));
    }

    public function create()
    {
        return view('inventory.create', [
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:entrada,salida,ajuste'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:100'],
            'moved_at' => ['required', 'date'],
        ]);

        return DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            $stockBefore = $product->stock;
            $stockAfter = match ($data['type']) {
                'entrada' => $stockBefore + $data['quantity'],
                'salida' => $stockBefore - $data['quantity'],
                'ajuste' => $data['quantity'],
            };

            if ($stockAfter < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'La salida no puede dejar el inventario en negativo.',
                ]);
            }

            $product->update(['stock' => $stockAfter]);
            InventoryMovement::create($data + [
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
            ]);

            return redirect()->route('inventory.index')->with('success', 'Movimiento registrado correctamente.');
        });
    }

    public function destroy(InventoryMovement $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventory.index')->with('success', 'Movimiento eliminado.');
    }
}
