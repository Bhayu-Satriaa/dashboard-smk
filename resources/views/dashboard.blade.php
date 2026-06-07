@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold">Selamat datang, {{ auth()->user()->sekolah->NAMA_SEKOLAH }}</h2>
        <p class="text-gray-600 mt-2">Dashboard SMK Kalimantan Timur</p>
    </div>
@endsection
