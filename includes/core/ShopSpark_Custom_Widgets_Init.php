<?php

namespace ShopsparkCustomWidgets\Core;

use ShopsparkCustomWidgets\Ajax\Shopspark_Ajax_Filters;
use ShopsparkCustomWidgets\Widgets\Shopspark_Hero_Slider_Widget;
use ShopsparkCustomWidgets\Widgets\Shopspark_Category_Product_Widget;
use ShopsparkCustomWidgets\Widgets\Shopspark_Featured_Product_Widget;
use ShopsparkCustomWidgets\Widgets\Shopspark_Wide_Promo_Banner_Widget;
use ShopsparkCustomWidgets\Widgets\Shopspark_Category_Layout_Two_Cols;
use ShopsparkCustomWidgets\Widgets\Shopspark_New_Product_Slider_Widget;
use ShopsparkCustomWidgets\Widgets\Shopspark_Hero_Vertical_Slider_Widget;
use ShopsparkCustomWidgets\Widgets\Shopspark_Atributes_Layout_widget;


if (!defined('ABSPATH')) exit; // Exit if accessed directly

class ShopSpark_Custom_Widgets_Init
{
    public function __construct()
    {
        //$this->load_dependencies();
        $this->register_ajax_filters();
        add_action('elementor/elements/categories_registered', [$this, 'register_widget_category']);
        add_action('elementor/widgets/register', [$this, 'register_widgets']);
    }

    public function load_dependencies()
    {
        require_once plugin_dir_path(__FILE__) . '../ajax/class-shopspark-product-ajax-filters.php';
    }

    public function register_ajax_filters()
    {
        new Shopspark_Ajax_Filters();
    }

    public function register_widget_category($elements_manager)
    {
        // Añadir categoría personalizada
        $elements_manager->add_category(
            'shopspark-custom',
            [
                'title' => __('ShopSpark Widgets', 'textdomain'),
                'icon'  => 'fa fa-plug',
            ]
        );
    }

    public function register_widgets($widgets_manager)
    {
        //Register widget
        $widgets_manager->register(new Shopspark_Hero_Slider_Widget());
        $widgets_manager->register(new Shopspark_Category_Product_Widget());
        $widgets_manager->register(new Shopspark_Featured_Product_Widget());
        $widgets_manager->register(new Shopspark_Wide_Promo_Banner_Widget());
        $widgets_manager->register(new Shopspark_Category_Layout_Two_Cols());
        $widgets_manager->register(new Shopspark_New_Product_Slider_Widget());
        $widgets_manager->register(new Shopspark_Hero_Vertical_Slider_Widget());
        $widgets_manager->register(new Shopspark_Atributes_Layout_widget());
    }
}
