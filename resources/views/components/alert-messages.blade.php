@if (session('status'))
    <div class="mb-4 rounded border px-4 py-3 text-sm" style="border-color: rgba(var(--farm-leaf), 0.45); color: rgb(var(--farm-leaf)); background: rgba(var(--farm-leaf), 0.09);">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded border px-4 py-3 text-sm" style="border-color: rgba(var(--farm-ink), 0.28); color: rgb(var(--farm-ink)); background: rgba(var(--farm-ink), 0.06);">
        <ul class="list-disc ps-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
