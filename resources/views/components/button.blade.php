<button {!! $attributes->merge(['class' => 'py-2 px-4 rounded-lg block hover:brightness-125 hover:scale-105 transform duration-200']) !!}>
    {{ $slot }}
</button>