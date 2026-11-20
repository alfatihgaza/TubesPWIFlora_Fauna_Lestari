<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Gaza Orluq Al Fatih';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}

