@extends('layouts.main')

@section('title', 'Daftar Mahasiswa')

@section('content')
<h2>Daftar Mahasiswa</h2>

{{-- KOMPONEN ALERT --}}
<x-alert type="success" message="Data mahasiswa berhasil dimuat." />


@foreach ($students as $s )

@include('partials.student-card', ['student' => $s])
    
@endforeach
    
@endsection