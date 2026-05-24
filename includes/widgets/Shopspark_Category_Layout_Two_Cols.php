<?php

namespace ShopsparkCustomWidgets\Widgets;

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

use ShopsparkCustomWidgets\Utils\Shopspark_Category_Utils;

class Shopspark_Category_Layout_Two_Cols extends Widget_Base
{

    public function get_name()
    {
        return 'category_layout_two_cols';
    }

    public function get_title()
    {
        return __('Category Layout Two Cols', 'elementor-custom-widgets');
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

        $category_options = Shopspark_Category_Utils::get_flat_hierarchical_categories();

        $repeater = new Repeater();

        $repeater->add_control('product_category', [
            'label' => __('Selecciona una Categoría', 'textdomain'),
            'type' => Controls_Manager::SELECT,
            'options' => $category_options,
            'default' => '',
        ]);

        $this->add_control('category_list', [
            'label' => __('Lista de Categorías', 'textdomain'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'title_field' => '{{{ product_category }}}',
        ]);

        $this->end_controls_section();

        $this->start_controls_section(
            'layout_section',
            [
                'label' => __('Layout', 'elementor-custom-widgets'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'columns_desktop_large',
            [
                'label' => __('Columnas Escritorio Grande', 'elementor-custom-widgets'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => __('1 Columna', 'elementor-custom-widgets'),
                    '2' => __('2 Columnas', 'elementor-custom-widgets'),
                    '3' => __('3 Columnas', 'elementor-custom-widgets'),
                    '4' => __('4 Columnas', 'elementor-custom-widgets'),
                    '5' => __('5 Columnas', 'elementor-custom-widgets'),
                    '6' => __('6 Columnas', 'elementor-custom-widgets'),


                ],
            ]
        );
        $this->add_control(
            'columns_desktop_small',
            [
                'label' => __('Columnas Escritorio Pequeño', 'elementor-custom-widgets'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => __('1 Columna', 'elementor-custom-widgets'),
                    '2' => __('2 Columnas', 'elementor-custom-widgets'),
                    '3' => __('3 Columnas', 'elementor-custom-widgets'),
                    '4' => __('4 Columnas', 'elementor-custom-widgets'),
                    '5' => __('5 Columnas', 'elementor-custom-widgets'),
                    '6' => __('6 Columnas', 'elementor-custom-widgets'),


                ],
            ]
        );
        $this->add_control(
            'columns_tablet',
            [
                'label' => __('Columnas Tablet', 'elementor-custom-widgets'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => __('1 Columna', 'elementor-custom-widgets'),
                    '2' => __('2 Columnas', 'elementor-custom-widgets'),
                    '3' => __('3 Columnas', 'elementor-custom-widgets'),
                    '4' => __('4 Columnas', 'elementor-custom-widgets'),
                    '5' => __('5 Columnas', 'elementor-custom-widgets'),
                    '6' => __('6 Columnas', 'elementor-custom-widgets'),


                ],
            ]
        );
        $this->add_control(
            'columns_mobile',
            [
                'label' => __('Columnas Mobile', 'elementor-custom-widgets'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => __('1 Columna', 'elementor-custom-widgets'),
                    '2' => __('2 Columnas', 'elementor-custom-widgets'),
                    '3' => __('3 Columnas', 'elementor-custom-widgets'),
                    '4' => __('4 Columnas', 'elementor-custom-widgets'),
                    '5' => __('5 Columnas', 'elementor-custom-widgets'),
                    '6' => __('6 Columnas', 'elementor-custom-widgets'),
                ],
            ]
        );
        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $category_list = $settings['category_list'];
        $columns = "columns-{$settings['columns_mobile']} columns-md-{$settings['columns_tablet']} columns-lg-{$settings['columns_desktop_small']} columns-xl-{$settings['columns_desktop_large']}";
?>
        <div class="category-list <?php echo $columns ?>">
            <?php foreach ($category_list as $index => $category_item_list):
                $category_slug = $category_item_list['product_category'];
                $category = get_term_by('slug', $category_slug, 'product_cat');
                $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
                $image = wp_get_attachment_url($thumbnail_id);
                $category_url = get_term_link($category->term_id, 'product_cat');
            ?>
                <a href="<?php echo esc_url($category_url) ?> " class=" item flex flex--column flex--end" style="background-image:url(<?php echo esc_url($image) ?>)">
                    <h3 class="text-white"><?php echo esc_html("$category->name") ?></h3>
                    <div>
                        <span class="text-white link-underline-animation"><?php echo esc_html__('Shop Now', 'ShopSpark'); ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
<?php

    }
}
