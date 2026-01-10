<?php

use Illuminate\Support\Facades\File;

require __DIR__ . '/vendor/autoload.php';

$viewsPath = __DIR__ . '/resources/views';
$controllersPath = __DIR__ . '/app/Http/Controllers';

function getViewsFromContent($content) {
    $views = [];
    // Match view('view.name')
    if (preg_match_all("/view\(['\"](.*?)['\"]/i", $content, $matches)) {
        $views = array_merge($views, $matches[1]);
    }
    // Match @include('view.name')
    if (preg_match_all("/@include\(['\"](.*?)['\"]/i", $content, $matches)) {
        $views = array_merge($views, $matches[1]);
    }
    // Match @extends('view.name')
    if (preg_match_all("/@extends\(['\"](.*?)['\"]/i", $content, $matches)) {
        $views = array_merge($views, $matches[1]);
    }
    return $views;
}

function viewExists($viewName) {
    global $viewsPath;
    $path = $viewsPath . '/' . str_replace('.', '/', $viewName) . '.blade.php';
    return file_exists($path);
}

$files = array_merge(
    File::allFiles($viewsPath),
    File::allFiles($controllersPath)
);

echo "Checking for missing views...\n";

foreach ($files as $file) {
    $content = file_get_contents($file->getPathname());
    $declaredViews = getViewsFromContent($content);

    foreach ($declaredViews as $view) {
        if (!viewExists($view)) {
            echo "Missing view: [{$view}] referenced in " . $file->getRelativePathname() . "\n";
        }
    }
}

echo "Done.\n";
