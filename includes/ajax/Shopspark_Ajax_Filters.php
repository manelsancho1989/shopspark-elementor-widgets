<?php
namespace ShopsparkCustomWidgets\Ajax;

if (!defined('ABSPATH')) exit;
use WP_Query;
use function wc_get_template_part;
use function wp_reset_postdata;
use function wp_die;

class Shopspark_Ajax_Filters
{
    public function __construct()
    {
        
        add_action('wp_ajax_filter_products', [$this, 'filter_products_ajax']);
        add_action('wp_ajax_nopriv_filter_products', [$this, 'filter_products_ajax']);
    }

    function filter_products_ajax()
    {
        $filter = $_POST['filter'];
        $args = [
            'post_type' => 'product',
            'posts_per_page' => 8,
            'post_status' => 'publish',
        ];

        if ($filter === 'new') {
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
        } elseif ($filter === 'best') {
            $args['meta_key'] = 'total_sales';
            $args['orderby'] = 'meta_value_num';
        } elseif ($filter === 'featured') {
            $args['tax_query'][] = [
                'taxonomy' => 'product_visibility',
                'field'    => 'name',
                'terms'    => 'featured',
                'operator' => 'IN'
            ];
        }

        $loop = new WP_Query($args);

        if ($loop->have_posts()) :
            while ($loop->have_posts()) : $loop->the_post();
                wc_get_template_part('content', 'product');
            endwhile;
        else :
            echo '<p>No products found.</p>';
        endif;

        wp_reset_postdata();
        wp_die();
    }
}
