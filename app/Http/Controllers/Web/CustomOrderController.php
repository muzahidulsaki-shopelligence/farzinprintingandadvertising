<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use Illuminate\Http\Request;

class CustomOrderController extends Controller
{
   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'phone' => ['required', 'string', 'max:30'],
        'city' => ['required', 'string', 'max:100'],
        'address' => ['required', 'string'],
        'message' => ['nullable', 'string'],
    ]);

    CustomOrder::create($validated);

    return back()->with(
        'success',
        'Custom order submitted successfully!'
    );
}
}