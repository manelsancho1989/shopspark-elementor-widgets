<?php

namespace ShopsparkCustomWidgets\Widgets;

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use ShopsparkCustomWidgets\Utils\Shopspark_Text_Utils;
use ShopsparkCustomWidgets\Services\Shopspark_Product_Service;

class Shopspark_Featured_Product_Widget extends Widget_Base
{

    public function get_name()
    {
        return 'Featured_Product';
    }

    public function get_title()
    {
        return __('Featured Product', 'elementor-custom-widgets');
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

        $this->add_control(
            'countdown_date',
            [
                'label' => esc_html__('Fecha de fin', 'textdomain'),
                'type' => Controls_Manager::DATE_TIME,
                'default' => date('Y-m-d H:i', strtotime('+1 week')),
                'label_block' => true,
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
        $query = $service->get_latest_products(8);
        $shop_url = wc_get_page_permalink('shop');

        $columns = get_option('woocommerce_catalog_columns', 4);

?>
        <div class="featured-product-widget">
            <h2 class="<?php echo esc_attr($text_align) ?>"><?php echo  $title ?></h2>
            <div class="featured-product-widget-heading mb-10">
                <ul class="flex flex--align-center flex--center flex--gap-md" id="productFilter">
                    <li class="active link-underline-animation--black" data-filter="new"><?php echo esc_html__('New Arrivals', 'ShopSpark') ?></li>
                    <li class="link-underline-animation--black" data-filter="best"><?php echo esc_html__('Best Sellers', 'ShopSpark') ?></li>
                    <li class="link-underline-animation--black" data-filter="featured"> <?php echo esc_html__('Featured Products', 'ShopSpark') ?></li>
                </ul>
            </div>
            <div class="featured-product-widget-content woocommerce mb-10">
                <ul class="products columns-<?php echo esc_attr($columns); ?> grid" id="filtered-products">
                    <?php
                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                            wc_get_template_part('content', 'product');
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </ul>
            </div>
            <div class="content-all-products flex flex--align-center flex--center ">
                <a class="button button--black" href="<?php echo esc_url($shop_url) ?>"><?php echo esc_html__('See All Products', 'ShopSpark') ?></a>
            </div>
        </div>

        <script>
            const ajaxurl = "<?php echo admin_url('admin-ajax.php'); ?>";

            // Click en los filtros
            document.querySelectorAll('#productFilter li').forEach(item => {
                item.addEventListener('click', function() {
                    document.querySelectorAll('#productFilter li').forEach(el => el.classList.remove('active'));
                    this.classList.add('active');

                    const filter = this.dataset.filter;
                    console.log(filter)
                    fetch(ajaxurl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: `action=filter_products&filter=${filter}`
                        })
                        .then(res => res.text())
                        .then(html => {
                            const container = document.getElementById('filtered-products');
                            container.innerHTML = html;
                        });
                });
            });
        </script>
<?php

    }
}
