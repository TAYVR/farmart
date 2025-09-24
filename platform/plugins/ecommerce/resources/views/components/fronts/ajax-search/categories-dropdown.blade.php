<select
    {{ $attributes->merge(['name' => 'categories[]']) }}
    data-bb-toggle="init-categories-dropdown"
    data-url="{{ route('public.ajax.categories-dropdown') }}"
    aria-label="{{ __('Product categories') }}"
>
    <option value="">{{ __('Toutes Les Catégories') }}</option>
</select>
