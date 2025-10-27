import preset from './vendor/filament/support/tailwind.config.preset'

export default {
    presets: [preset],
    content: [
        './app/Filament/**/*.php',
        './resources/views/filament/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],
    safelist: [
        'bg-blue-200',
        'text-blue-800',
        'bg-gray-200',
        'text-gray-800',
    ],
    theme: {
        extend: {
            colors: {
                ...preset.theme.colors,
                'filament-primary': '#93c5fd',
                'filament-secondary': '#c4b5fd',
                'filament-accent': '#fdba74',
            },
        },
    },
}
