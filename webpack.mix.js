const FastGlob = require("fast-glob");
const mix = require("laravel-mix");
mix.webpackConfig({
    output: {
        iife: false,
    },
});
//jquery
// mix.js('node_modules/jquery/dist/jquery.min.js', 'public/js');

//chart.js
mix.js("node_modules/chart.js/dist/chart.umd.js", "public/js");

//bootstrap
// mix.js("node_modules/bootstrap/dist/js/bootstrap.bundle.min.js", "public/js");
// mix.css("node_modules/bootstrap/dist/css/bootstrap.min.css", "public/css");

mix.inProduction() && mix.version();

FastGlob.sync("resources/js/customJSFiles/**/*.js").forEach((path) =>
    mix.js(path, path.replace("resources", "public"))
);
