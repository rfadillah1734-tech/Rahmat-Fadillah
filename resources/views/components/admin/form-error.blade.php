@props(['field'])

@error($field)
    <p {{ $attributes->merge(['class' => 'font-body text-body-md text-light-error']) }} role="alert">
        {{ $message }}
    </p>
@enderror
