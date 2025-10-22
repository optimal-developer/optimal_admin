import preset from './vendor/filament/support/tailwind.config.preset'

export default {
    presets: [preset],
    content: [
        './app/Filament/**/*.php',
        './resources/views/filament/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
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
