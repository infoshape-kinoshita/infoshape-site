<?php
get_header();
?>

<main>
  <div class="page_title_container">
    <h1 class="page_title">投稿</h1>
    <p>
      <?php echo esc_html(get_my_archive_title()); ?>
    </p>
  </div>
  <nav class="breadcrumb" aria-label="パンくずリスト">
    <ol class="breadcrumb_list">
      <li>
        <a href="<?php echo esc_url(home_url('/')); ?>"><i class="fa-solid fa-house"></i>HOME</a>
      </li>
      <li aria-current="page">
        <span>
          <?php echo esc_html(get_my_archive_title()); ?>
        </span>
      </li>
    </ol>
  </nav>

  <section class="two_column_container">
    <div class="main_content">
      <ul class="post_list">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <li>
              <div class="post_meta">
                <time datetime="<?php the_time('Y-m-d'); ?>" class="post_list_date"><?php the_time('Y-m-d'); ?></time>

                <?php
                $categories = get_the_category();

                if (! empty($categories)) {
                  $cat_names = array();
                  foreach ($categories as $cat) {
                    $cat_link = get_category_link($cat->term_id);
                    echo '<a href="' . esc_url($cat_link) . '" class="category_badge">' . esc_html($cat->name) . '</a>';
                  }
                }
                ?>
              </div>
              <a href="<?php the_permalink(); ?>" class="post_list_title"><?php the_title(); ?></a>
            </li>

        <?php endwhile;
        endif; ?>
      </ul>
      <?php
      // 基本のページネーション
      the_posts_pagination(array(
        'mid_size' => 1,
        'prev_next' => false,
        'type' => 'list',
      ));
      ?>
    </div>
    <aside class="sidebar">
      <?php dynamic_sidebar('main-sidebar'); ?>

      </div>
    </aside>
  </section>

  <?php get_template_part('template-parts/contact-section'); ?>
</main>

<?php
get_footer();
