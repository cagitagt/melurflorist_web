@extends('layout.layout-user')

@section('content')
    <div class="w-full my-5 min-h-min font-cormorant ">
        <div class="flex items-center justify-center w-full h-40 my-10 text-4xl text-white bg-rose-950 rounded-xl">
            Catalog
        </div>

        <div class="w-full px-5 py-5 my-5 bg-white min-h-min rounded-xl">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                @foreach ($produk as $data)
                    <div class="w-full p-4 rounded-lg cursor-pointer hover:bg-rose-950 hover:text-white h-96">
                        <div class="w-full h-64 rounded-xl">
                            @if ($data->image)
                                <img src="{{ asset('storage/' . $data->image) }}" alt="{{ $data->nama }}" 
                                    class="object-cover w-full h-64 mx-auto rounded-xl">
                            @else
                                <div class="w-full h-full italic bg-gray-100 rounded-xl"></div>
                            @endif
                        </div>
                        <div class="my-4 text-center">
                            <h1 class="text-xl">{{ $data->nama }}</h1>
                            <p class="">{{ $data->harga }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
