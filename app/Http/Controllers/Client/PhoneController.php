<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Phone;

class PhoneController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'electronicId' => ['nullable', 'integer'],
            'categoryId' => ['nullable', 'integer']
        ]);

        $f_electronic_id = $request->electronicId ?? null;

        $f_category_id = $request->categoryId ?? null;

        $phones = Phone::when(
            $f_electronic_id,
            function ($query) use ($f_electronic_id) {
                return $query->where('electronic_id', $f_electronic_id);
            }
        )->when($f_category_id, function ($query) use ($f_category_id) {
            return $query->where('category_id', $f_category_id);
        })
            ->inRandomOrder()
            ->paginate(25)
            ->withQueryString();

        return view('client.phones.index', compact('phones'));
    }

    public function show($id)
    {
        $phone = Phone::findOrFail($id);

        return view('client.phones.show', compact('phone'));
    }
}
