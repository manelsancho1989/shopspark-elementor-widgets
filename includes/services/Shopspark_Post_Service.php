<?php
namespace ShopsparkCustomWidgets\Services;

if (!defined('ABSPATH')) exit;
use WP_Query;

class Shopspark_Post_Service
{

    /**
     * Obtener los últimos posts publicados
     */
    public function get_latest_posts($limit = 5)
    {
        return new WP_Query([
            'post_type'      => 'post',
            'posts_per_page' => $limit,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
    }

    /**
     * Obtener posts destacados (usando una meta personalizada)
     */
    public function get_featured_posts($limit = 5)
    {
        return new WP_Query([
            'post_type'      => 'post',
            'posts_per_page' => $limit,
            'post_status'    => 'publish',
            'meta_key'       => 'is_featured',
            'meta_value'     => '1',
        ]);
    }

    /**
     * Obtener posts por categoría
     */
    public function get_posts_by_category($category_id, $limit = 5)
    {
        return new WP_Query([
            'post_type'      => 'post',
            'posts_per_page' => $limit,
            'post_status'    => 'publish',
            'cat'            => $category_id,
        ]);
    }
}
