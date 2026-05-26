@extends('layouts.admin')

@section('page_title', 'Edit Partner')
@section('page_subtitle', 'Ubah data partner')

@section('content')

<div class="bg-white p-8 rounded-3xl shadow-sm border max-w-3xl">

    <form action="{{ route('admin.partners.update', $partner->id) }}"
          method="POST"
          class="space-y-6">

        @csrf
        @method('PUT')

        <div>

            <label class="block font-bold mb-2">
                Nama Partner
            </label>

            <input type="text"
                   name="name"
                   value="{{ old('name', $partner->name) }}"
                   class="w-full border rounded-2xl px-5 py-4">

            @error('name')
                <small class="text-red-500">{{ $message }}</small>
            @enderror

        </div>

        <div>

            <label class="block font-bold mb-2">
                Logo URL
            </label>

            <input type="text"
                   name="logo_url"
                   value="{{ old('logo_url', $partner->logo_url) }}"
                   class="w-full border rounded-2xl px-5 py-4">

            @error('logo_url')
                <small class="text-red-500">{{ $message }}</small>
            @enderror

        </div>

        <div class="flex justify-end gap-4 pt-4">

            <a href="{{ route('admin.partners.index') }}"
               class="px-6 py-3 rounded-2xl border">
                Batal
            </a>

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl font-bold">
                Update
            </button>

        </div>

    </form>

</div>

@endsection