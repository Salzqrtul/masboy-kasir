@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')
@include('partials.judul', ['judul' => 'Riwayat Transaksi'])
@include('partials.tabel_transaksi')
@endsection
