@extends('layouts.admin')

@section('page_title', 'Tambah Kategori')

@section('content')

<form action="{{ route('admin.categories.store') }}" method="POST">

    @csrf

    <input type="text"
           name="name"
           placeholder="Nama kategori"
           class="border px-4 py-3 rounded-xl w-full mb-4">

    <button class="bg-indigo-600 text-white px-5 py-3 rounded-xl">
        Simpan
    </button>

</form>

@endsection