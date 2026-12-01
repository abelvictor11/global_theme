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
<?php 
// Preload de imagen LCP (primer slide) solo en home
if (is_front_page()) {
    $lcp_image = gp_get_first_slide_image();
    if ($lcp_image) {
        echo '<link rel="preload" as="image" href="' . esc_url($lcp_image) . '" fetchpriority="high">' . "\n";
    }
}
?>
<link href="https://fonts.googleapis.com/css?family=Josefin+Sans:300,600&display=swap" rel="stylesheet">
<?php wp_head(); ?>
<script>
	var BLOG_URL = '<?php bloginfo('url') ?>';
	var TEMPLATE_URL = '<?php bloginfo('template_url') ?>';
	var AJAX_URL = '/wp-admin/admin-ajax.php';
	var ACTUAL_LINK = '<?php echo $actual_link ?>';
</script>
<?php if(PRODUCTION): ?>
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386271-1"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());
	  gtag('config', 'UA-119386271-1');
	</script>
<?php endif ?>
</head>
<body <?php body_class($body_class); ?> id="body">
<?php wp_body_open(); ?>
	<div id="page">
		<header id="header">
			<aside class="info">
				<div class="container">
					<button id="burger" type="button" aria-label="<?php esc_attr_e('Menú principal', 'global'); ?>" aria-controls="primary-navigation" class="btn btn-black">
						<b></b>
						<b></b>
						<b></b>
					</button>
					<p>
						<span><i class="icon-phone"></i> <?php echo $OPTIONS['phone'] ?></span>
						<span><i class="icon-location"></i><?php echo $OPTIONS['address'] ?></span>
						<span><i class="icon-mail"></i><?php echo $OPTIONS['email'] ?></span>
					</p>
					<?php get_search_form() ?>
				</div>
			</aside>
			<div class="container">		
				<a class="brand" href="<?php bloginfo('url') ?>">
					<strong><img src="<?php bloginfo('template_url') ?>/img/logo.png" alt="<?php bloginfo('name') ?>" width="200" height="60" fetchpriority="high"></strong>
				</a>
				<nav id="primary-navigation" class="nav-main" aria-label="<?php esc_attr_e('Menú principal', 'global'); ?>">
					<?php wp_nav_menu(array( 'theme_location' => 'primary', 'menu_class' => 'menu-primary')) ?>
				</nav>
			</div>
		</header>
		<?php if(is_archive() || is_single()): ?><div class="container"><?php endif; ?>