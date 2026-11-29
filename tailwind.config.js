import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                ink:    '#292D26',
                night:  '#20251D',
                olive:  '#555D4E',
                moss:   '#515E43',
                sand:   '#A19680',
                wheat:  '#E0D3B7',
                line:   '#D8D4C8',
                stone:  '#DEDCD2',
                fog:    '#DEDDD4',
                smoke:  '#73756C',
                cream:  '#F4F2EB',
                bronze: '#71551F',
                butter: '#F3EAD5',
                sage:   '#E9EDE2',
                mint:   '#F3F5EE',
                leaf:   '#E9EDE3',
                clay:   '#8B4F3E',
                deep:   '#162115',
                forest: '#293026',
                linen:  '#F0EBE1',
                mist:   '#EEECE5',
                paper:  '#FBF9F4',
                white:  '#FFFFFF',
            },
            fontFamily: {
                serif: ['"Playfair Display"', 'Georgia', ...defaultTheme.fontFamily.serif],
                sans:  ['Inter', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [forms],
};