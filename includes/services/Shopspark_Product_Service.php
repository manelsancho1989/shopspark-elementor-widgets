<?php
namespace ShopsparkCustomWidgets\Services;

if (!defined('ABSPATH')) exit;
use WP_Query;

class Shopspark_Product_Service
{

    /**
     * Obtener productos recientes
     */
    public function get_latest_products($limit = 8)
    {
        return new WP_Query([
            'post_type'      => 'product',
            'posts_per_page' => $limit,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
    }

    /**
     * Obtener productos destacados
     */
    public function get_featured_products($limit = 8)
    {
        return new WP_Query([
            'post_type'   => 'product',
            'post_status' => 'publish',
            'posts_per_page' => $limit,
            'meta_key'    => '_featured',
            'meta_value'  => 'yes',
        ]);
    }

    /**
     * Obtener productos más vendidos (placeholder)
     */
    public function get_best_sellers($limit = 8)
    {
        return new WP_Query([
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => $limit,
            'meta_key'       => 'total_sales',
            'orderby'        => 'meta_value_num',
            'order'          => 'DESC',
        ]);
    }
}
