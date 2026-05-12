<?php
if (!defined('ABSPATH')) {
    exit;
}

class SCM_Product_Matcher
{
    public function find_products($colors)
    {
        $query = new WP_Query([
            'post_type' => 'product',
            'posts_per_page' => 8,
            'tax_query' => [
                [
                    'taxonomy' => 'pa_color',
                    'field'    => 'slug',
                    'terms'    => $colors,
                ],
            ],
        ]);

        return $query->posts;
    }
}