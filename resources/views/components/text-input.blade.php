@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-secondary bg-surface text-text-primary focus:border-primary focus:ring-primary rounded-md shadow-sm']) }}>
