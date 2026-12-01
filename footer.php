<?php
global $OPTIONS;
?>
<?php if(is_archive() || is_single()): ?></div><?php endif; ?>
</div>

<footer id="footer" class="gp-footer" itemscope itemtype="https://schema.org/LocalBusiness">
	<meta itemprop="name" content="<?php bloginfo('name'); ?>">
	<div class="container">
		<div class="gp-footer__grid">

			<!-- Columna: marca -->
			<div class="gp-footer__col gp-footer__brand">
				<p class="gp-footer__brand-name"><?php bloginfo('name'); ?></p>
				<p class="gp-footer__brand-text">Importadora y comercializadora de productos y equipos afines al agua: piscinas, spas, sauna, baño turco e hidráulica, con soporte técnico en Colombia.</p>
				<?php
				$social_menu = wp_nav_menu(array(
					'theme_location' => 'social',
					'menu_class'     => 'menu-social',
					'container'      => false,
					'fallback_cb'    => false,
					'echo'           => false,
				));
				if ($social_menu): ?>
					<div class="gp-footer__social"><?php echo $social_menu; ?></div>
				<?php endif; ?>
			</div>

			<!-- Columna: categorías (enlazado interno / SEO) -->
			<div class="gp-footer__col">
				<h2 class="gp-footer__title">Categorías</h2>
				<ul class="gp-footer__links">
					<?php
					$gp_cats = get_terms(array(
						'taxonomy'   => 'product_cat',
						'parent'     => 0,
						'hide_empty' => true,
						'number'     => 8,
						'orderby'    => 'count',
						'order'      => 'DESC',
					));
					if (!is_wp_error($gp_cats) && !empty($gp_cats)):
						foreach ($gp_cats as $cat):
							if (strtolower($cat->slug) === 'uncategorized' || strtolower($cat->slug) === 'sin-categoria') continue;
							$link = get_term_link($cat);
							if (is_wp_error($link)) continue; ?>
							<li><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($cat->name); ?></a></li>
						<?php endforeach;
					endif; ?>
				</ul>
			</div>

			<!-- Columna: soporte (menú footer existente) -->
			<div class="gp-footer__col">
				<h2 class="gp-footer__title">Soporte</h2>
				<nav class="nav-main" aria-label="Soporte">
					<?php wp_nav_menu(array(
						'theme_location' => 'footer',
						'menu_class'     => 'menu-footer gp-footer__links',
						'container'      => false,
						'fallback_cb'    => false,
					)); ?>
				</nav>
			</div>

			<!-- Columna: contacto (NAP + schema) -->
			<div class="gp-footer__col">
				<h2 class="gp-footer__title">Contacto</h2>
				<div class="gp-footer__contact" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
					<?php if (!empty($OPTIONS['phone'])): ?>
					<span>
						<i class="icon-phone"></i>
						<a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $OPTIONS['phone']); ?>" itemprop="telephone"><?php echo esc_html($OPTIONS['phone']); ?></a>
					</span>
					<?php endif; ?>

					<?php if (!empty($OPTIONS['address'])): ?>
					<span>
						<i class="icon-location"></i>
						<span itemprop="streetAddress"><?php echo esc_html($OPTIONS['address']); ?></span>
						<?php if (!empty($OPTIONS['city'])): ?><meta itemprop="addressLocality" content="<?php echo esc_attr($OPTIONS['city']); ?>"><?php endif; ?>
						<?php if (!empty($OPTIONS['country'])): ?><meta itemprop="addressCountry" content="<?php echo esc_attr($OPTIONS['country']); ?>"><?php endif; ?>
					</span>
					<?php endif; ?>

					<?php if (!empty($OPTIONS['email'])): ?>
					<span>
						<i class="icon-mail"></i>
						<a href="mailto:<?php echo esc_attr($OPTIONS['email']); ?>" itemprop="email"><?php echo esc_html($OPTIONS['email']); ?></a>
					</span>
					<?php endif; ?>

					<?php if (!empty($OPTIONS['opening_hours'])): ?>
					<span>
						<i class="icon-clock"></i>
						<span><?php echo esc_html($OPTIONS['opening_hours']); ?></span>
						<meta itemprop="openingHours" content="<?php echo esc_attr($OPTIONS['opening_hours']); ?>">
					</span>
					<?php endif; ?>
				</div>

				<?php if (function_exists('gp_google_reviews_widget')): ?>
					<div class="gp-footer__reviews"><?php echo gp_google_reviews_widget(); ?></div>
				<?php endif; ?>
			</div>

		</div><!-- /grid -->

		<div class="gp-footer__bottom">
			<small>© <?php echo date('Y'); ?> <em><?php bloginfo('name'); ?> — <?php bloginfo('description'); ?></em></small>
			<p class="optimus"><a href="http://optimus3d.com" target="_blank" rel="noopener" title="Desarrollado por Optimus"><i class="icon-logo-optimus"></i></a></p>
		</div>
	</div>
</footer>

<a target="_blank" href="https://wa.me/573162543028?text=<?php echo urlencode('Hola, necesito asesoría en lo referente a accesorios, equipos y consumibles para piscinas') ?>" id="whatsapp" title="Escríbenos vía WhatsApp"><img src="<?php bloginfo('template_url') ?>/img/whatsapp-logo.png" alt="WhatsApp"></a>
<span class="w"></span>
<?php wp_footer(); ?>
<?php if(LOCALHOST): ?>
<script>document.write('<script src="http://' + (location.host || 'localhost').split(':')[0] + ':35729/livereload.js?snipver=1"></' + 'script>')</script>
<?php endif ?>
</body>
</html>
