<?php

if (! function_exists('generate_cuid')) {
    /**
     * Generate a 25-character CUID-like ID compatible with the existing database schema.
     */
    function generate_cuid(int $length = 25): string
    {
        $chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
        $id = 'c';
        $max = strlen($chars) - 1;
        for ($i = 1; $i < $length; $i++) {
            $id .= $chars[random_int(0, $max)];
        }

        return $id;
    }
}

if (! function_exists('star_rating_html')) {
    /**
     * Render Font Awesome star rating HTML.
     */
    function star_rating_html(int $rating): string
    {
        $html = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $rating) {
                $html .= '<i class="fas fa-star star-filled"></i>';
            } else {
                $html .= '<i class="fas fa-star star-empty"></i>';
            }
        }

        return $html;
    }
}
