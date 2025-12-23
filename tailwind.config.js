/** @type {import('tailwindcss').Config} */
module.exports = {
    experimental: {
        // selectorStrategy: 'class', // disables :is()
        // optimizeUniversalDefaults: true,
    },
    content: [
        '*.php',
        '**/*.php',
        '**/**/*.php',
        '**/**/**/*.php',
        'assets/*.{js,scss}',
        'assets/**/*.{js,scss}',
        'assets/**/**/*.{js,scss}',
    ],

    theme: {
        extend: {
            colors: {
                "primary": "#01203A",
                "primary-opacity" : "#324B5F",
                "primary-58": "687A89",
                "blue": "#003057",
                "light" : "#F5F3F3",

                "secondary" : "#54565A",
                // color: rgba(1, 32, 58, 0.58);


                "white" : "#FFFFFF",
                "black" : "#000000",
                "headers" : "#211F20",

                main: {
                    0 : '#01203A',
                    58: '#687A89',     // 01203A Opacity 58%
                    80: '#324B5F',     // 01203A Opacity 80%
                    100: '#FCFCFC',
                    158 : '#F9F9F9',          // FCFCFC Opacity 58
                    180: '#FBFBFB',   // FCFCFC Opacity 80%
                    200: '#F6F3F3',   // F6F3F3
                    300: '#E2E0E2',   // E2E0E2
                    400: '#D94D56',   // D94D56
                    500: '#776E64',   // 776E64
                    600: '#DCD2BE',   // DCD2BE
                    700: '#DCD2BE',   // DCD2BE (duplicate)
                    800: '#01203A',   // 01203A
                    900: '#32485F',   // 32485F
                    950: '#003057',   // 003057
                },

                // Secondary Colors
                second: {
                    50: '#C4D0FB',    // C4D0FB
                    100: '#98AACF',   // 98AACF
                    200: '#F3AFDC',   // F3AFDC
                    300: '#C994C4',   // C994C4
                    400: '#CEA53E',   // CEA53E
                    500: '#46537A',   // 46537A
                    600: '#BDD6E6',   // BDD6E6
                    700: '#D2ECE6',   // D2ECE6
                    800: '#80ACA2',   // 80ACA2
                    900: '#507C77',   // 507C77
                },

                // Exhibitions Colors
                exhibitions: {
                    50: '#CAE3F3',    // CAE3F3
                    100: '#BDD6E6',   // BDD6E6
                    200: '#9CCAE7',   // 9CCAE7
                    300: '#96BAD1',   // 96BAD1
                    400: '#87BCDE',   // 87BCDE
                    500: '#003057',   // 003057
                    600: '#1B5381',   // 1B5381
                    700: '#598BAB',   // 598BAB
                    800: '#70A6C9',   // 70A6C9
                    900: '#968FDA',   // 968FDA
                },

                // Tours Colors
                tours: {
                    50: '#D4B870',    // D4B870
                    100: '#E4CC90',   // E4CC90
                    200: '#E4CC90',   // E4CC90 (duplicate)
                    300: '#EAE0C8',   // EAE0C8
                    400: '#E4CC90',   // E4CC90 (duplicate)
                    500: '#A08230',   // A08230
                    600: '#B29136',   // B29136
                    700: '#B59849',   // B59849
                    800: '#BFA45B',   // BFA45B
                    900: '#AA9761',   // AA9761
                    950: '#CEA53E',   // CEA53E
                    1000: '#EDD9A6',  // EDD9A6
                },

                // Venues Colors
                venues: {
                    50: '#F5EDE5',    // F5EDE5
                    100: '#DCD2C6',   // DCD2C6
                    200: '#D3CAC0',   // D3CAC0
                    300: '#DCD2BE',   // DCD2BE
                    400: '#ADA788',   // ADA788
                    500: '#AFA292',   // AFA292
                    600: '#AEA59B',   // AEA59B
                    700: '#958C82',   // 958C82
                    800: '#776E64',   // 776E64
                    900: '#544B42',   // 544B42
                },

                // About Us Colors
                aboutUs: {
                    50: '#B4BFE5',    // B4BFE5
                    100: '#E7EEFA',   // E7EEFA
                    200: '#D4DDFC',   // D4DDFC
                    300: '#C4CEF0',   // C4CEF0
                    400: '#9BA7CF',   // 9BA7CF
                    500: '#46537A',   // 46537A
                    600: '#8792BB',   // 8792BB
                    700: '#9BA7CF',   // 9BA7CF (duplicate)
                    800: '#E1EBFB',   // E1EBFB
                },

                // Education Colors
                education: {
                    50: '#D2ECE6',    // D2ECE6
                    100: '#AFD8CF',   // AFD8CF
                    200: '#B3D2CB',   // B3D2CB
                    300: '#D2ECE6',   // D2ECE6 (duplicate)
                    400: '#507C77',   // 507C77
                    500: '#80ACA2',   // 80ACA2
                },



            },
            boxShadow : {
                "primary" : "0px 4px 4px rgba(0, 0, 0, 0.25)",
            },
            spacing: {
                "2.5": `${2.5 *0.25}rem`,
                "3.5": `${2.5 *0.25}rem`,
                "7.5" : `${7.5 *0.25}rem`,
                "10" :  `${10 *0.25}rem`,
                "11" :  `${11 *0.25}rem`,
                "12" :  `${12 *0.25}rem`,
                "12.5" :  `${12.5 *0.25}rem`,
                "14" :  `${14 *0.25}rem`,
                "15" :  `${15 *0.25}rem`,
                "18" :  `${18 *0.25}rem`,
                "20" :  `${20 *0.25}rem`,
                "25" :  `${25 *0.25}rem`,
                "30" :  `${30 *0.25}rem`,
            },
            fontFamily: {
                main: ["Work Sans", "sans-serif"],
                hebrew: ["Heebo", "sans-serif"],
            },
            fontSize: {
                "main": ["1rem"],
                "main-mobile": ["1rem", 1.6],

                "h1": ["45px"],
                "h1-mobile": ["30px", "1.1"],
                "h2": ["2.25rem", "1.25"],
                "h2-mobile": ["1.75rem", "1"],


                "btn-large" : ["1.375rem", "1.5"],
                "32" :["2rem"],
                "30" :["1.875rem"],
                "24" :["1.5rem"],
                "22" :["1.375rem"],
                "20" :["1.25rem"],
                "18" :["1.125rem"],
                "large": ["24px"],
                "large-mobile": ["18px", "1.5"],

                "subtitle": ["18px"],
            },
            container: {
                center: true,
                screens: {
                    sm: '100%',
                    md: '100%',
                    lg: '100%',
                    'xl': '100%',
                    '2xl': '1600px',
                },
                padding: {
                    DEFAULT: '1.25rem',
                    sm: '1.25rem',
                    lg: '1rem',
                    xl: '1rem',
                    '2xl': '2rem',
                },
            },
        },
    },

    variants: {
        extend: {},
    },

    plugins: [
        function({ addUtilities }) {
            const cardUtilities = {
                'mosaics-header' : {
                    '@apply text-[1.5em] lg:text-[2rem] 2xl:text-[2.5rem] leading-[1.15] uppercase -tracking-[1px]': {},
                },

                '.mosaic-xl': {
                    '@apply text-[1.5em]  lg:text-[1.75rem] xl:text-[2rem] 2xl:text-[2.5rem] leading-[1.15] uppercase  -tracking-[1px]': {},
                },
                '.mosaic-lg': {
                    '@apply text-[1.375em] lg:text-[1.75rem] 2xl:text-[2.375rem] leading-[1.15] uppercase  -tracking-[1px]': {},
                },
                '.mosaic-md': {
                    '@apply text-[1.375em] lg:text-[2rem] 2xl:text-[2.25rem] leading-[1.15] uppercase  -tracking-[1px]': {},
                },
                '.mosaic-sm': {
                    '@apply text-[1.375em] lg:text-[2rem] 2xl:text-[2rem] leading-[1.15] uppercase  -tracking-[1px]': {},
                },

                '.mainSection' : {
                    '@apply pb-20 lg:pb-40': {},
                },


                '.btn-wide': {
                    '@apply w-[300px] py-4 px-10': {},
                },
            }

            addUtilities(cardUtilities)
        }
    ],
}

//
// // Mosaics
// "m-sm-mobile" : ["1.5em", "1.25" ],
//     "m-sm" : ["2rem" ],
//     "m-md-mobile" : ["2.165rem", "1.25" ],
//     "m-md" : ["2.125rem", "1.25" ],
//     "m-lg-mobile" : ["2rem", "1.25" ],
//     "m-lg" : ["2.25rem" ],
