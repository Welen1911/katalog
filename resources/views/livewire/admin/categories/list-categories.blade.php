<div class="p-4">
    <div class="flex items-center justify-between mb-4">
        <div>
            <input wire:model.debounce.300ms="search" type="text" placeholder="Buscar categorias..." class="border rounded px-3 py-2" />
        </div>
        <div>
            <a href="{{ route('admin.categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Nova Categoria</a>
        </div>
    </div>

    @if(session('message'))
        <div class="mb-4 text-green-700">{{ session('message') }}</div>
    @endif

    <table class="w-full table-auto border-collapse">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 text-left">Nome</th>
                <th class="p-2">Ativa</th>
                <th class="p-2">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr class="border-t">
                    <td class="p-2">{{ $category->name }}</td>
                    <td class="p-2 text-center">{{ $category->active ? 'Sim' : 'Não' }}</td>
                    <td class="p-2">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 mr-2">Editar</a>
                        <button wire:click="toggleActive({{ $category->id }})" class="text-yellow-600 mr-2">{{ $category->active ? 'Desativar' : 'Ativar' }}</button>
                        <button wire:click="delete({{ $category->id }})" class="text-red-600">Excluir</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
</div>
