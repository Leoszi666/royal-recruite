@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-outline-variant bg-surface text-on-surface placeholder:text-outline focus:border-primary focus:ring-primary shadow-none']) }}>
