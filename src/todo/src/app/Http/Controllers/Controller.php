<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function confirm(Request $request)
    {
        $contact = $request->all();
        return view('contact.confirm', compact('contact'));
    }

    public function store(Request $request)
    {
        return "送信完了しました";
    }
}