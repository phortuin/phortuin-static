'use strict';

var paths = {
	assets: 'wwwroot/app/assets/',
	content: 'content/',
	dist: 'wwwroot/public/',
	dist_css: 'wwwroot/public/css',
	dist_js: 'wwwroot/public/js',
	src: 'wwwroot/app/',
	src_less: 'wwwroot/app/less/'
};

var handlers = {};

// PLUGINS

var autoprefixer = require('gulp-autoprefixer');
var concat = require('gulp-concat');
var del = require('del');
var eslint = require('gulp-eslint');
var gulp = require('gulp');
var gzip = require('gulp-gzip');
var less = require('gulp-less');
var minifyCss = require('gulp-minify-css');
var newer = require('gulp-newer');
var plumber = require('gulp-plumber');
var sourcemaps = require('gulp-sourcemaps');
var shell = require('gulp-shell');
var uglify = require('gulp-uglify');

// MAIN TASKS

gulp.task('build', ['build:clean', 'build:all']);
gulp.task('default', ['build']);
gulp.task('watch', watch);

// SUB TASKS

gulp.task('build:all', ['build:css', 'build:js', 'build:assets', 'build:pages']);
gulp.task('build:assets', buildAssets);
gulp.task('build:clean', buildClean);
gulp.task('build:css', buildCss);
gulp.task('build:js', buildJs);
gulp.task('build:pages', shell.task(['php build.php'], { cwd: 'wwwroot' }));

// HANDLER FUNCTIONS

/**
 * Basic error handler; puts message to the screen, stops the stream
 * @param {Object} error - Error event
 */
handlers.onStreamError = function(error) {
	console.error(error.message);
	this.emit('end');
};

// TASK FUNCTIONS

/**
 * Copies new(er) files in assets folder to dist folder
 *
 * - Newer  Checks source file’s modified date against same file in dist folder.
 *      This lightens the load during the build and, more importantly,
 *      the watch task.
 *
 * @return {Stream}
 */
function buildAssets() {
	return gulp.src(paths.assets + '**/*')
		.pipe(newer(paths.dist + 'assets/'))
		.pipe(gulp.dest(paths.dist + 'assets/'));
}

/**
 * Cleans the build (meaning: deletes dist folder)
 * Note the 'sync' property, preventing issues with async writing to the dist
 * folder while it is being deleted
 */
function buildClean() {
	del.sync([
		paths.dist + 'fonts',
		paths.dist + 'images'
	]);
}

/**
 * Builds CSS from LESS files and writes to dist folder
 * Note that all LESS files are included manually in `index.less`
 *
 * - Plumber       Makes sure LESS errors don't result in the watcher crashing
 * - Sourcemaps    Writes external source map file in same folder as CSS
 * - Less          Compiles LESS into CSS; on error, outputs error message and
 *                 ends stream without watcher crashing
 * - Autoprefixer  Prefixes some CSS properties for older/incompatible browsers
 * - MinifyCss     Minifies CSS to reduce file size
 * - GZip          GZips CSS so it can be copied to S3 (will also gzip the .map
 * 				   file, don’t need it but doesn’t hurt either)
 *
 * @return {Stream}
 */
function buildCss() {
	return gulp.src(paths.src_less + 'index.less')
		.pipe(plumber())
		.pipe(sourcemaps.init())
		.pipe(less())
		.on('error', handlers.onStreamError)
		.pipe(autoprefixer({ browsers: ['> 1%', 'last 2 versions', 'ie >= 8'] }))
		.pipe(minifyCss())
		.pipe(sourcemaps.write('./'))
		.pipe(gulp.dest(paths.dist_css))
		.pipe(gzip())
		.pipe(gulp.dest(paths.dist_css));
}

/**
 * Builds JS and writes to dist folder
 *
 * - ESLint       Lints against .eslintrc rules
 * - Sourcemaps   Writes external source map file in same folder as JS
 * - Concat       Concatenates streams in one output file
 * - Uglify       Uglifies (minification/simplification) JS
 * - GZip         Gzips; same as for `buildCss` task
 *
 * @return {Stream}
 */
function buildJs() {
	return gulp.src(paths.src + '**/*.js')
		.pipe(eslint())
		.pipe(eslint.format('stylish'))
		.pipe(sourcemaps.init())
		.pipe(concat('index.js'))
		.pipe(uglify())
		.pipe(sourcemaps.write('./'))
		.pipe(gulp.dest(paths.dist_js))
		.pipe(gzip())
		.pipe(gulp.dest(paths.dist_js));
}

/**
 * Starts all the watch tasks.
 */
function watch() {
	gulp.watch(paths.assets + '**/*', ['build:assets']);
	gulp.watch(paths.src + '**/*.less', ['build:css']);
	gulp.watch(paths.src + '**/*.js', ['build:js']);
	gulp.watch([
		paths.src + '**/*.html',
		paths.src + '**/*.xml',
		paths.content + '**/*.md'
	], ['build:pages']);
}
