@extends('layouts.admin')

@section('page_title', 'Edit Kategori')

@section('content')

<form action="{{ route('admin.categories.update', $category->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="name"
           value="{{ $category->name }}"
           class="border px-4 py-3 rounded-xl w-full mb-4">

    <button class="bg-indigo-600 text-white px-5 py-3 rounded-xl">
        Update
    </button>

</form>

@endsection