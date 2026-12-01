<?php 
global $OPTIONS;
 ?>
 <?php if(is_archive()  || is_single()): ?></div><?php endif; ?>
 <div class="push"></div>
 </div>
 <footer id="footer" itemscope itemtype="https://schema.org/LocalBusiness">
	<meta itemprop="name" content="<?php bloginfo('name'); ?>">
	<div class="container">
		<nav class="nav-main">
			<?php wp_nav_menu(array( 'theme_location' => 'footer', 'menu_class' => 'menu-footer')) ?>
		</nav>
		<?php wp_nav_menu(array( 'theme_location' => 'social', 'menu_class' => 'menu-social')) ?>
		
		<div class="footer-contact" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
			<?php if (!empty($OPTIONS['phone'])): ?>
			<span>
				<i class="icon-phone"></i>
				<a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $OPTIONS['phone']); ?>" itemprop="telephone">
					<?php echo esc_html($OPTIONS['phone']); ?>
				</a>
			</span>
			<?php endif; ?>
			
			<?php if (!empty($OPTIONS['address'])): ?>
			<span>
				<i class="icon-location"></i>
				<span itemprop="streetAddress"><?php echo esc_html($OPTIONS['address']); ?></span>
				<?php if (!empty($OPTIONS['city'])): ?>
					<meta itemprop="addressLocality" content="<?php echo esc_attr($OPTIONS['city']); ?>">
				<?php endif; ?>
				<?php if (!empty($OPTIONS['country'])): ?>
					<meta itemprop="addressCountry" content="<?php echo esc_attr($OPTIONS['country']); ?>">
				<?php endif; ?>
			</span>
			<?php endif; ?>
			
			<?php if (!empty($OPTIONS['email'])): ?>
			<span>
				<i class="icon-mail"></i>
				<a href="mailto:<?php echo esc_attr($OPTIONS['email']); ?>" itemprop="email">
					<?php echo esc_html($OPTIONS['email']); ?>
				</a>
			</span>
			<?php endif; ?>
			
			<?php if (!empty($OPTIONS['opening_hours'])): ?>
			<span>
				<i class="icon-clock"></i>
				<?php echo esc_html($OPTIONS['opening_hours']); ?>
				<meta itemprop="openingHours" content="<?php echo esc_attr($OPTIONS['opening_hours']); ?>">
			</span>
			<?php endif; ?>
		</div>
		
		<?php 
		// Mostrar Google Reviews si están configurados
		if (function_exists('gp_google_reviews_widget')) {
			echo gp_google_reviews_widget();
		}
		?>
		
		<small>© <?php echo date('Y'); ?> <em><?php bloginfo('name') ?> - <?php bloginfo('description') ?></em></small>
		<p class="optimus"><a href="http://optimus3d.com" target="_blank" rel="noopener" title="Desarrollado por Optimus"><i class="icon-logo-optimus"></i></a></p>
	</div>
</footer>



<a target="_blank" href="https://wa.me/573162543028?text=<?php echo urlencode('Hola, necesito asesoría en lo referente a accesorios, equipos y consumibles para piscinas') ?>" id="whatsapp" title="Escríbenos vía WhatsApp"><img src="<?php bloginfo('template_url') ?>/img/whatsapp-logo.png" alt=""></a>
<span class="w"></span>
<?php wp_footer(); ?>
<?php if(LOCALHOST): ?>
<script>document.write('<script src="http://' + (location.host || 'localhost').split(':')[0] + ':35729/livereload.js?snipver=1"></' + 'script>')</script>
<?php endif ?>
</body>
</html>