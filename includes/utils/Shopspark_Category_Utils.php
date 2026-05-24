<?php

namespace ShopsparkCustomWidgets\Utils;

if (!defined('ABSPATH')) exit;

/**
 * Clase de utilidades para categorías de producto
 */
class Shopspark_Category_Utils
{

    /**
     * Crea un árbol jerárquico de categorías
     *
     * @param array $categories Lista de términos planos
     * @return array Árbol con hijos anidados
     */
    public static function build_category_tree($categories)
    {
        $tree = [];
        $indexed = [];

        foreach ($categories as $cat) {
            $cat->children = [];
            $indexed[$cat->term_id] = $cat;
        }

        foreach ($indexed as $cat) {
            if (!empty($cat->parent) && isset($indexed[$cat->parent])) {
                $indexed[$cat->parent]->children[] = $cat;
            } else {
                $tree[] = $cat;
            }
        }

        return $tree;
    }

    /**
     * Aplana el árbol jerárquico en una lista para selectores (clave = slug)
     *
     * @param array $tree Árbol de categorías
     * @param int $depth Nivel de profundidad para indentación
     * @return array Lista [slug => nombre con indentación]
     */
    public static function flatten_category_tree($tree, $depth = 0)
    {
        $options = [];

        foreach ($tree as $cat) {
            $indent = str_repeat('— ', $depth);
            $options[$cat->slug] = $indent . $cat->name;

            if (!empty($cat->children)) {
                $child_options = self::flatten_category_tree($cat->children, $depth + 1);
                $options += $child_options;
            }
        }

        return $options;
    }

    /**
     * Devuelve las categorías jerarquizadas y aplanadas directamente desde get_terms
     *
     * @param string $taxonomy Taxonomía (por defecto 'product_cat')
     * @return array Lista [slug => nombre con indentación]
     */
    public static function get_flat_hierarchical_categories($taxonomy = 'product_cat')
    {
        $categories = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => false,
        ]);

        $tree = self::build_category_tree($categories);
        return self::flatten_category_tree($tree);
    }

    public static function get_product_attributes()
    {
        $attribute_taxonomies = wc_get_attribute_taxonomies();
        $options = [];

        foreach ($attribute_taxonomies as $attribute) {
            $taxonomy = wc_attribute_taxonomy_name($attribute->attribute_name); // genera pa_color, etc.
            $options[$taxonomy] = $attribute->attribute_label;
        }

        return $options;
    }
}
