<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-primary text-on-primary font-label text-label-lg uppercase hover:bg-secondary hover:text-on-secondary focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-colors duration-state-change']) }}>
    {{ $slot }}
</button>
