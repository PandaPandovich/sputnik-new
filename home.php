<?php
/**
 * Template Name: Владельцам (Блог)
 * Description: Страница со списком записей блога с пагинацией.
 *
 * @package sputnik-plus
 */

get_header();

$paged = get_query_var('paged') ? get_query_var('paged') : 1;

$blog_query = new WP_Query([
	'post_type' => 'post',
	'posts_per_page' => 6,
	'paged' => $paged,
	'post_status' => 'publish',
	'orderby' => 'date',
	'order' => 'DESC',
]);

get_template_part('template-parts/blog-archive', null, [
	'query' => $blog_query,
	'title' => 'Все что нужно о вашем питомце',
	'breadcrumbs' => [
		['url' => home_url('/'), 'title' => 'Главная'],
		['title' => get_the_title() ?: 'Владельцам'],
	],
]);

get_footer();
