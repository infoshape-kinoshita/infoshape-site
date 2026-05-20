<?php
add_action('wp_enqueue_scripts', 'remove_block_theme_styles', 100);
function remove_block_theme_styles()
{
    if (is_front_page() || is_page('contact') || is_archive() || is_home() || is_single()) {

        // WordPress標準のブロック用CSSを解除
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        // ブロックテーマ特有の強力なグローバルスタイルを解除（これが元凶です）
        wp_dequeue_style('global-styles');
        // Twenty Twenty-Five固有のスタイルがあれば解除
        wp_dequeue_style('twentytwentyfive-style');
    }
}

function my_theme_widgets_init()
{
    register_sidebar(array(
        'name'          => 'メインサイドバー', // 管理画面に表示される名前
        'id'            => 'main-sidebar',   // システムが認識するためのID
        'description'   => 'ここに配置したウィジェットがサイドバーに表示されます。',
        'before_widget' => '<div class="widget">', // ウィジェットを囲むタグ
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget_title">', // ウィジェットのタイトルのタグ
        'after_title'   => '</h2>',
    ));
}
add_action('widgets_init', 'my_theme_widgets_init');


function the_all_categories()
{
    $all_categories = get_categories();

    if (! empty($all_categories)) {
        foreach ($all_categories as $cat) {
            $cat_link = get_category_link($cat->term_id);
            echo '<li><a href="' . esc_url($cat_link) . '">' . esc_html($cat->name) . '</a></a></li>';
        }
    }
}


function the_post_category_list($post_id = null, $class_name = 'post_list')
{
    $categories = get_the_category($post_id);

    if (! empty($categories)) {
        echo '<ul class="' . esc_attr($class_name) . '">';

        foreach ($categories as $cat) {
            $cat_link = get_category_link($cat->term_id);
            echo '<li><a href="' . esc_url($cat_link) . '">' . esc_html($cat->name) . '</a></li>';
        }
        echo '</ul>';
    }
}


function get_my_archive_title()
{
    $title = '';

    if (is_category()) {
        $title = single_cat_title('', false);
    } elseif (is_tag()) {
        $title = single_tag_title('', false);
    } elseif (is_month()) {
        $title = get_the_date('Y年n月');
    } elseif (is_year()) {
        $title = get_the_date('Y年');
    } elseif (is_post_type_archive()) {
        $title = post_type_archive_title('', false);
    } else {
        $title = 'アーカイブ';
    }

    return $title;
}
