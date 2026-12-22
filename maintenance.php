<?php
/**
 * Заглушка режима обслуживания.
 *
 * Подключается из sputnik_maintenance_redirect() — отдельный документ без
 * header.php/footer.php: меню и поиск ведут на закрытые страницы.
 *
 * @package sputnik-plus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$theme_uri  = get_template_directory_uri();
$style_path = get_template_directory() . '/build/styles/main.css';
$style_ver  = file_exists( $style_path ) ? filemtime( $style_path ) : SPUTNIK_PLUS_VERSION;

$phone      = '+7 (495) 445-01-20';
$phone_href = 'tel:' . preg_replace( '/[^\d+]/', '', $phone );
$worktime   = '9:00–21:00, без выходных';
$clinics    = [ 'ул. Шереметьевская, 34', 'Алтуфьевское шоссе, 48, к.2' ];
?>
<!DOCTYPE html>
<html lang="ru">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="robots" content="noindex, nofollow">
	<title><?php echo esc_html( get_bloginfo( 'name' ) ); ?> — сайт скоро вернётся</title>
	<link rel="stylesheet" href="<?php echo esc_url( $theme_uri . '/build/styles/main.css?ver=' . $style_ver ); ?>">
	<?php wp_site_icon(); ?>
</head>

<body>
	<div class="maintenance">
		<header class="maintenance__header">
			<div class="container">
				<div class="maintenance__header-row">
					<span class="maintenance__logo">
						<img src="<?php echo esc_url( $theme_uri . '/build/img/logo.png' ); ?>" alt="Ветеринарная клиника «Спутник»">
						<span class="maintenance__logo-text"><?php echo esc_html( $worktime ); ?></span>
					</span>
					<a href="<?php echo esc_attr( $phone_href ); ?>" class="maintenance__header-phone"><?php echo esc_html( $phone ); ?></a>
				</div>
			</div>
		</header>

		<main class="maintenance__main">
			<div class="container">
				<div class="maintenance__content">
					<span class="maintenance__badge">
						<span class="maintenance__badge-dot"></span>
						Технические работы
					</span>
					<h1 class="maintenance__title">Сайт восстанавливается и&nbsp;скоро вернётся</h1>
					<p class="maintenance__text">
						Мы проводим технические работы, чтобы сайт стал ещё удобнее. Клиники при этом работают
						в обычном режиме — позвоните нам, и мы ответим на все вопросы и запишем вашего питомца на приём.
					</p>
					<div class="maintenance__actions">
						<a href="<?php echo esc_attr( $phone_href ); ?>" class="maintenance__button">Записаться по телефону</a>
						<div class="maintenance__phone">
							<a href="<?php echo esc_attr( $phone_href ); ?>"><?php echo esc_html( $phone ); ?></a>
							<span><?php echo esc_html( $worktime ); ?></span>
						</div>
					</div>
					<div class="maintenance__clinics">
						<?php foreach ( $clinics as $address ) : ?>
							<div class="maintenance__clinic">
								<span class="maintenance__clinic-label">Клиника</span>
								<p class="maintenance__clinic-address"><?php echo esc_html( $address ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</main>

		<footer class="maintenance__footer">
			<div class="container">
				<div class="maintenance__footer-row">
					<span>© Ветеринарная клиника «Спутник»</span>
					<span>Приносим извинения за временные неудобства</span>
				</div>
			</div>
		</footer>
	</div>
</body>

</html>
