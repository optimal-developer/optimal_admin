export default {
    plugins: {
        autoprefixer: {},
    },
    env: {
        autoprefixer: {
            browsers: ['last 2 versions', 'ie >= 9'],
        },
    },
    theme: {
        extend: {
            colors: {
                taskie: {
                    peach: '#FFD8C6',   // Untuk "Upcoming"
                    blue: '#B5E4FA',    // Untuk "In Progress"
                    yellow: '#FDF197',  // Untuk "Completed"
                    dark: '#1F2937',    // Text dark
                    gray: '#9CA3AF',    // Text muted
                }
            }

        },
    },
};
