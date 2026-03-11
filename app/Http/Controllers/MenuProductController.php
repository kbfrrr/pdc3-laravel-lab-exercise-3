<?php

namespace App\Http\Controllers;

use App\Models\MenuProduct;
use Illuminate\Http\Request;

class MenuProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $menuProducts = MenuProduct::all();

        return response()->json([
            'success' => true,
            'count'   => $menuProducts->count(),
            'data'    => $menuProducts
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'menu_id'    => 'required|integer|exists:menus,id',
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $menuProduct = MenuProduct::create($validated);

        return response()->json([
            'message' => 'Product added to menu successfully',
            'data' => $menuProduct
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(MenuProduct $menuProduct)
    {
        //
        return response()->json($menuProduct, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MenuProduct $menuProduct)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MenuProduct $menuProduct)
    {
        //
    $validated = $request->validate([
        'menu_id'    => 'sometimes|required|integer|exists:menus,id',
        'product_id' => 'sometimes|required|integer|exists:products,id',
    ]);
    
    $menuProduct->update($validated);

    return response()->json([
        'message' => 'Updated successfully',
        'data' => $menuProduct
    ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MenuProduct $menuProduct)
    {
        //
    $menuProduct->delete();
    return response()->json(['message' => 'Menu Product deleted successfully'], 200);
    }
}
