<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ElectronicController extends Controller
{
    public function index()
    {
        $electronics = Electronic::paginate(25);
        return view('client.electronics.index', compact('electronics'));
    }

    public function phones()
    {
        return $this->hasMany(Phone::class, 'electronic_id');
    }
}
