@extends('layout.layout-admin')

@section('content')
    <div class="w-full px-8 font-cormorant">

        <div class="sticky w-full px-10 py-8 my-5 bg-white shadow-xl rounded-3xl">
            <h1 class="text-6xl text-center lg:text-8xl font-kapakana">- Melur Florist -</h1>
            <div class="flex items-center justify-between">
                <h4 class="px-4 py-2 font-semibold text-white rounded-full bg-amber-700">Daftar Produk</h4>
                <a href="{{ route('admin.create') }}" class="px-4 py-2 text-white rounded-full bg-lime-700">+ Product</a>
            </div>
        </div>

        <div class="w-full px-10 py-2 my-5 bg-white shadow-xl rounded-3xl">
            <div class="w-full my-5 overflow-x-auto">
                <table class="w-full bg-white border-collapse table-fixed rounded-3xl ">
                    <thead>
                        <tr class="w-full text-center bg-rose-200 rounded-t-3xl">
                            <th class="w-10 px-2 py-2">No</th>
                            <th class="w-40 px-4 py-2 break-words">Nama</th>
                            <th class="w-40 px-4 py-2 break-words">Gambar</th>
                            <th class="w-24 px-4 py-2 break-words">Harga</th>
                            <th class="w-20 px-4 py-2 break-words">Stok</th>
                            <th class="px-4 py-2 break-words w-60">Deskripsi</th>
                            <th class="w-20 px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produk as $no => $data)
                            <tr class="text-center align-top border-t-2 border-gray-300 ">
                                <td class="px-2 py-2 ">{{ $no + 1 }}</td>
                                <td class="px-4 py-2 break-words ">{{ $data->nama }}</td>
                                <td class="px-4 py-2">
                                    @if ($data->image)
                                        <img src="{{ asset('storage/' . $data->image) }}" alt="{{ $data->nama }}"
                                            width="150" class="mx-auto">
                                    @else
                                        <span class="italic text-gray-400">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 break-words ">{{ $data->harga }}</td>
                                <td class="px-4 py-2 break-words ">{{ $data->stok }}</td>
                                <td class="px-4 py-2 break-words ">{{ $data->deskripsi }}</td>
                                <td class="flex items-center justify-center gap-2 px-4 py-2 text-white ">
                                    <a href="{{ route('admin.edit', $data->id) }}"
                                        class="px-1 py-1 rounded-lg bg-amber-500">
                                        <svg clip-rule="evenodd" fill-rule="evenodd" g width="24" height="24"
                                            stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="m4.481 15.659c-1.334 3.916-1.48 4.232-1.48 4.587 0 .528.46.749.749.749.352 0 .668-.137 4.574-1.492zm1.06-1.061 3.846 3.846 11.321-11.311c.195-.195.293-.45.293-.707 0-.255-.098-.51-.293-.706-.692-.691-1.742-1.74-2.435-2.432-.195-.195-.451-.293-.707-.293-.254 0-.51.098-.706.293z"
                                                fill-rule="nonzero" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.delete', $data->id) }}" method="post"
                                        onsubmit="return confirmDelete()">
                                        @csrf
                                        <button type="submit" class="px-1 py-1 bg-red-500 rounded-lg">
                                            <svg width="23" height="23" xmlns="http://www.w3.org/2000/svg"
                                                fill-rule="evenodd" clip-rule="evenodd">
                                                <path
                                                    d="M19 24h-14c-1.104 0-2-.896-2-2v-17h-1v-2h6v-1.5c0-.827.673-1.5 1.5-1.5h5c.825 0 1.5.671 1.5 1.5v1.5h6v2h-1v17c0 1.104-.896 2-2 2zm0-19h-14v16.5c0 .276.224.5.5.5h13c.276 0 .5-.224.5-.5v-16.5zm-9 4c0-.552-.448-1-1-1s-1 .448-1 1v9c0 .552.448 1 1 1s1-.448 1-1v-9zm6 0c0-.552-.448-1-1-1s-1 .448-1 1v9c0 .552.448 1 1 1s1-.448 1-1v-9zm-2-7h-4v1h4v-1z" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/confirmDelete.js') }}"></script>
@endsection
