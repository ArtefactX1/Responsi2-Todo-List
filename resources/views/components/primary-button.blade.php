<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center neobrutal-btn neobrutal-btn-primary w-full text-lg']) }}>
    {{ $slot }}
</button>
