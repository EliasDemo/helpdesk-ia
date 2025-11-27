<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight">
            Chat con el bot
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-300">
                <div class="p-4 h-96 overflow-y-auto bg-gray-50">
                    @forelse ($messages as $message)
                        <div class="mb-3 flex {{ $message->sender === 'user' ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-xs px-3 py-2 rounded-lg text-sm
                                {{ $message->sender === 'user'
                                    ? 'bg-gray-800 text-white rounded-br-none'
                                    : 'bg-gray-200 text-gray-900 rounded-bl-none'
                                }}">
                                <div class="font-semibold text-xs mb-1">
                                    {{ $message->sender === 'user' ? 'Tú' : 'Bot' }}
                                </div>
                                <div>{{ $message->message }}</div>
                                @if($message->intent)
                                    <div class="mt-1 text-[10px] text-gray-600">
                                        Intent: {{ $message->intent }} ({{ $message->confidence }})
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">
                            Aún no hay mensajes. Escribe algo para iniciar la conversación.
                        </p>
                    @endforelse
                </div>

                <div class="border-t border-gray-300 p-4 bg-white">
                    <form method="POST" action="{{ route('chat.send') }}" class="flex space-x-2">
                        @csrf
                        <input type="text" name="message"
                               class="flex-1 border-gray-300 rounded-md shadow-sm text-sm"
                               placeholder="Escribe tu mensaje..."
                               required>
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-md hover:bg-black">
                            Enviar
                        </button>
                    </form>
                    @error('message')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
