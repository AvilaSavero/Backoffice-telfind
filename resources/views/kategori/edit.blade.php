@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="card">
    <h2>Edit Kategori</h2>
    <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST">
        @csrf
        @method('PUT')
        @include('kategori._form')
    </form>
</div>
@endsection