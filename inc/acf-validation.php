<?php
/**
 * ACF Field Validation Functions
 *
 * Provides validation functions for ACF blocks
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Validate image field
 *
 * @param mixed $image Image ID or array
 * @return bool
 */
function motj_validate_image_field($image) {
    if (empty($image)) {
        return false;
    }
    
    // If it's an array, get the ID
    if (is_array($image) && isset($image['ID'])) {
        $image = $image['ID'];
    }
    
    // Check if it's a valid attachment ID
    if (!is_numeric($image) || !wp_attachment_is_image($image)) {
        return false;
    }
    
    return true;
}

/**
 * Validate text field
 *
 * @param string $text Text to validate
 * @param int $min_length Minimum length (default: 1)
 * @param int $max_length Maximum length (default: 500)
 * @return bool
 */
function motj_validate_text_field($text, $min_length = 1, $max_length = 500) {
    if (!is_string($text)) {
        return false;
    }
    
    $text = trim($text);
    $length = strlen($text);
    
    return $length >= $min_length && $length <= $max_length;
}

/**
 * Validate link field
 *
 * @param array $link Link array from ACF
 * @return bool
 */
function motj_validate_link_field($link) {
    if (!is_array($link) || empty($link['url'])) {
        return false;
    }
    
    // Validate URL
    if (!filter_var($link['url'], FILTER_VALIDATE_URL)) {
        return false;
    }
    
    return true;
}

/**
 * Sanitize and validate education item
 *
 * @param array $item Education item data
 * @return array|false Sanitized item or false if invalid
 */
function motj_validate_education_item($item) {
    if (!is_array($item)) {
        return false;
    }
    
    // Validate required fields
    if (!motj_validate_image_field($item['image'] ?? null)) {
        return false;
    }
    
    if (!motj_validate_text_field($item['description'] ?? '', 10, 500)) {
        return false;
    }
    
    if (!motj_validate_text_field($item['button_text'] ?? '', 1, 50)) {
        return false;
    }
    
    // Sanitize data
    $sanitized = array(
        'image' => intval($item['image']),
        'description' => wp_kses_post($item['description']),
        'button_text' => sanitize_text_field($item['button_text']),
    );
    
    // Optional button link
    if (!empty($item['button_link']) && motj_validate_link_field($item['button_link'])) {
        $sanitized['button_link'] = array(
            'url' => esc_url($item['button_link']['url']),
            'title' => sanitize_text_field($item['button_link']['title'] ?? ''),
            'target' => sanitize_text_field($item['button_link']['target'] ?? ''),
        );
    }
    
    return $sanitized;
}

/**
 * Sanitize and validate exhibition item
 *
 * @param array $item Exhibition item data
 * @return array|false Sanitized item or false if invalid
 */
function motj_validate_exhibition_item($item) {
    if (!is_array($item)) {
        return false;
    }
    
    // Validate required fields
    if (!motj_validate_image_field($item['image'] ?? null)) {
        return false;
    }
    
    if (!motj_validate_text_field($item['title'] ?? '', 3, 100)) {
        return false;
    }
    
    if (!motj_validate_text_field($item['description'] ?? '', 10, 500)) {
        return false;
    }
    
    // Sanitize data
    $sanitized = array(
        'image' => intval($item['image']),
        'title' => sanitize_text_field($item['title']),
        'description' => wp_kses_post($item['description']),
    );
    
    // Optional link
    if (!empty($item['link']) && motj_validate_link_field($item['link'])) {
        $sanitized['link'] = array(
            'url' => esc_url($item['link']['url']),
            'title' => sanitize_text_field($item['link']['title'] ?? ''),
            'target' => sanitize_text_field($item['link']['target'] ?? ''),
        );
    }
    
    return $sanitized;
}

/**
 * Sanitize and validate tour item
 *
 * @param array $item Tour item data
 * @return array|false Sanitized item or false if invalid
 */
function motj_validate_tour_item($item) {
    if (!is_array($item)) {
        return false;
    }
    
    // Validate required fields
    if (!motj_validate_image_field($item['image'] ?? null)) {
        return false;
    }
    
    if (!motj_validate_text_field($item['title'] ?? '', 3, 100)) {
        return false;
    }
    
    if (!motj_validate_text_field($item['description'] ?? '', 10, 500)) {
        return false;
    }
    
    // Sanitize data
    $sanitized = array(
        'image' => intval($item['image']),
        'title' => sanitize_text_field($item['title']),
        'description' => wp_kses_post($item['description']),
        'is_featured' => !empty($item['is_featured']),
    );
    
    // Optional link
    if (!empty($item['link']) && motj_validate_link_field($item['link'])) {
        $sanitized['link'] = array(
            'url' => esc_url($item['link']['url']),
            'title' => sanitize_text_field($item['link']['title'] ?? ''),
            'target' => sanitize_text_field($item['link']['target'] ?? ''),
        );
    }
    
    return $sanitized;
}

/**
 * ACF field validation hook for image fields
 */
add_filter('acf/validate_value/type=image', function($valid, $value, $field, $input) {
    if (!$valid) {
        return $valid;
    }
    
    if (!empty($value) && !motj_validate_image_field($value)) {
        return 'Please select a valid image.';
    }
    
    return $valid;
}, 10, 4);

/**
 * ACF field validation hook for text fields
 */
add_filter('acf/validate_value/type=text', function($valid, $value, $field, $input) {
    if (!$valid) {
        return $valid;
    }
    
    if (!empty($value)) {
        $max_length = $field['maxlength'] ?? 500;
        if (!motj_validate_text_field($value, 1, $max_length)) {
            return "Text must be between 1 and {$max_length} characters.";
        }
    }
    
    return $valid;
}, 10, 4);

/**
 * ACF field validation hook for textarea fields
 */
add_filter('acf/validate_value/type=textarea', function($valid, $value, $field, $input) {
    if (!$valid) {
        return $valid;
    }
    
    if (!empty($value)) {
        $max_length = $field['maxlength'] ?? 1000;
        if (!motj_validate_text_field($value, 10, $max_length)) {
            return "Description must be between 10 and {$max_length} characters.";
        }
    }
    
    return $valid;
}, 10, 4);