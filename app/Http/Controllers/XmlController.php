<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TIme;

class XmlController extends Controller
{
    public function gerarXml()
    {
        $times = Time::all();
        return response()->view('data-xml', ['registros' => $times])->header('Content-Type', 'application/xml');
    }
}
