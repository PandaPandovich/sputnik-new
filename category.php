<?php
/**
 * Раздел блога (рубрика): /vladelcam/<рубрика>/.
 *
 * @package sputnik-plus
 */

get_header();

$term = get_queried_object();
$blog_page_id = sputnik_plus_get_blog_page_id();

get_template_part('template-parts/blog-archive', null, [
	'query' => $GLOBALS['wp_query'],
	'title' => single_cat_title('', false),
	'description' => term_description($term),
	'term_id' => $term->term_id,
	'breadcrumbs' => [
		['url' => home_url('/'), 'title' => 'Главная'],
		['url' => sputnik_plus_get_blog_url(), 'title' => $blog_page_id ? get_the_title($blog_page_id) : 'Владельцам'],
		['title' => single_cat_title('', false)],
	],
]);

get_footer();
