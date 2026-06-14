<?php
function footerapi($request)
{
    $footermenu = [];
    $t_options  = get_option('tp_opt');

    //Language
    $language = $request->get_param('lang') ?: 'en';

    // Allowed languages
    $allowed_langs = ['en', 'vi', 'ar'];
    if (!in_array($language, $allowed_langs)) {
        $language = 'en';
    }

    //Footer Basic Data
    $footermenu['footer_data'] = [
        'logo'      => $t_options["footer_logo_{$language}"] ?? '',
        'logo_link' => $t_options["footer_logo_link_{$language}"] ?? '',
        'logo_sub_title' => $t_options["footer_logo_sub_title_{$language}"] ?? '',
        'copyright' => $t_options["footer_copyright_{$language}"] ?? '',
    ];

    //Footer Help Card
    $footermenu['footer_help_card'] = [
        'title' => $t_options["footer_help_title_{$language}"] ?? '',

        'button' => [
            'text' => $t_options["footer_help_btn_text_{$language}"] ?? '',
            'url'  => $t_options["footer_help_btn_url_{$language}"] ?? '',
        ],

        'call' => [
            'title'  => $t_options["footer_help_call_title_{$language}"] ?? '',
            'pho_num_desc' => $t_options["footer_help_call_desc_{$language}"] ?? '',
            'pho_num' => $t_options["footer_help_call_number_{$language}"] ?? '',
            'time'   => $t_options["footer_help_call_time_{$language}"] ?? '',
        ],

        'email' => [
            'title'   => $t_options["footer_help_email_title_{$language}"] ?? '',
            'email_desc'    => $t_options["footer_help_email_desc_{$language}"] ?? '',
            'email' => $t_options["footer_help_email_address_{$language}"] ?? '',
            'note'    => $t_options["footer_help_email_note_{$language}"] ?? '',
        ],
    ];

    //Social Media
    $platforms = ['facebook', 'linkedin', 'twitter', 'instagram', 'youtube'];

    foreach ($platforms as $platform) {
        $footermenu['social_media'][$platform] = [
            'logo' => $t_options["{$language}_{$platform}_logo"] ?? '',
            'url'  => $t_options["{$language}_{$platform}_url"] ?? '',
        ];
    }

    //Footer Menu
    $menu_slugs = [
        'en' => 'footer-menus-en',
        'vi' => 'footer-menus-vi',
        'ar' => 'footer-menus-ar',
    ];

    $menu_slug  = $menu_slugs[$language];
    $menu_items = wp_get_nav_menu_items($menu_slug) ?: [];

    if (!empty($menu_items)) {

        $lookup  = [];
        $parents = [];

        foreach ($menu_items as $item) {
            $lookup[$item->ID] = [
                'title'    => $item->title,
                'url'      => $item->url,
                'children' => [],
            ];
            $parents[$item->ID] = $item->menu_item_parent;
        }

        foreach ($parents as $id => $parent_id) {
            if ($parent_id != 0 && isset($lookup[$parent_id])) {
                $lookup[$parent_id]['children'][] = &$lookup[$id];
            }
        }

        foreach ($lookup as $id => $node) {
            if ($parents[$id] == 0) {
                $footermenu['footer_menu'][] = $node;
            }
        }
    }

    //API Response
    return [
        'status'  => true,
        'message' => "Footer data fetched successfully",
        'lang'    => $language,
        'data'    => $footermenu,
    ];
}

//Register REST API
add_action('rest_api_init', function () {
    register_rest_route('api', '/footer', [
        'methods'             => 'GET',
        'callback'            => 'footerapi',
        'permission_callback' => '__return_true',
        'args' => [
            'lang' => [
                'required' => false,
                'type'     => 'string',
                'default'  => 'en',
            ],
        ],
    ]);
});
