<?php

namespace ShopsparkCustomWidgets\Widgets;

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use ShopsparkCustomWidgets\Utils\Shopspark_Text_Utils;
use ShopsparkCustomWidgets\Services\Shopspark_Product_Service;

class Shopspark_New_Product_Slider_Widget extends Widget_Base
{

    public function get_name()
    {
        return 'Shopspark_New_Product_Slider';
    }

    public function get_title()
    {
        return __('Shopspark New Product Slider', 'elementor-custom-widgets');
    }

    public function get_icon()
    {
        return 'eicon-person';
    }

    public function get_categories()
    {
        return ['shopspark-custom'];
    }

    public function _register_controls()
    {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Contenido', 'elementor-custom-widgets'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'text_align',
            [
                'label' => esc_html__('Text Align', 'textdomain'),
                'type' => Controls_Manager::SELECT,
                'default' => 'text-center',
                'options' => [
                    '' => esc_html__('Default', 'textdomain'),
                    'text-center' => esc_html__('Text Center', 'textdomain'),
                    'text-right'  => esc_html__('Text Right', 'textdomain'),
                    'text-left' => esc_html__('Text Left', 'textdomain'),
                ],
            ]
        );
        $this->add_control(
            'featured_widget_title',
            [
                'label' => esc_html__('Title', 'textdomain'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Default title', 'textdomain'),
                'placeholder' => esc_html__('Type your title here', 'textdomain'),
            ]
        );

        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $title = Shopspark_Text_Utils::bold_last_word($settings['featured_widget_title']);
        $text_align = $settings['text_align'];
        $service = new Shopspark_Product_Service();
        $query = $service->get_best_sellers(9);
        $shop_url = wc_get_page_permalink('shop');

        $columns = get_option('woocommerce_catalog_columns', 4);

?>
        <div class="featured-product-widget">
            <h2 class="<?php echo esc_attr($text_align) ?> mb-10"><?php echo  $title ?></h2>
            <div class="swiper swiper--cards swiper--cards-<?php echo esc_attr($this->get_id()); ?> mb-5 pb-10">
                <div class="swiper-wrapper">
                    <?php
                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>
                            <div class="swiper-slide">
                                <?php wc_get_template_part('content', 'product'); ?>
                            </div>
                    <?php endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>

            <div class="content-all-products flex flex--align-center flex--center ">
                <a class="button button--black" href="<?php echo esc_url($shop_url) ?>"><?php echo esc_html__('See All Products', 'ShopSpark') ?></a>
            </div>
        </div>

        <script>
            var swiper = new Swiper(".swiper--cards-<?php echo esc_attr($this->get_id()); ?>", {
                //autoHeight: true,
                slidesPerView: 4,
                spaceBetween: 30,
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
            });
        </script>

<?php

    }
}
