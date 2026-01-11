const { src, dest, watch, series, parallel } = require('gulp');

const sourcemaps = require('gulp-sourcemaps');
const sass = require('gulp-sass')(require('sass'));
const cssnano = require('cssnano');
const babel = require('gulp-babel');
const uglify = require('gulp-uglify');
const concat = require('gulp-concat');
const plumber = require('gulp-plumber');
const notify = require('gulp-notify');
const postcss = require('gulp-postcss');
const autoprefixer = require('autoprefixer');
const browserSync = require('browser-sync').create();

const onError = function (err) {
    notify.onError({
        title:    "Gulp",
        subtitle: "Failure!",
        message:  "Error: <%= error.message %>",
        sound:    "Beep"
    })(err);
    this.emit('end');
};

// File paths
const files = { 
    cssPath: './assets/scss/**/*.*ss',
    jsHeaderPath: './assets/js/modules/*.js',
    jsPath: './assets/js/partials/*.js',
    adminJsPath: './assets/js/admin/*.js'
}

// normal css
function css() {
    return src('./assets/scss/style.scss')
        .pipe(plumber({errorHandler: onError}))
        .pipe(sourcemaps.init())
        .pipe(sass({
            quietDeps: true,  // This suppresses dependency deprecation warnings
            logger: {
                warn: function(message) {
                    if (!message.includes('deprecat')) {
                        console.warn(message);
                    }
                }
            }
        }))
        .pipe(postcss([autoprefixer(),cssnano()], {syntax:require('postcss-scss')}))
        .pipe(sourcemaps.write())
        .pipe(dest('./dist/css'))
        .pipe(notify('SCSS! (っ◕‿◕)っ'))
        .pipe(browserSync.stream());
}

// editor css
function cssEditor() {
    return src('./assets/scss/style-editor.scss')
        .pipe(plumber({errorHandler: onError}))
        .pipe(sourcemaps.init())
        .pipe(sass())
        .pipe(postcss([autoprefixer(),cssnano()], {syntax:require('postcss-scss')}))
        .pipe(sourcemaps.write())
        .pipe(dest('./'))
        .pipe(notify('Editor SCSS! ᕦ(ˇò_ó)ᕤ'));
}

// js
function js() {
    return src(files.jsPath, { sourcemaps: true })
        .pipe(plumber({errorHandler: onError}))
        .pipe(babel({
            presets: ['@babel/preset-env']
        }))
        .pipe(concat('scripts.min.js'))
        .pipe(uglify())
        .pipe(dest('./dist/js'), { sourcemaps: true })
        .pipe(notify('JavaScript Footer! (⌐■_■)'))
        .pipe(browserSync.stream());
}

// js header
function jsHeader() {
    return src(files.jsHeaderPath, { sourcemaps: true })
        .pipe(plumber({errorHandler: onError}))
        .pipe(concat('header-scripts.min.js'))
        .pipe(uglify())
        .pipe(dest('./dist/js'), { sourcemaps: true })
        .pipe(notify('JavaScript Header! (⌐□_□)'));
}

// js admin
function jsAdmin() {
    return src(files.adminJsPath, { sourcemaps: true })
        .pipe(plumber({errorHandler: onError}))
        .pipe(concat('admin-scripts.min.js'))
        .pipe(uglify())
        .pipe(dest('./dist/js'), { sourcemaps: true })
        .pipe(notify('Admin JavaScript! (づ￣ ³￣)づ'));
}

function watchTask(){
    // Add error handling to watch tasks
    const watchOptions = {
        ignoreInitial: false,
        usePolling: false,
        awaitWriteFinish: {
            stabilityThreshold: 300,
            pollInterval: 100
        }
    };

    watch(files.cssPath, watchOptions, series(css))
        .on('error', function(error) {
            console.error('Watch error:', error);
        });
        
    watch(files.cssPath, watchOptions, series(cssEditor))
        .on('error', function(error) {
            console.error('Watch error:', error);
        });
        
    watch(files.jsHeaderPath, watchOptions, series(jsHeader))
        .on('error', function(error) {
            console.error('Watch error:', error);
        });
        
    watch(files.jsPath, watchOptions, series(js))
        .on('error', function(error) {
            console.error('Watch error:', error);
        });
        
    watch(files.adminJsPath, watchOptions, series(jsAdmin))
        .on('error', function(error) {
            console.error('Watch error:', error);
        });
}

// Add a default task that includes all tasks
exports.default = series(
    parallel(css, cssEditor),
    parallel(js, jsHeader, jsAdmin),
    watchTask
);

// Add individual tasks exports for more control
exports.css = css;
exports.js = js;
exports.watch = watchTask;