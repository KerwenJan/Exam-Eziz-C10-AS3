<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Phone;
use App\Models\Electronic;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $phones = Phone::inRandomOrder()->limit(4)->get();
        
        // dd($foods)

        $electronics = Electronic::inRandomOrder()->limit(4)->get();

        $categories = Category::get();

        return view('client.home.index', compact('phones', 'electronics', 'categories'));
    }

    public function locale($locale)
    {
        $locale = in_array($locale, ['tm', 'ru']) ? $locale : 'en';
        session()->put('locale', $locale);

        return redirect()->back();
    }
}
