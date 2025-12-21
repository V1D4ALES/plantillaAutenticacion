<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mi Lista de Tareas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('tasks.store') }}" method="POST" class="flex mb-4">
                    @csrf
                    <input type="text" name="title" class="border-gray-300 rounded-md shadow-sm w-full mr-2" placeholder="Nueva tarea..." required>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md">Agregar</button>
                </form>

                <ul class="space-y-2">
                    @foreach ($tasks as $task)
                        <li class="flex items-center justify-between p-2 bg-gray-100 rounded">
                            <div class="flex items-center">
                                <form action="{{ route('tasks.update', $task) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="mr-2">{{ $task->completed ? '✅' : '⬜' }}</button>
                                </form>
                                <span class="{{ $task->completed ? 'line-through' : '' }}">{{ $task->title }}</span>
                            </div>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500">Eliminar</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>