@extends('layouts.admin')

@section('title', 'Tambah Transaksi')

@section('content')
    <div class="card mx-auto max-w-3xl p-4 md:p-6">
        <h1 class="text-2xl font-bold">Tambah Transaksi</h1>
        <form method="POST" action="{{ route('admin.transaksi.store') }}" enctype="multipart/form-data" class="mt-6">
            @csrf
            @include('admin.transactions._form')
        </form>
    </div>
@endsection
