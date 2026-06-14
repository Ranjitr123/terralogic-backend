<?php
function headerapi($request)
{
    // ===============================
    // LANGUAGE HANDLING
    // ===============================
    $language = $request->get_param('lang');

    // Default language
    if (empty($language)) {
        $language = 'en';
    }

    // Allowed languages
    $allowed_langs = ['en', 'vi', 'ar'];
    if (!in_array($language, $allowed_langs)) {
        $language = 'en';
    }

    $suffix = '_' . $language;

    // ===============================
    // OPTIONS
    // ===============================
    $t_options = get_option('tp_opt', []);
    if (!is_array($t_options)) {
        $t_options = [];
    }

    // ===============================
    // HEADER LOGO
    // ===============================
    $logo_raw = $t_options["header_logo{$suffix}"] ?? '';
    $logo_url = '';

    if (is_array($logo_raw)) {
        $logo_url = $logo_raw['url'] ?? ($logo_raw['id'] ? wp_get_attachment_url($logo_raw['id']) : '');
    } elseif (is_numeric($logo_raw)) {
        $logo_url = wp_get_attachment_url($logo_raw);
    } elseif (is_string($logo_raw)) {
        $logo_url = $logo_raw;
    }

    $header_data = [
        'image' => $logo_url,
        'url'   => $t_options["header_logo_url{$suffix}"] ?? '',
    ];

    // ===============================
    // BLAZEY AI CTA
    // ===============================
    $icon_image = '';
    if (!empty($t_options['blazey_ai_icon_image'])) {
        if (is_array($t_options['blazey_ai_icon_image'])) {
            $icon_image = $t_options['blazey_ai_icon_image']['url'] ?? '';
        } elseif (is_numeric($t_options['blazey_ai_icon_image'])) {
            $icon_image = wp_get_attachment_url($t_options['blazey_ai_icon_image']);
        } else {
            $icon_image = $t_options['blazey_ai_icon_image'];
        }
    }

    $blazey_ai = [
        'icon_image' => $icon_image,
        'title'      => $t_options["blazey_ai_title{$suffix}"] ?? '',
        'subtitle'   => $t_options["blazey_ai_subtitle{$suffix}"] ?? '',
        'button'     => [
            'text' => $t_options["blazey_ai_btn_text{$suffix}"] ?? '',
            'url'  => $t_options["blazey_ai_btn_url{$suffix}"] ?? '',
        ],
    ];

    // ===============================
    // GET IN TOUCH BLOCKS
    // ===============================
    $get_in_touch_agents_card = [
        'title'    => $t_options["agents_title{$suffix}"] ?? '',
        'subtitle' => $t_options["agents_subtitle{$suffix}"] ?? '',
        'subtitle_one' => $t_options["agents_subtitle_one{$suffix}"] ?? '',
        'button'   => [
            'text' => $t_options["agents_btn_text{$suffix}"] ?? '',
            'url'  => $t_options["agents_btn_url{$suffix}"] ?? '',
        ],
    ];

    $get_in_touch_solutions_card = [
        'title'    => $t_options["solutions_title{$suffix}"] ?? '',
        'subtitle' => $t_options["solutions_subtitle{$suffix}"] ?? '',
        'subtitle_one' => $t_options["solutions_subtitle_one{$suffix}"] ?? '',
        'button'   => [
            'text' => $t_options["solutions_btn_text{$suffix}"] ?? '',
            'url'  => $t_options["solutions_btn_url{$suffix}"] ?? '',
        ],
    ];

    $get_in_touch_companys_card = [
        'title'    => $t_options["company_title{$suffix}"] ?? '',
        'subtitle' => $t_options["company_subtitle{$suffix}"] ?? '',
        'subtitle_one' => $t_options["company_subtitle_one{$suffix}"] ?? '',
        'button'   => [
            'text' => $t_options["company_btn_text{$suffix}"] ?? '',
            'url'  => $t_options["company_btn_url{$suffix}"] ?? '',
        ],
    ];

    $get_in_touch_resources_card = [
        'title'    => $t_options["resources_title{$suffix}"] ?? '',
        'subtitle' => $t_options["resources_subtitle{$suffix}"] ?? '',
        'subtitle_one' => $t_options["resources_subtitle_one{$suffix}"] ?? '',
        'button'   => [
            'text' => $t_options["resources_btn_text{$suffix}"] ?? '',
            'url'  => $t_options["resources_btn_url{$suffix}"] ?? '',
        ],
    ];

        $announcement_bar = [
        'global_start_text'    => $t_options["announcement_bar_start_text{$suffix}"] ?? '',
        'global_middle_text' => $t_options["announcement_bar_middle_text{$suffix}"] ?? '',
        'button'   => [
            'global_cta_link_text' => $t_options["announcement_bar_btn_text{$suffix}"] ?? '',
            'global_cta_url'  => $t_options["announcement_bar_btn_url{$suffix}"] ?? '',
        ],
    ];

    // $announcement_bars_raw = $t_options['announcement_bars'] ?? [];

    // $announcement_bars = [];

    // if (!empty($announcement_bars_raw)) {
    //     foreach ($announcement_bars_raw as $bar) {
    //         $announcement_bars[] = [
    //             'start_text'  => $bar['start_text'] ?? '',
    //             'btn_text'    => $bar['btn_text'] ?? '',
    //             'btn_url'     => $bar['btn_url'] ?? '',
    //         ];
    //     }
    // }

    // ===============================
    // MENUS BY LANGUAGE
    // ===============================
    $main_menu_slug      = 'header-primary-menus-' . $language;
    $secondary_menu_slug = 'header-secondary-menus-' . $language;

    $main_menu_items      = wp_get_nav_menu_items($main_menu_slug) ?: [];
    $secondary_menu_items = wp_get_nav_menu_items($secondary_menu_slug) ?: [];

    // ===============================
    // BUILD MENU TREE
    // ===============================
    $build_menu_tree = function ($menu_items) {
        $lookup = [];
        foreach ($menu_items as $item) {
            $lookup[$item->ID] = [
                'title'    => $item->title,
                'url'      => $item->url,
                'children' => [],
                'icon'     => get_field('header_menu_agents_icon', 'menu_item_' . $item->ID) ?? '',
                'description' => get_field('header_menu_agents_description', 'menu_item_' . $item->ID) ?? '',
            ];
        }
        foreach ($menu_items as $item) {
            if ($item->menu_item_parent && isset($lookup[$item->menu_item_parent])) {
                $lookup[$item->menu_item_parent]['children'][] = $lookup[$item->ID];
            }
        }
        $tree = [];
        foreach ($menu_items as $item) {
            if ($item->menu_item_parent == 0 && isset($lookup[$item->ID])) {
                $tree[] = $lookup[$item->ID];
            }
        }
        return $tree;
    };

    $main_menu      = $build_menu_tree($main_menu_items);
    $secondary_menu = $build_menu_tree($secondary_menu_items);

    // ===============================
    // API RESPONSE
    // ===============================
    return [
        'status' => true,
        'data'   => [
            'header_data'                 => $header_data,
            'get_in_touch_agents_card'    => $get_in_touch_agents_card,
            'get_in_touch_solutions_card' => $get_in_touch_solutions_card,
            'get_in_touch_companys_card'  => $get_in_touch_companys_card,
            'get_in_touch_resources_card' => $get_in_touch_resources_card,
            'blazey_ai'                   => $blazey_ai,
            'announcement_bar'            => $announcement_bar,
            'main_menu'                   => $main_menu,
            'secondary_menu'              => $secondary_menu,
        ],
    ];
}

// ===============================
// REGISTER API
// ===============================
add_action('rest_api_init', function () {
    register_rest_route('api', '/header', [
        'methods'             => 'GET',
        'callback'            => 'headerapi',
        'permission_callback' => '__return_true',
    ]);
});
