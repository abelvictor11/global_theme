<?php 

/**
 * Register our sidebars and widgetized areas.
 */
function arphabet_widgets_init() {
	register_sidebar(array(
		'name'          => 'Categorías Principales',
		'id'            => 'home_right_1',
		'before_widget' => '<div>',
		'after_widget'  => '</div>',
		'before_title'  => '<h2 class="rounded">',
		'after_title'   => '</h2>',
	));
}
add_action('widgets_init', 'arphabet_widgets_init');

/**
 * Adds Foo_Widget widget.
 */
class Foo_Widget extends WP_Widget {

	/**
	 * Register widget with WordPress.
	 */
	function __construct() {
		parent::__construct(
			'foo_widget', // Base ID
			esc_html__('Categoría Principal', 'text_domain'), // Name
			array('description' => esc_html__('Categoría para destacar en el home', 'global'))
		);
	}

	/**
	 * Front-end display of widget.
	 */
	public function widget($args, $instance) {
		$img_id = !empty($instance['img_id']) ? intval($instance['img_id']) : 0;
		$img = $img_id ? wp_get_attachment_image_src($img_id, 'full') : array();
		$term_id = !empty($instance['term_id']) ? intval($instance['term_id']) : 0;
		
		// Validamos el enlace del término.
		$term_link = $term_id ? get_term_link($term_id, 'product_cat') : '#';
		if (is_wp_error($term_link)) {
			$term_link = '#'; // Enlace seguro si ocurre un error.
		}
		?>
		<ul class="categorias-principales">
			<li>
				<a href="<?php echo esc_url($term_link); ?>">
					<?php if (!empty($img[0])): ?>
					<span class="img" style="background-image: url(<?php echo esc_url($img[0]); ?>)"></span>
					<?php endif; ?>
					
					<?php if (!empty($instance['title'])): ?>
					<strong><?php echo apply_filters('widget_title', $instance['title']); ?></strong>
					<?php endif; ?>
				</a>
			</li>
		</ul>
		<?php
	}

	/**
	 * Back-end widget form.
	 */
	public function form($instance) {
		$title = !empty($instance['title']) ? $instance['title'] : esc_html__('Una Categoría', 'global');
		$img_id = !empty($instance['img_id']) ? $instance['img_id'] : 0;
		$term_id = !empty($instance['term_id']) ? $instance['term_id'] : 0;
		?>
		<p>
			<label for="<?php echo $this->get_field_id('title'); ?>">Título:</label>
			<input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" 
			name="<?php echo $this->get_field_name('title'); ?>" type="text" 
			value="<?php echo esc_attr($title); ?>" />
		</p>
		<p>
			<label for="<?php echo $this->get_field_id('img_id'); ?>">ID Imagen:</label>
			<input class="widefat" id="<?php echo $this->get_field_id('img_id'); ?>" 
			name="<?php echo $this->get_field_name('img_id'); ?>" type="text" 
			value="<?php echo esc_attr($img_id); ?>" />
		</p>
		<p>
			<label for="<?php echo $this->get_field_id('term_id'); ?>">ID Categoría:</label>
			<input class="widefat" id="<?php echo $this->get_field_id('term_id'); ?>" 
			name="<?php echo $this->get_field_name('term_id'); ?>" type="text" 
			value="<?php echo esc_attr($term_id); ?>" />
		</p>
		<?php
	}

	/**
	 * Sanitize widget form values as they are saved.
	 */
	public function update($new_instance, $old_instance) {
		$instance = array();
		$instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
		$instance['img_id'] = (!empty($new_instance['img_id'])) ? intval($new_instance['img_id']) : 0;
		$instance['term_id'] = (!empty($new_instance['term_id'])) ? intval($new_instance['term_id']) : 0;
		return $instance;
	}
}

// Register Foo_Widget widget
function register_foo_widget() {
	register_widget('Foo_Widget');
}
add_action('widgets_init', 'register_foo_widget');
