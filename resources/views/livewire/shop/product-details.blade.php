<div class="p-4 max-w-3xl mx-auto">
    <div class="flex gap-6">
        <div class="w-1/2">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-96 object-cover" />
            @endif
        </div>
        <div class="w-1/2">
            <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
            <div class="text-sm text-gray-600">{{ optional($product->category)->name }}</div>
            <div class="mt-4 text-xl font-semibold">R$ {{ number_format($product->price,2,',','.') }}</div>
            <div class="mt-4">{!! nl2br(e($product->description)) !!}</div>

            <div class="mt-6 flex gap-2">
                <a href="{{ $product->whatsapp_link }}" target="_blank" class="bg-green-600 text-white px-4 py-2 rounded">Finalizar no WhatsApp</a>
                <a href="{{ route('home') }}" class="px-4 py-2 border rounded">Voltar</a>
            </div>
        </div>
    </div>
</div>
