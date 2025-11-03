<div class="p-4">
    <div class="flex items-center justify-between mb-4">
        <div>
            <input wire:model.debounce.300ms="search" type="text" placeholder="Buscar produtos..." class="border rounded px-3 py-2" />
        </div>
        <div>
            <a href="{{ route('admin.products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Novo Produto</a>
        </div>
    </div>

    @if(session('message'))
        <div class="mb-4 text-green-700">{{ session('message') }}</div>
    @endif

    <div class="grid grid-cols-1 gap-4">
        @foreach($products as $product)
            <div class="flex items-center border rounded p-2">
                <div class="w-20 h-20 bg-gray-100 mr-4 flex-shrink-0">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" />
                    @endif
                </div>
                <div class="flex-1">
                    <div class="font-semibold">{{ $product->name }}</div>
                    <div class="text-sm text-gray-600">{{ optional($product->category)->name }} • R$ {{ number_format($product->price,2,',','.') }}</div>
                </div>
                <div class="text-right">
                    <div class="mb-2">{{ $product->active ? 'Ativo' : 'Inativo' }}</div>
                    <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 mr-2">Editar</a>
                    <button wire:click="toggleActive({{ $product->id }})" class="text-yellow-600 mr-2">{{ $product->active ? 'Desativar' : 'Ativar' }}</button>
                    <button wire:click="delete({{ $product->id }})" class="text-red-600">Excluir</button>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
