const FastGlob = require("fast-glob");
const mix = require("laravel-mix");
mix.webpackConfig({
    output: {
        iife: false,
    },
});

mix.js("node_modules/chart.js/dist/chart.umd.js", "public/js");
mix.inProduction() && mix.version();

FastGlob.sync("resources/js/customJSFiles/**/*.js").forEach((path) =>
    mix.js(path, path.replace("resources", "public"))
);
