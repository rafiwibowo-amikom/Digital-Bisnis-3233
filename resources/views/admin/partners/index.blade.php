@extends('layouts.admin')

@section('page_title', 'Partner')
@section('page_subtitle', 'Kelola data partner aplikasi')

@section('content')

<div class="flex justify-between items-center mb-6">

    <form method="GET">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari partner..."
               class="px-4 py-3 border rounded-2xl w-72">
    </form>

    <a href="{{ route('admin.partners.create') }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl font-bold">
        + Tambah Partner
    </a>

</div>

<div class="bg-white rounded-3xl shadow-sm border overflow-hidden">

    <table class="w-full">

        <thead class="bg-slate-100">

            <tr>
                <th class="px-6 py-4 text-left">No</th>
                <th class="px-6 py-4 text-left">Logo</th>
                <th class="px-6 py-4 text-left">Nama Partner</th>
                <th class="px-6 py-4 text-left">Created At</th>
                <th class="px-6 py-4 text-left">Aksi</th>
            </tr>

        </thead>

        <tbody>

            @forelse($partners as $index => $partner)

            <tr class="border-t">

                <td class="px-6 py-4">
                    {{ $index + 1 }}
                </td>

                <td class="px-6 py-4">

                    <img src="{{ $partner->logo_url }}"
                         alt="{{ $partner->name }}"
                         class="w-20 h-20 object-contain rounded-xl border p-2">

                </td>

                <td class="px-6 py-4 font-semibold">
                    {{ $partner->name }}
                </td>

                <td class="px-6 py-4 text-slate-500">
                    {{ $partner->created_at }}
                </td>

                <td class="px-6 py-4">

                    <div class="flex gap-2">

                        <a href="{{ route('admin.partners.edit', $partner->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-xl">
                            Edit
                        </a>

                        <form action="{{ route('admin.partners.destroy', $partner->id) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus partner ini?')"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl">
                                Hapus
                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="5" class="text-center py-10 text-slate-500">
                    Belum ada data partner.
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection