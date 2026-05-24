<?php
namespace ShopsparkCustomWidgets\Widgets;

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Repeater;
use Elementor\Utils;

class Shopspark_Hero_Slider_Widget extends Widget_Base
{

    public function get_name()
    {
        return 'hero_slider';
    }

    public function get_title()
    {
        return __('Hero Slider', 'elementor-custom-widgets');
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

        $repeater = new Repeater();

        $repeater->add_control('list_image', [
            'label' => esc_html__('Image', 'textdomain'),
            'type' => Controls_Manager::MEDIA,
            'default' => [
                'url' => Utils::get_placeholder_image_src(),
            ],
            'label_block' => true,
        ]);

        $repeater->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'item_background',
                'types' => ['gradient'],
                'selector' => '{{WRAPPER}} {{CURRENT_ITEM}} .item-bg',
            ]
        );
        $repeater->add_control('text_position', [
            'label' => esc_html__('Text Position', 'textdomain'),
            'type' => Controls_Manager::SELECT,
            'default' => 'middle-left',
            'options' => [
                'top-left' => esc_html__('Arriba a la izquierda', 'textdomain'),
                'top-center' => esc_html__('Arriba en el centro', 'textdomain'),
                'top-right' => esc_html__('Arriba a la derecha', 'textdomain'),
                'middle-left' => esc_html__('Centrado a la izquierda', 'textdomain'),
                'middle-center' => esc_html__('Centrado en el medio', 'textdomain'),
                'middle-right' => esc_html__('Centrado a la derecha', 'textdomain'),
                'bottom-left' => esc_html__('Abajo a la izquierda', 'textdomain'),
                'bottom-center' => esc_html__('Abajo en el centro', 'textdomain'),
                'bottom-right' => esc_html__('Abajo a la derecha', 'textdomain'),
            ],
        ]);
        $repeater->add_control('html_tag_title', [
            'label' => esc_html__('HTML Tag Title', 'textdomain'),
            'type' => Controls_Manager::SELECT,
            'default' => 'h2',
            'options' => [
                '' => esc_html__('Default', 'textdomain'),
                'h1' => 'H1',
                'h2' => 'H2',
                'h3' => 'H3',
                'h4' => 'H4',
                'h5' => 'H5'
            ],
        ]);

        $repeater->add_control('list_title', [
            'label' => esc_html__('Title', 'textdomain'),
            'type' => Controls_Manager::TEXT,
            'default' => esc_html__('List Title', 'textdomain'),
        ]);

        $repeater->add_control('html_tag_subtitle', [
            'label' => esc_html__('HTML Tag Subtitle', 'textdomain'),
            'type' => Controls_Manager::SELECT,
            'default' => 'h2',
            'options' => [
                '' => esc_html__('Default', 'textdomain'),
                'h1' => 'H1',
                'h2' => 'H2',
                'h3' => 'H3',
                'h4' => 'H4',
                'h5' => 'H5'
            ],
        ]);

        $repeater->add_control('list_subtitle', [
            'label' => esc_html__('Subtitle', 'textdomain'),
            'type' => Controls_Manager::TEXT,
            'default' => esc_html__('List Subtitle', 'textdomain'),
        ]);

        $repeater->add_control('item_description', [
            'label' => esc_html__('Description', 'textdomain'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => esc_html__('Default description', 'textdomain'),
        ]);

        $repeater->add_control('text_color', [
            'label' => esc_html__('Text Color', 'textdomain'),
            'type' => Controls_Manager::COLOR,
        ]);

        $repeater->add_control('cta_text', [
            'label' => esc_html__('CTA Text', 'textdomain'),
            'type' => Controls_Manager::TEXT,
            'default' => esc_html__('CTA Text', 'textdomain'),
        ]);

        $repeater->add_control('cta_link', [
            'label' => esc_html__('CTA Link', 'textdomain'),
            'type' => Controls_Manager::URL,
            'options' => ['url', 'is_external', 'nofollow'],
            'default' => [
                'url' => '',
                'is_external' => true,
                'nofollow' => true,
            ],
            'label_block' => true,
        ]);

        $repeater->add_control('max_width', [
            'label' => esc_html__('Max Width %', 'textdomain'),
            'type' => Controls_Manager::NUMBER,
            'min' => 5,
            'max' => 100,
            'step' => 5,
            'default' => 50,
        ]);

        $this->add_control('list', [
            'label' => esc_html__('Repeater List', 'textdomain'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [],
            'title_field' => '{{{ list_title }}}',
        ]);

        $this->end_controls_section();
    }

    public  function overlay($item)
    {
        $overlay_style = '';

        if (
            isset($item['item_background_background']) &&
            $item['item_background_background'] === 'classic' &&
            !empty($item['item_background_color'])
        ) {
            $overlay_style = 'background-color: ' . esc_attr($item['item_background_color']) . ';';
        }

        if (
            isset($item['item_background_background']) &&
            $item['item_background_background'] === 'gradient' &&
            isset($item['item_background_color'], $item['item_background_color_b'], $item['item_background_gradient_angle']['size'])
        ) {
            $angle = $item['item_background_gradient_angle']['size'];
            $color1 = $item['item_background_color'];
            $color2 = $item['item_background_color_b'];
            $overlay_style = "background-image: linear-gradient({$angle}deg, {$color1}, {$color2});";
        }
        return $overlay_style;
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        if (empty($settings['list'])) return;
?>

        <div class="swiper hero-slider hero-slider-<?php echo esc_attr($this->get_id()); ?>">
            <div class="swiper-wrapper">
                <?php foreach ($settings['list'] as $index => $item) :
                    $this->add_render_attribute('slide_' . $index, 'class', 'swiper-slide item-bg elementor-repeater-item-' . $item['_id']);
                    $overlay_style = $this->overlay($item);
                ?>
                    <div <?php echo $this->get_render_attribute_string('slide_' . $index); ?> style="background-image: url(<?php echo $item['list_image']['url'] ?>)">
                        <?php if ($overlay_style): ?>
                            <div class="overlay" style="<?php echo $overlay_style; ?>"></div>
                        <?php endif; ?>
                        <div class="container text-wrapper text-wrapper--<?php echo esc_attr($item['text_position']); ?>">
                            <div style="max-width:<?php echo $item['max_width'] ?>%">
                                <?php if ($item['list_title']): ?>
                                    <<?php echo esc_attr($item['html_tag_title']); ?> style="color:<?php echo $item['text_color'] ?>"><?php echo esc_html($item['list_title']); ?></<?php echo esc_attr($item['html_tag_title']); ?>>
                                <?php endif; ?>
                                <?php if ($item['list_subtitle']): ?>
                                    <<?php echo esc_attr($item['html_tag_subtitle']); ?> style="color:<?php echo $item['text_color'] ?>"><?php echo esc_html($item['list_subtitle']); ?></<?php echo esc_attr($item['html_tag_subtitle']); ?>>
                                <?php endif; ?>
                                <?php if ($item['item_description']): ?>
                                    <p style="color:<?php echo $item['text_color'] ?>"><?php echo esc_html($item['item_description']); ?></p>
                                <?php endif; ?>
                                <?php if ($item['cta_text']): ?>
                                    <?php
                                    $rel = '';
                                    $rel .= (!empty($item['cta_link']['is_external'])) ? 'external ' : '';
                                    $rel .= (!empty($item['cta_link']['nofollow'])) ? 'nofollow' : '';
                                    $rel = trim($rel);
                                    ?>
                                    <a class="button button--black" href="<?php echo esc_url($item['cta_link']['url']) ?>" rel="<?php echo esc_attr($rel) ?>">
                                        <?php echo $item['cta_text'] ?>
                                    </a>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-button-next swiper-button-next-<?php echo esc_attr($this->get_id()); ?>"></div>
            <div class="swiper-button-prev swiper-button-prev-<?php echo esc_attr($this->get_id()); ?>"></div>
            <div class="swiper-pagination swiper-pagination-<?php echo esc_attr($this->get_id()); ?>"></div>
        </div>

        <script>
            var swiper = new Swiper(".hero-slider-<?php echo esc_attr($this->get_id()); ?>", {
                navigation: {
                    nextEl: ".swiper-button-next-<?php echo esc_attr($this->get_id()); ?>",
                    prevEl: ".swiper-button-prev-<?php echo esc_attr($this->get_id()); ?>",
                },
                pagination: {
                    el: ".swiper-pagination-<?php echo esc_attr($this->get_id()); ?>",
                    clickable: true,
                    dynamicBullets: true,
                },
            });
        </script>
<?php
    }
}
