@extends('layouts.admin')

@section('page_title', 'Kategori')

@section('content')

<div class="mb-4 flex justify-between">

    <form method="GET">
        <input type="text"
               name="search"
               placeholder="Cari kategori..."
               class="border px-4 py-2 rounded-xl">
    </form>

    <a href="{{ route('admin.categories.create') }}"
       class="bg-indigo-600 text-white px-5 py-2 rounded-xl">
        Tambah
    </a>

</div>

<div class="bg-white p-6 rounded-2xl">

    <table class="w-full">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @foreach($categories as $category)

            <tr class="border-t">

                <td>{{ $category->id }}</td>

                <td>{{ $category->name }}</td>

                <td>{{ $category->created_at }}</td>

                <td class="flex gap-2 py-3">

                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                       class="bg-yellow-500 text-white px-3 py-1 rounded">
                        Edit
                    </a>

                    <form action="{{ route('admin.categories.destroy', $category->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button class="bg-red-500 text-white px-3 py-1 rounded">
                            Hapus
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection