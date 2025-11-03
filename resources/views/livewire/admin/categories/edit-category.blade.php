<div class="p-4 max-w-xl">
    <h2 class="text-xl font-semibold mb-4">Editar Categoria</h2>

    <form wire:submit.prevent="update" class="space-y-4">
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

        <div class="flex items-center">
            <label class="mr-2">Ativa</label>
            <input wire:model.defer="active" type="checkbox" class="h-4 w-4" />
        </div>

        <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Atualizar</button>
            <a href="{{ route('admin.categories.index') }}" class="ml-2 text-gray-600">Cancelar</a>
        </div>
    </form>
</div>
