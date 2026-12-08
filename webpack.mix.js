let mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/assets/js/app.js', 'public/js')
   .sass('resources/assets/sass/app.scss', 'public/css')
   .scripts(['resources/assets/js/jquery.outerHtml.min.js', 'resources/assets/js/jquery.form.min.js', 'resources/assets/js/admin.js'],'public/js/admin.js')
   .styles(['resources/assets/sass/responsive-tabs.css'],'public/css/theme.css').sourceMaps();

//    .scripts(['resources/assets/js/jquery.backstretch.min.js'],'public/js/theme.js')
