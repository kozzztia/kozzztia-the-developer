<x-admin.layout title="Повідомлення">
    <h1>Повідомлення</h1>
    <p>Тут лише те, що надіслали через цей Laravel. Заявки з готового сайту на Netlify приходять одразу в Telegram.</p>

    <ul class="rows">
        @forelse ($messages as $message)
            <li>
                <div class="rows__main">
                    <strong>{{ $message->name }}</strong> <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                    <small>{{ $message->created_at->format('d.m.Y H:i') }}</small>
                    <p class="pre">{{ $message->message }}</p>
                </div>
                <x-admin.delete :action="route('admin.messages.destroy', $message)" question="Видалити це повідомлення?" />
            </li>
        @empty
            <li>Повідомлень ще немає.</li>
        @endforelse
    </ul>

</x-admin.layout>
