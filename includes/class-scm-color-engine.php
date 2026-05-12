<?php

if (!defined('ABSPATH')) {
    exit;
}

class SCM_Color_Engine
{
    public function get_recommendations($tone, $gender)
    {
        $map = [
            'warm' => [
                'olive',
                'cream',
                'brown',
                'mustard',
                'maroon',
            ],

            'cool' => [
                'navy',
                'blue',
                'purple',
                'white',
                'emerald',
            ],

            'neutral' => [
                'black',
                'gray',
                'teal',
                'beige',
                'green',
            ],
        ];

        return $map[$tone];
    }
}