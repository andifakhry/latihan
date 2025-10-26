<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class stockopnameController extends Controller
{
    public function index()
    {
        return inertia('stockopname/index');
    }
}
