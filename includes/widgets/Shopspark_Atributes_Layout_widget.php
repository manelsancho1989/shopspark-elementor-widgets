<?php

namespace ShopsparkCustomWidgets\Widgets;

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

use ShopsparkCustomWidgets\Utils\Shopspark_Category_Utils;

class Shopspark_Atributes_Layout_widget extends Widget_Base
{

    public function get_name()
    {
        return 'Shopspark_Atributes_Layout';
    }

    public function get_title()
    {
        return __('Atributes Layout', 'elementor-custom-widgets');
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

        $this->add_control('selected_attribute', [
            'label' => __('Selecciona un Atributo', 'textdomain'),
            'type' => Controls_Manager::SELECT,
            'options' => Shopspark_Category_Utils::get_product_attributes(), // Devuelve lista de pa_color, pa_size...
            'default' => '',
        ]);

        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $attribute = $settings['selected_attribute'];

        if ($attribute && taxonomy_exists($attribute)) {
            $terms = get_terms([
                'taxonomy' => $attribute,
                'hide_empty' => false,
            ]);
            if (!is_wp_error($terms) && !empty($terms)) : ?>
                <div class="attribute-layout grid columns-5 row-height">
                    <?php foreach ($terms as $term) :
                        $term_link = get_term_link($term);
                        // Obtener imagen desde term_meta (asumiendo que se guarda como thumbnail_id)
                        $image_id = get_term_meta($term->term_id, 'product_attribute_image', true);
                        $image_url = wp_get_attachment_url($image_id);
                    ?>
                        <a href="<?php echo esc_url($term_link); ?>" class=" item flex flex--column flex--end" style="background-image: url(<?php echo esc_url($image_url) ?>)">
                            <h3 class="text-white"><?php echo esc_html($term->name); ?></h3>
                            <div>
                            <span class="text-white link-underline-animation">Shop Now</span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
        <?php
            endif;
        }
        ?>


<?php

    }
}
