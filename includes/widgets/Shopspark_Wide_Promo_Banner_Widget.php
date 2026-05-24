<?php

namespace ShopsparkCustomWidgets\Widgets;

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;

class Shopspark_Wide_Promo_Banner_Widget extends Widget_Base
{

    public function get_name()
    {
        return 'Wide_Promo_Banner';
    }

    public function get_title()
    {
        return __('Wide Promo Banner', 'elementor-custom-widgets');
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
            'background_image',
            [
                'label' => esc_html__('Image', 'textdomain'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'label_block' => true,
            ]
        );

        $this->add_control(
            'red_title',
            [
                'label' => esc_html__('Title', 'textdomain'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Default title', 'textdomain'),
                'placeholder' => esc_html__('Type your title here', 'textdomain'),
            ]
        );
        $this->add_control(
            'promo_title',
            [
                'label' => esc_html__('Promo Title', 'textdomain'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Default title', 'textdomain'),
                'placeholder' => esc_html__('Type your title here', 'textdomain'),
            ]
        );

        $this->add_control(
            'url_title',
            [
                'label' => esc_html__('URL Title', 'textdomain'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Default title', 'textdomain'),
                'placeholder' => esc_html__('Type your title here', 'textdomain'),
            ]
        );

        $this->add_control(
            'website_link',
            [
                'label' => esc_html__('Link', 'textdomain'),
                'type' => Controls_Manager::URL,
                'options' => ['url', 'is_external', 'nofollow'],
                'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                    // 'custom_attributes' => '',
                ],
                'label_block' => true,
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
        $background_image = $settings['background_image']['url'];
        $red_title = $settings['red_title'];
        $promo_title = $settings['promo_title'];
        $url_title = $settings['url_title'];
        $website_link = $settings['website_link'];
?>
        <div class="wide-promo-banner u-padding flex flex--column flex--end" style="background-image:url(<?php echo esc_url($background_image) ?>)">
            <div class="container">
                <span class="red-title"><?php echo esc_html($red_title) ?></span>
                <h2 class="text-white"><?php echo esc_html($promo_title) ?></h2>
                <a href="<?php echo esc_url($website_link['url']) ?> " class="button "><?php echo esc_html($url_title) ?></a>
                <?php if (!empty($settings['countdown_date'])) : ?>
                    <div class="countdown flex" data-countdown="<?php echo esc_attr($settings['countdown_date']); ?>"></div>
                <?php endif; ?>
            </div>
        </div>

        <script>
            (function() {
                const countdown = document.querySelector('.countdown');
                if (!countdown) return;

                const endDate = new Date(countdown.dataset.countdown).getTime();

                function updateCountdown() {
                    const now = new Date().getTime();
                    const distance = endDate - now;

                    if (distance < 0) {
                        countdown.innerHTML = '¡Oferta finalizada!';
                        return;
                    }

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    countdown.innerHTML =
                        `<div class="cd-block flex flex--column"><span class="text-white">${days} :</span><span class="text-white countdouwn-text">d</span></div>
                     <div class="cd-block flex flex--column flex--align-center"><span class="text-white">${hours} :</span><span class="text-white countdouwn-text">h</span></div>
                     <div class="cd-block flex flex--column flex--align-center"><span class="text-white">${minutes} :</span><span class="text-white countdouwn-text">m</span></div>
                     <div class="cd-block flex flex--column flex--align-center"><span class="text-white">${seconds}</span><span class="text-white countdouwn-text">s</span></div>`;
                }

                updateCountdown();
                setInterval(updateCountdown, 1000);
            })();
        </script>
<?php

    }
}
