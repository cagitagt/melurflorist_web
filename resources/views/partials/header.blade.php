<header class="fixed top-0 bottom-0 flex items-center justify-center w-full h-20 bg-white shadow-xl font-cormorant">
    <div class="container flex items-center justify-between gap-2 mx-10 lg:mx-0">
        <div class="flex items-center justify-center gap-5 ">
            <img src="/images/cagitalogo.svg" alt="" class="w-8 h-8">
            <h1 class="hidden text-4xl font-kapakana lg:block ">Melur Florist</h1>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('home') }}" class="px-5 py-2 text-white rounded-full bg-rose-950 hover:bg-rose-900">Home</a>
            <a href="{{ route('user.catalog') }}" class="px-5 py-2 text-white rounded-full bg-rose-950 hover:bg-rose-900">Catalog</a>
        </div>
    </div>
</header>
