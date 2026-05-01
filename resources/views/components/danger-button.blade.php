<button {{ $attributes->merge(['type' => 'submit', 'class' => 'farm-btn-danger']) }}>
    {{ $slot }}
</button>
