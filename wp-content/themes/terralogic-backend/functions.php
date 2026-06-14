<?php

//error lodging for debugging
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

//included the all pages files
require_once 'apis/pages/pages.php';

//included the all posts files
require_once 'post-types/post-type.php';

//cpt feature image code 
add_theme_support('post-thumbnails');

//remove the p tags code
remove_filter('the_content', 'wpautop');
remove_filter('acf_the_content', 'wpautop');

// To call taxonomy categories
function getTermsNameInArray($post_id, $taxonomy = 'category')
{

    if (!$post_id) {
        return [];
    }

    $terms = get_the_terms($post_id, $taxonomy);

    if (is_wp_error($terms) || empty($terms)) {
        return [];
    }

    return wp_list_pluck($terms, 'name');
}

//nav bar apis
require_once 'inc/header.php';
require_once 'inc/footer.php';
require_once 'inc/junk_remove.php';
require_once 'inc/custom-admin-welcome.php';
require_once 'inc/admin/codestar-framework.php';
require_once 'inc/admin-options.php';

//To add the header and footer menus
function menu_reg()
{
    register_nav_menus(
        array(
            'header_menus' => __('Header Menus'),
            'footer_menus' => __('Footer Menus'),
        )
    );
}
add_action('init', 'menu_reg');

// Build a hierarchical tree structure for menu items
function buildTree(array &$elements, $parentId = 0)
{
    $branch = array();
    $i = 0;
    foreach ($elements as &$element) {
        if ($element->menu_item_parent == $parentId) {
            $children = buildTree($elements, $element->ID);
            if ($children)
                $element->wpse_children = $children;

            $branch[$i++] = $element;
            unset($element);
        }
    }
    return $branch;
}

function wpse_nav_menu_2_tree($menu_id)
{
    $items = wp_get_nav_menu_items($menu_id);
    return $items ? buildTree($items, 0) : null;
}

// To add SVG images, we have added the code below
// function allow_svg_upload($mimes)
// {
//     $mimes['svg'] = 'image/svg+xml';
//     return $mimes;
// }
// add_filter('upload_mimes', 'allow_svg_upload');




