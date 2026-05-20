<?php
get_header();
?>


<main>
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

      <div class="page_title_container">
        <h1 class="page_title"><?php the_title(); ?></h1>
        <div class="info_meta">
          <div class="info_meta_date"><i class="fa-solid fa-calendar-days fa-sm"></i><time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y-m-d'); ?></time></div>
          <div class="info_meta_author">
            <i class="fa-solid fa-user fa-sm"></i>
            <p><?php the_author(); ?></p>
          </div>
          <div class="info_meta_category">
            <i class="fa-solid fa-folder fa-sm"></i>
            <?php the_category(' ') ?>
          </div>
        </div>
      </div>
      <nav class="breadcrumb" aria-label="パンくずリスト">
        <ol class="breadcrumb_list">
          <li>
            <a href="<?php echo esc_url(home_url('/')); ?>"><i class="fa-solid fa-house"></i>HOME</a>
          </li>
          <li>
            <?php the_category('・') ?>
          </li>
          <li aria-current="page"><span><?php the_title(); ?></span></li>
        </ol>
      </nav>

      <section class="two_column_container">
        <article class="main_content main_content_border_btm">
          <?php the_content(); ?>
          <div class="post_pagination">
            <?php $prev_post = get_previous_post(); ?>
            <?php if ($prev_post) : ?>
              <div class="prev_post_btn">
                <span>&laquo;</span>
                <a href="<?php echo esc_url(get_permalink($prev_post)); ?>">前へ</a>
              </div>
            <?php endif; ?>

            <?php $next_post = get_next_post(); ?>
            <?php if ($next_post) : ?>
              <div class="next_post_btn">
                <a href="<?php echo esc_url(get_permalink($next_post)); ?>">次へ</a>
                <span>&raquo;</span>
              </div>
            <?php endif; ?>
          </div>
        </article>

        <aside class="sidebar">
          <?php dynamic_sidebar('main-sidebar'); ?>
        </aside>
      </section>
  <?php endwhile;
  endif; ?>

  <?php get_template_part('template-parts/contact-section'); ?>
</main>

<?php
get_footer();
