<?php

namespace App\Http\Controllers;

use App\Services\RentalAreaLookup;
use Illuminate\Http\Request;

class RentalLocationController extends Controller
{
    public function area(Request $request, RentalAreaLookup $lookup)
    {
        $selection = $request->validate([
            'province' => 'required|string|max:32',
            'district' => 'nullable|required_with:commune,village|string|max:32',
            'commune' => 'nullable|required_with:village|string|max:32',
            'village' => 'nullable|string|max:32',
        ]);
        return response()->json($lookup->locate($selection), 200, ['Cache-Control' => 'no-store']);
    }
}
