@extends('layouts.admin')

@section('title', 'Harga TBS Harian')

@section('body_attrs')
    @if ($errors->any() && session('modal') === 'tambah')
        data-open-modal="tambah"
    @endif
@endsection

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@push('styles')
    <link rel="stylesheet" href="{{ asset('admin/css/modules/harga-tbs.css') }}">
@endpush
<div class="tbs-page">
    @if (session('success'))
        <div data-flash-success="{{ session('success') }}" hidden></div>
    @endif

    @include('admin.harga-tbs._hero')
    @include('admin.harga-tbs._stats')
    @include('admin.harga-tbs._chart')
    @include('admin.harga-tbs._table')
</div>

@include('admin.harga-tbs._modal-tambah')
@include('admin.harga-tbs._modal-edit')
@include('admin.harga-tbs._modal-hapus')

<div id="tbsToastContainer" class="tbs-toast-container" aria-live="polite"></div>

<script src="{{ asset('admin/js/admin.js') }}" defer></script>
@endsection