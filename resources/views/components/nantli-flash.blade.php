@php
    $nantliAlert = session('nantli_alert');

    // Compatibilidad con mensajes tradicionales de Laravel.
    if (
        !is_array($nantliAlert) ||
        !filled($nantliAlert['message'] ?? null)
    ) {
        $successMessage = session('success');

        $nantliAlert = filled($successMessage)
            ? [
                'type' => 'success',
                'message' => $successMessage,
            ]
            : null;
    }
@endphp

@if (
        is_array($nantliAlert) &&
        filled($nantliAlert['message'] ?? null)
    )
    <div hidden data-nantli-flash data-type="{{ $nantliAlert['type'] ?? 'success' }}"
        data-message="{{ $nantliAlert['message'] }}"></div>
@endif