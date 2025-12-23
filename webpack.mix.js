const mix = require('laravel-mix');


//,
mix.setPublicPath('dist')
   .js('assets/js/main.js', 'js')
    // .postCss('assets/css/styles.css', 'css')
    .sass('assets/css/styles.scss', 'css')
    .sass('assets/css/editor.scss', 'css')
    .options({
        stats: { children: true },
        processCssUrls: false,
        postCss: [
            require('tailwindcss'),
            require('autoprefixer'),
        ]
    })

    // .postCss('assets/css/editor.css', 'css')
    // .postCss('assets/css/styles.css', 'dist/css')
    // .options({
    //     processCssUrls: false
    // })
    .sourceMaps()
    .webpackConfig({
        watchOptions: {
            ignored: /(dist|node_modules|vendor)/,
        }
    })
    ;

// Copy images
mix.copyDirectory('assets/images', 'images/assets');

// BrowserSync for development
if (mix.inProduction()) {
    mix.version();
} else {
    mix.options({
        hmrOptions: {
            host: 'localhost',
            port: 8080
        }
    });
}
