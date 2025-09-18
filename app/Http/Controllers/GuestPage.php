<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuestPage extends Controller
{
    public function index()
    {
        return view('welcome');
    }
}
