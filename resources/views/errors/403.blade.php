@extends('layouts.app')
@section('title', 'Akses Ditolak')
@section('content')
<div class="text-center text-white my-5"><h1>403</h1><p>Anda tidak memiliki hak akses untuk fitur ini.</p><a href="{{ route('home') }}" class="btn btn-primary">Ke Beranda</a></div>
@endsection
