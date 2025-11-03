<div class="p-4 max-w-2xl">
    <h2 class="text-xl font-semibold mb-4">Editar Produto</h2>

    <form wire:submit.prevent="update" class="space-y-4">
        <div>
            <label class="block text-sm">Categoria</label>
            <select wire:model="category_id" class="w-full border rounded px-2 py-1">
                <option value="">-- selecione --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm">Nome</label>
            <input wire:model.defer="name" type="text" class="w-full border rounded px-2 py-1" />
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm">Slug</label>
            <input wire:model.defer="slug" type="text" class="w-full border rounded px-2 py-1" />
            @error('slug') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm">Descrição</label>
            <textarea wire:model.defer="description" class="w-full border rounded px-2 py-1"></textarea>
            @error('description') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm">Preço (R$)</label>
            <input wire:model.defer="price" type="number" step="0.01" class="w-full border rounded px-2 py-1" />
            @error('price') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm">Imagem atual</label>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="w-32 h-32 object-cover" alt="{{ $product->name }}" />
            @endif
        </div>

        <div>
            <label class="block text-sm">Substituir imagem</label>
            <input wire:model="image" type="file" accept="image/*" />
            @error('image') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>

        <div class="flex items-center">
            <label class="mr-2">Ativo</label>
            <input wire:model.defer="active" type="checkbox" class="h-4 w-4" />
        </div>

        <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Atualizar</button>
            <a href="{{ route('admin.products.index') }}" class="ml-2 text-gray-600">Cancelar</a>
        </div>
    </form>
</div>
