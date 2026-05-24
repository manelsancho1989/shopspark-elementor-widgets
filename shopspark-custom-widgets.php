<?php

/**
 * Plugin Name: ShopSpark Custom Widgets
 * Description: Add Custom widgets Elementor
 * Version: 1.0.0
 * Author: Joan Manel
 */

if (!defined('ABSPATH')) exit; // Exit if accessed directly
require_once __DIR__ . '/vendor/autoload.php';

use ShopsparkCustomWidgets\Core\ShopSpark_Custom_Widgets_Init;

new ShopSpark_Custom_Widgets_Init();


