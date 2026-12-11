<div class="user-password-field">
    <input id="{{ $fieldId }}" name="{{ $fieldId }}" type="password" @isset($fieldAutocomplete) autocomplete="{{ $fieldAutocomplete }}" @endisset>
    <button type="button" class="user-password-toggle" data-user-password-toggle aria-controls="{{ $fieldId }}" aria-label="Mostrar {{ $fieldLabel }}" data-field-label="{{ $fieldLabel }}" aria-pressed="false">
        <svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M3 3l18 18M10.6 10.6A2 2 0 0 0 13.4 13.4M9.9 4.2A10.6 10.6 0 0 1 12 4c5 0 9 4.5 10 8a12.8 12.8 0 0 1-2.3 4.1M6.6 6.6A12.2 12.2 0 0 0 2 12c1 3.5 5 8 10 8a10.8 10.8 0 0 0 5.4-1.5"/>
        </svg>
        <svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>
        </svg>
    </button>
</div>
