@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="card">
    <h2>Tambah Kategori</h2>
    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        @include('kategori._form')
    </form>
</div>
@endsection