@props(['disabled' => false])

<input @disabled($disabled) {!! $attributes->merge(['class' => 'neobrutal-input w-full p-3 focus:outline-none focus:ring-2 focus:ring-neobrutal-green']) !!}>
