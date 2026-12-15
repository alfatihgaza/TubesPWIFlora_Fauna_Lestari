<?php

namespace App\Http\Controllers;

use App\Models\StoryProgress;
use Illuminate\Support\Facades\Auth;

class ProgresController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Daftar 10 spesies utama dalam aplikasi Unity & Web
        $masterSpesies = [
            ['slug' => 'harimau-sumatera',         'nama' => 'Harimau Sumatera',         'pulau' => 'Sumatera',   'kategori' => 'FAUNA', 'gambar' => 'images/HarimauSumateraBG1.jpg'],
            ['slug' => 'padma-raksasa',            'nama' => 'Padma Raksasa',            'pulau' => 'Sumatera',   'kategori' => 'FLORA', 'gambar' => 'images/RaflessiaBG1.jpg'],
            ['slug' => 'badak-jawa',               'nama' => 'Badak Jawa',               'pulau' => 'Jawa',       'kategori' => 'FAUNA', 'gambar' => 'images/BadakJawaBG1.jpg'],
            ['slug' => 'edelweis-jawa',            'nama' => 'Edelweis Jawa',            'pulau' => 'Jawa',       'kategori' => 'FLORA', 'gambar' => 'images/EdelweissBG1.jpg'],
            ['slug' => 'pesut-mahakam',            'nama' => 'Pesut Mahakam',            'pulau' => 'Kalimantan', 'kategori' => 'FAUNA', 'gambar' => 'images/PesutBG1.jpg'],
            ['slug' => 'anggrek-hitam-kalimantan', 'nama' => 'Anggrek Hitam Kalimantan', 'pulau' => 'Kalimantan', 'kategori' => 'FLORA', 'gambar' => 'images/AnggrekHitamBG1.jpg'],
            ['slug' => 'anoa',                     'nama' => 'Anoa',                     'pulau' => 'Sulawesi',   'kategori' => 'FAUNA', 'gambar' => 'images/AnoaBG1.jpg'],
            ['slug' => 'eboni-sulawesi',           'nama' => 'Eboni Sulawesi',           'pulau' => 'Sulawesi',   'kategori' => 'FLORA', 'gambar' => 'images/PohonEboniSulawesiBG1.jpg'],
            ['slug' => 'burung-cenderawasih',      'nama' => 'Burung Cenderawasih',      'pulau' => 'Papua',      'kategori' => 'FAUNA', 'gambar' => 'images/CendrawasihBG1.jpg'],
            ['slug' => 'buah-merah',               'nama' => 'Buah Merah',               'pulau' => 'Papua',      'kategori' => 'FLORA', 'gambar' => 'images/BuahMerahBG1.jpg'],
        ];

        // Ambil progres khusus milik user yang sedang login
        $userProgressMap = StoryProgress::where('user_id', $user->id)
            ->get()
            ->keyBy('story_slug');

        $daftarProgres = [];
        $totalSelesai = 0;
        $totalPoin = 0;

        foreach ($masterSpesies as $item) {
            $record = $userProgressMap->get($item['slug']);
            $selesai = $record && $record->is_completed;

            if ($selesai) {
                $totalSelesai++;
                $totalPoin += $record->quiz_score;
            }

            $daftarProgres[] = [
                'slug'            => $item['slug'],
                'nama'            => $item['nama'],
                'pulau'           => $item['pulau'],
                'kategori'        => $item['kategori'],
                'gambar'          => $item['gambar'],
                'is_completed'    => $selesai,
                'quiz_score'      => $record ? $record->quiz_score : 0,
                'correct_answers' => $record ? $record->correct_answers : 0,
                'total_questions' => $record ? $record->total_questions : 0,
                'updated_at'      => $record ? $record->updated_at->format('d M Y, H:i') : null,
            ];
        }

        $persentase = round(($totalSelesai / count($masterSpesies)) * 100);

        return view('pages.data-flora-fauna', [
            'user'          => $user,
            'daftarProgres' => $daftarProgres,
            'totalSelesai'  => $totalSelesai,
            'totalSpesies'  => count($masterSpesies),
            'totalPoin'     => $totalPoin,
            'persentase'    => $persentase,
        ]);
    }
}