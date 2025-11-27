@php use Illuminate\Support\Str; @endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight">
            Intenciones del bot
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 px-4 py-2 rounded-md bg-gray-200 text-gray-900 border border-gray-400">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4 flex justify-end">
                <a href="{{ route('intents.create') }}"
                   class="inline-flex items-center px-5 py-2.5 bg-gray-800 border border-gray-900 rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-black hover:border-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-700">
                    + Nueva intención
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-300">
                <table class="min-w-full text-sm text-left">
                    <thead class="border-b bg-gray-200 text-gray-900">
                        <tr>
                            <th class="px-4 py-2">Nombre</th>
                            <th class="px-4 py-2">Descripción</th>
                            <th class="px-4 py-2 text-center">Activa</th>
                            <th class="px-4 py-2 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-900">
                        @forelse ($intents as $intent)
                            <tr class="border-b hover:bg-gray-100">
                                <td class="px-4 py-2 font-medium">{{ $intent->name }}</td>
                                <td class="px-4 py-2">{{ Str::limit($intent->description, 60) }}</td>
                                <td class="px-4 py-2 text-center">
                                    @if($intent->active)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold border border-gray-700 text-gray-900">
                                            Activa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold border border-gray-400 text-gray-500">
                                            Inactiva
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-right">
                                    <a href="{{ route('intents.edit', $intent) }}"
                                       class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-md bg-gray-700 text-white hover:bg-black mr-2">
                                        Editar
                                    </a>

                                    <form action="{{ route('intents.destroy', $intent) }}"
                                          method="POST"
                                          class="inline-block"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta intención?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-md bg-gray-500 text-white hover:bg-gray-700">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-4 text-center text-gray-500">
                                    No hay intenciones registradas todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
