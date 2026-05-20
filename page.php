<?php
get_header();
?>

<main>
  <?php
  // have_posts()は記事・固定ページのこと
  if (have_posts()) :
    while (have_posts()) : the_post();
  ?>
      <?php the_content(); ?>
  <?php
    endwhile;
  endif;
  ?>
</main>

<?php
get_footer();
?>