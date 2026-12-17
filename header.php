<?php 

if(is_account_page()){
	wp_redirect('/facturas/');
}

global $OPTIONS;
$body_class = '';
$page_key = '';
if(is_page()){
	global $post;
	$body_class = 'page-'.$post->post_name;
}
$uri_parts = explode('?', $_SERVER['REQUEST_URI'], 2);
$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$uri_parts[0]";
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js is-mobile">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#007bff">
<meta name="format-detection" content="telephone=no">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,400..700;1,400..700&amp;display=swap" rel="stylesheet">
<?php wp_head(); ?>
<script>
	var BLOG_URL = '<?php bloginfo('url') ?>';
	var TEMPLATE_URL = '<?php bloginfo('template_url') ?>';
	var AJAX_URL = '/wp-admin/admin-ajax.php';
	var ACTUAL_LINK = '<?php echo $actual_link ?>';
</script>
<?php if(PRODUCTION): ?>
	<?php /* UA-119386271-1 retirado: GA Universal dejó de procesar datos en jul-2023.
	   La librería gtag.js real y el envío a GA4 los provee el Google Tag GT-PBN5ZH43
	   (inyectado por plugin, no por el tema). Se conserva el stub gtag()/dataLayer para
	   que los eventos del tema (p.ej. whatsapp_click) queden encolados. */ ?>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());
	</script>
<?php endif ?>
</head>
<body <?php body_class($body_class); ?> id="body">
<?php wp_body_open(); ?>
	<div id="page">
		<header id="header" class="gp-masthead">
			<div class="gp-masthead__utility">
				<div class="container gp-masthead__utility-inner">
					<?php if (!empty($OPTIONS['address'])): ?>
						<span class="gp-masthead__address"><i class="icon-location" aria-hidden="true"></i><?php echo esc_html($OPTIONS['address']); ?></span>
					<?php endif; ?>
					<?php if (!empty($OPTIONS['phone']) || !empty($OPTIONS['email'])): ?>
						<div class="gp-masthead__contact-carousel" data-gp-carousel>
							<div class="gp-masthead__contact" id="gp-header-contact" data-gp-carousel-track>
								<?php if (!empty($OPTIONS['phone'])): ?>
									<a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $OPTIONS['phone'])); ?>"><i class="icon-phone" aria-hidden="true"></i><span><?php echo esc_html($OPTIONS['phone']); ?></span></a>
								<?php endif; ?>
								<?php if (!empty($OPTIONS['email'])): ?>
									<a href="mailto:<?php echo esc_attr($OPTIONS['email']); ?>"><i class="icon-mail" aria-hidden="true"></i><span><?php echo esc_html($OPTIONS['email']); ?></span></a>
								<?php endif; ?>
							</div>
							<div class="gp-carousel__controls" hidden>
								<button type="button" data-previous aria-controls="gp-header-contact" aria-label="<?php esc_attr_e('Contacto anterior', 'global'); ?>"></button>
								<button type="button" data-next aria-controls="gp-header-contact" aria-label="<?php esc_attr_e('Siguiente contacto', 'global'); ?>"></button>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<div class="container gp-masthead__inner">
				<a class="gp-masthead__logo" href="<?php echo esc_url(home_url('/')); ?>">
					<img src="<?php echo esc_url(get_theme_file_uri('/img/logo.png')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="200" height="60">
				</a>
				<button class="gp-disclosure gp-masthead__toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" hidden>
					<span class="gp-masthead__menu-icon" aria-hidden="true"></span>
					<?php esc_html_e('Menú', 'global'); ?>
				</button>
				<nav id="primary-navigation" data-submenu-label="<?php esc_attr_e('Submenú', 'global'); ?>" aria-label="<?php esc_attr_e('Menú principal', 'global'); ?>">
					<?php wp_nav_menu(array(
						'theme_location' => 'primary',
						'menu_class' => 'gp-navigation',
						'container' => false,
					)); ?>
				</nav>
				<div class="gp-masthead__search">
					<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
						<label>
							<span class="screen-reader-text"><?php esc_html_e('Buscar en el sitio', 'global'); ?></span>
							<input class="search-field" type="search" name="s" value="<?php echo esc_attr(get_search_query(false)); ?>" placeholder="<?php esc_attr_e('Buscar …', 'global'); ?>">
						</label>
						<button class="search-submit" type="submit" aria-label="<?php esc_attr_e('Buscar', 'global'); ?>"><span class="icon-search" aria-hidden="true"></span></button>
					</form>
				</div>
			</div>
		</header>
		<?php if(is_archive() || is_single()): ?><div class="container"><?php endif; ?>