@extends('layout.layout-admin')

@section('content')
    <div class="w-full px-8 py-8 lg:px-32 font-cormorant">
        <div class="my-10">
            <h1 class="text-3xl text-center">Tambah Produk</h1>
        </div>

        <div class="w-full">
            <form action="{{ route('admin.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Produk</label>
                    <input type="text" name="nama" id="nama" placeholder="Masukkan Nama"
                        class="block w-full p-2 mt-1 border border-gray-200 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700">Gambar</label>
                    <input type="file" name="image" id="image"
                        class="block w-full p-2 mt-1 border border-gray-200 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                </div>


                <div>
                    <label for="harga" class="block text-sm font-medium text-gray-700">Harga</label>
                    <input type="number" name="harga" id="harga" step="0.01" placeholder="Masukkan harga"
                        class="block w-full p-2 mt-1 border border-gray-200 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                </div>

                <div>
                    <label for="stok" class="block text-sm font-medium text-gray-700">Stok</label>
                    <input type="number" name="stok" id="stok" placeholder="Masukkan stok"
                        class="block w-full p-2 mt-1 border border-gray-200 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <input type="text" name="deskripsi" id="deskripsi" placeholder="Masukkan deskripsi"
                        class="block w-full p-2 mt-1 border border-gray-200 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                </div>


                <!-- Button -->
                <div class="text-right mt-9">
                    <button type="submit"
                        class="px-6 py-2 font-semibold text-white bg-blue-500 rounded shadow-md hover:bg-blue-600">Tambah</button>
                </div>
            </form>
        </div>
    </div>
@endsection
