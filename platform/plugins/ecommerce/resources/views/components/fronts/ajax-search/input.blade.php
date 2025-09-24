<input {{ $attributes->merge([
    'type' => 'search',
    'name' => 'q',
    'placeholder' => __('Rechercher des produits...'),
    'value' => BaseHelper::stringify(request()->query('q')),
    'autocomplete' => 'off',
]) }}>
