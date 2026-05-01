<button {{ $attributes->merge(['type' => 'submit', 'class' => 'farm-btn-primary']) }}>
    {{ $slot }}
</button>
