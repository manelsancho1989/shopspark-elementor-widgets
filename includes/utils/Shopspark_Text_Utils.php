<?php
namespace ShopsparkCustomWidgets\Utils;

if (!defined('ABSPATH')) exit;

class Shopspark_Text_Utils
{

    /**
     * Devuelve el texto con la última palabra en negrita
     *
     * @param string $text Texto de entrada
     * @return string Texto con la última palabra en <strong>
     */
    public static function bold_last_word($text)
    {
        $words = explode(' ', trim($text));

        if (count($words) > 1) {
            $last = array_pop($words);

            // Escapamos cada palabra restante
            $escaped_words = array_map('esc_html', $words);
            $last_escaped = esc_html($last);

            return implode(' ', $escaped_words) . ' <strong>' . $last_escaped . '</strong>';
        }

        // Si solo hay una palabra, se envuelve toda
        return '<strong>' . esc_html($text) . '</strong>';
    }
}
