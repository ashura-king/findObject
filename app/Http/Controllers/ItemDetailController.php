<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemDetailController extends Controller
{
    public function show($id)
{
    $item = Item::findOrFail($id);
    return view('items.show', compact('item'));
}
}