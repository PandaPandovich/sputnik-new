<?php
/**
 * Список записей блога: страница «Владельцам» и её разделы (рубрики).
 *
 * @package sputnik-plus
 *
 * @var array $args {
 *     @type WP_Query $query       Запрос с записями.
 *     @type string   $title       Заголовок H1.
 *     @type string   $description Описание раздела (HTML), необязательно.
 *     @type array    $breadcrumbs Пункты хлебных крошек.
 *     @type int      $term_id     ID текущей рубрики, 0 — все записи.
 * }
 */

$blog_query  = $args['query'];
$term_id     = (int) ($args['term_id'] ?? 0);
$description = $args['description'] ?? '';
$paged       = max(1, (int) get_query_var('paged'));

$blog_sections = get_categories(['hide_empty' => true]);
?>

<section class="blog-archive">
	<div class="container">
		<?php sputnik_plus_breadcrumbs($args['breadcrumbs']); ?>
		<h1 class="blog-archive__title"><?php echo esc_html($args['title']); ?></h1>

		<?php if ($description && 1 === $paged): ?>
			<div class="blog-archive__description"><?php echo wp_kses_post($description); ?></div>
		<?php endif; ?>

		<?php if ($blog_sections): ?>
			<nav class="blog-archive__filter" aria-label="Разделы блога">
				<a href="<?php echo esc_url(sputnik_plus_get_blog_url()); ?>"
					class="blog-archive__filter-item<?php echo $term_id ? '' : ' is-active'; ?>"
					<?php echo $term_id ? '' : 'aria-current="page"'; ?>>Все</a>
				<?php foreach ($blog_sections as $section): ?>
					<?php $is_active = $term_id === $section->term_id; ?>
					<a href="<?php echo esc_url(get_term_link($section)); ?>"
						class="blog-archive__filter-item<?php echo $is_active ? ' is-active' : ''; ?>"
						<?php echo $is_active ? 'aria-current="page"' : ''; ?>><?php echo esc_html($section->name); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ($blog_query->have_posts()): ?>
			<div class="blog-archive__grid">
				<?php while ($blog_query->have_posts()):
					$blog_query->the_post(); ?>
					<article class="blog-archive__card">
						<div class="blog-archive__card-image">
							<?php if (has_post_thumbnail()): ?>
								<?php the_post_thumbnail('medium_large', ['class' => 'blog-archive__card-img']); ?>
							<?php endif; ?>
						</div>
						<div class="blog-archive__card-content">
							<span class="blog-archive__card-date"><?php echo get_the_date('j F Y'); ?></span>
							<h2 class="blog-archive__card-heading"><?php the_title(); ?></h2>
							<p class="blog-archive__card-text"><?php echo get_the_excerpt(); ?></p>
							<a href="<?php the_permalink(); ?>" class="blog-archive__card-link">Читать статью</a>
						</div>
					</article>
				<?php endwhile;
				wp_reset_postdata(); ?>
			</div>

			<?php
			$pagination = paginate_links([
				'total' => $blog_query->max_num_pages,
				'current' => $paged,
				'prev_text' => '&lsaquo;',
				'next_text' => '&rsaquo;',
				'type' => 'list',
			]);

			if ($pagination):
				?>
				<nav class="blog-archive__pagination">
					<?php echo $pagination; ?>
				</nav>
			<?php endif; ?>

		<?php else: ?>
			<p class="blog-archive__empty"><?php echo $term_id ? 'В этом разделе пока нет записей.' : 'Записей пока нет.'; ?></p>
		<?php endif; ?>
	</div>
</section>
