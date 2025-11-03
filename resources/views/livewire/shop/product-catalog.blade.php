<div class="p-4">
    <div class="mb-4">
        <h1 class="text-2xl font-bold">Catálogo</h1>
    </div>

    <div class="mb-6 flex gap-2">
        <a href="{{ route('home') }}" class="px-3 py-1 border rounded {{ !request('category') ? 'bg-gray-200' : '' }}">Todas</a>
        @foreach($categories as $cat)
            <a href="?category={{ $cat->slug }}" class="px-3 py-1 border rounded {{ request('category') == $cat->slug ? 'bg-gray-200' : '' }}">{{ $cat->name }}</a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($products as $product)
            <div class="border rounded p-3 flex flex-col">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover mb-3" />
                @endif
                <div class="flex-1">
                    <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
                    <div class="text-sm text-gray-600">{{ optional($product->category)->name }}</div>
                    <div class="mt-2 font-bold">R$ {{ number_format($product->price,2,',','.') }}</div>
                </div>
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('product.details', $product) }}" class="px-3 py-2 border rounded">Ver</a>
                    <a href="{{ $product->whatsapp_link }}" target="_blank" class="bg-green-600 text-white px-3 py-2 rounded">Quero pelo WhatsApp</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
