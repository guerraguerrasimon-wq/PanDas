<?php

namespace App\Http\Controllers\Presentation;

use App\Http\Controllers\Controller;

class ContactoPresentacionController extends Controller
{
    public function index()
    {
        return view('presentation.pages.ContactoPresentacion');
    }
}
