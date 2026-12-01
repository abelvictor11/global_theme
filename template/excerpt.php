<?php 
$thumb_id = get_post_thumbnail_id();
$thumb = $thumb_id ? wp_get_attachment_image_src($thumb_id, 'large') : null;
$thumb_url = $thumb ? $thumb[0] : get_bloginfo('template_url') . '/img/default.jpg';
$desc = strlen($post->post_excerpt) ? $post->post_excerpt : excerptify(strip_tags($post->post_content)) ;
 ?>
<a class="card" href="<?php the_permalink() ?>">
  <span class="img card-img-top" style="background-image: url(<?php echo $thumb_url ?>)"></span>
  <div class="card-body">
    <h2 class="h4 card-title"><?php the_title() ?></h2>
    <p class="card-text"><?php echo $desc ?></p>
  </div>
</a>