<?php

$viewsPath = __DIR__ . '/resources/views';
$controllersPath = __DIR__ . '/app/Http/Controllers';

function getViewsFromContent($content)
{
    $views = [];
    // Match view('view.name')
    if (preg_match_all("/view\s*\(\s*['\"](.*?)['\"]/i", $content, $matches)) {
        $views = array_merge($views, $matches[1]);
    }
    // Match @include('view.name')
    if (preg_match_all("/@include\s*\(\s*['\"](.*?)['\"]/i", $content, $matches)) {
        $views = array_merge($views, $matches[1]);
    }
    // Match @extends('view.name')
    if (preg_match_all("/@extends\s*\(\s*['\"](.*?)['\"]/i", $content, $matches)) {
        $views = array_merge($views, $matches[1]);
    }
    // Match <x-component-name
    if (preg_match_all("/<x-([\w\.\-]+)/i", $content, $matches)) {
        // This is harder to map directly to files, skipping for now as it's advanced
    }
    return array_unique($views);
}

function viewExists($viewName)
{
    global $viewsPath;
    $path = $viewsPath . '/' . str_replace('.', '/', $viewName) . '.blade.php';
    return file_exists($path);
}

function getFiles($dir)
{
    $files = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $files[] = $file->getPathname();
        }
    }
    return $files;
}

$files = array_merge(
    getFiles($viewsPath),
    getFiles($controllersPath)
);

echo "Checking " . count($files) . " files for missing views...\n";

foreach ($files as $file) {
    // Skip this script itself if inside
    if (realpath($file) == realpath(__FILE__)) continue;

    $content = file_get_contents($file);
    $declaredViews = getViewsFromContent($content);

    foreach ($declaredViews as $view) {
        // Skip dynamic views (containing variables)
        if (strpos($view, '$') !== false) {
            continue;
        }

        if (!viewExists($view)) {
            echo "Missing view: [{$view}] referenced in " . str_replace(__DIR__, '', $file) . "\n";
        }
    }
}

echo "Done.\n";
