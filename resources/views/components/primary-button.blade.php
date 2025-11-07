<button {{ $attributes->merge(['type' => 'submit', 'class' => 'px-4 py-2
        bg-white text-black rounded-md hover:bg-neutral-300 transition text-xs']) }}>
    {{ $slot }}
</button>
