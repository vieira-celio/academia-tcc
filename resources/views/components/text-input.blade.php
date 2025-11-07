@props(['disabled' => false])

<input 
    @disabled($disabled)
    {{ $attributes->merge([
        'class' => '
            w-full
            px-4 py-2
            rounded-md
            bg-white
            text-gray-900
            focus:outline-none
            disabled:bg-gray-100 disabled:text-gray-500
        '
    ]) }}
>
