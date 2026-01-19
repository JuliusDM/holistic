<?php
/**
 * Content Helper Functions
 * Loads content from JSON and provides helper functions
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function loadContent() {
    static $content = null;
    if ($content === null) {
        $file = __DIR__ . '/../content/content.json';
        $content = json_decode(file_get_contents($file), true);
    }
    return $content;
}

function getSite() {
    return loadContent()['site'];
}

function getPage($page) {
    return loadContent()['pages'][$page] ?? [];
}

function img($path) {
    if (empty($path)) return '';
    if (strpos($path, 'http') === 0) {
        return htmlspecialchars($path, ENT_QUOTES);
    }
    // Don't prepend content/ if path already starts with content/ or public/
    if (strpos($path, 'content/') === 0 || strpos($path, 'public/') === 0) {
        return htmlspecialchars($path, ENT_QUOTES);
    }
    return 'content/' . htmlspecialchars($path, ENT_QUOTES);
}

function e($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function getBlog() {
    $blog = loadContent()['blog'] ?? [];
    // Filter to only published posts and sort by date descending
    $published = array_filter($blog, function($post) {
        return !empty($post['published']);
    });
    usort($published, function($a, $b) {
        return strtotime($b['date'] ?? 0) - strtotime($a['date'] ?? 0);
    });
    return $published;
}

function is_admin() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function cms_edit($key, $type = 'text') {
    if (!is_admin()) return '';
    return 'data-cms-key="' . htmlspecialchars($key, ENT_QUOTES) . '" data-cms-type="' . htmlspecialchars($type, ENT_QUOTES) . '" contenteditable="true" spellcheck="false"';
}
