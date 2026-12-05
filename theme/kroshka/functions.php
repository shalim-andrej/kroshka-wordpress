<?php
if (!defined('ABSPATH')) { exit; }
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('html5', array('style', 'script'));
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('kroshka', get_stylesheet_uri(), array(), '3.0.0');
    wp_enqueue_script('kroshka', get_template_directory_uri() . '/assets/site.js', array(), '3.0.0', true);
});
add_filter('pre_get_document_title', function () { return 'Крошка — до крошки'; });
function kroshka_sanitize_max($value) {
    $url = esc_url_raw($value, array('https'));
    $host = strtolower((string) wp_parse_url($url, PHP_URL_HOST));
    return ($host === 'max.ru' || $host === 'www.max.ru') ? $url : 'https://max.ru/id591002056026_biz';
}
add_action('customize_register', function ($c) {
    $c->add_section('kroshka_channel', array('title' => 'Крошка: ссылка MAX', 'priority' => 30));
    $c->add_setting('kroshka_max_url', array('default' => 'https://max.ru/id591002056026_biz', 'sanitize_callback' => 'kroshka_sanitize_max'));
    $c->add_control('kroshka_max_url', array('section' => 'kroshka_channel', 'label' => 'HTTPS-ссылка на канал MAX', 'type' => 'url'));
});
