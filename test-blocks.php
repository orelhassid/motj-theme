<?php
/**
 * Simple test script to verify ACF blocks are working
 * 
 * This file can be run from the WordPress admin or via WP-CLI
 * to test if the blocks are properly registered and configured.
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit('Direct access not allowed.');
}

/**
 * Test ACF blocks registration
 */
function motj_test_blocks_registration() {
    $results = array();
    
    // Expected blocks with ya/ prefix
    $expected_blocks = array(
        'ya/main-hero',
        'ya/education', 
        'ya/exhibitions',
        'ya/tours'
    );
    
    // Check if ACF is active
    if (!function_exists('acf_register_block_type')) {
        $results['acf_status'] = 'ERROR: ACF Pro is not active or installed';
        return $results;
    }
    
    $results['acf_status'] = 'OK: ACF Pro is active';
    
    // Get registered block types
    $registered_blocks = WP_Block_Type_Registry::get_instance()->get_all_registered();
    
    // Check each expected block
    foreach ($expected_blocks as $block_name) {
        if (isset($registered_blocks[$block_name])) {
            $results['blocks'][$block_name] = 'OK: Block registered';
        } else {
            $results['blocks'][$block_name] = 'ERROR: Block not registered';
        }
    }
    
    // Check if block.json files exist
    $theme_path = get_stylesheet_directory();
    foreach ($expected_blocks as $block_name) {
        $folder_name = str_replace('ya/', '', $block_name);
        $block_json_path = $theme_path . '/template-parts/blocks/' . $folder_name . '/block.json';
        
        if (file_exists($block_json_path)) {
            $results['block_json'][$block_name] = 'OK: block.json exists';
        } else {
            $results['block_json'][$block_name] = 'ERROR: block.json missing';
        }
    }
    
    // Check if ACF field groups exist
    $expected_field_groups = array(
        'group_blocks_hero_slider',
        'group_blocks_education',
        'group_blocks_exhibitions', 
        'group_blocks_tours'
    );
    
    foreach ($expected_field_groups as $group_key) {
        $group = acf_get_field_group($group_key);
        if ($group) {
            $results['field_groups'][$group_key] = 'OK: Field group exists';
        } else {
            $results['field_groups'][$group_key] = 'ERROR: Field group missing';
        }
    }
    
    return $results;
}

/**
 * Display test results
 */
function motj_display_test_results() {
    $results = motj_test_blocks_registration();
    
    echo "<div style='background: #fff; padding: 20px; margin: 20px; border: 1px solid #ccc;'>";
    echo "<h2>MOTJ Blocks Test Results</h2>";
    
    foreach ($results as $category => $items) {
        echo "<h3>" . ucfirst(str_replace('_', ' ', $category)) . "</h3>";
        
        if (is_array($items)) {
            echo "<ul>";
            foreach ($items as $item => $status) {
                $color = strpos($status, 'OK:') === 0 ? 'green' : 'red';
                echo "<li style='color: {$color};'><strong>{$item}:</strong> {$status}</li>";
            }
            echo "</ul>";
        } else {
            $color = strpos($items, 'OK:') === 0 ? 'green' : 'red';
            echo "<p style='color: {$color};'>{$items}</p>";
        }
    }
    
    echo "</div>";
}

// Add admin page for testing (only for administrators)
if (is_admin() && current_user_can('administrator')) {
    add_action('admin_menu', function() {
        add_submenu_page(
            'tools.php',
            'Test MOTJ Blocks',
            'Test MOTJ Blocks', 
            'administrator',
            'test-motj-blocks',
            'motj_display_test_results'
        );
    });
}

// WP-CLI command (if WP-CLI is available)
if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::add_command('motj test-blocks', function() {
        $results = motj_test_blocks_registration();
        
        WP_CLI::line('MOTJ Blocks Test Results:');
        WP_CLI::line('========================');
        
        foreach ($results as $category => $items) {
            WP_CLI::line('');
            WP_CLI::line(strtoupper(str_replace('_', ' ', $category)) . ':');
            
            if (is_array($items)) {
                foreach ($items as $item => $status) {
                    if (strpos($status, 'OK:') === 0) {
                        WP_CLI::success("{$item}: {$status}");
                    } else {
                        WP_CLI::error("{$item}: {$status}");
                    }
                }
            } else {
                if (strpos($items, 'OK:') === 0) {
                    WP_CLI::success($items);
                } else {
                    WP_CLI::error($items);
                }
            }
        }
    });
}