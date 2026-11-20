@extends('layouts.master')

@section('content')
    <div class="p-4">
        <p>Selamat datang!!</p>
        <p class="fs-4">Perkenalkan saya {{ $nama }}, dari kelas {{ $kelas }} dengan nim {{ $nim }}</p>
    </div>
@endsection