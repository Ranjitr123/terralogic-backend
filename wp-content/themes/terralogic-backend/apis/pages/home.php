<?php
function all_pages_data($request)
{
    // Get slug from URL
    $slug = sanitize_text_field($request['slug']);

    // Fetch page by slug
    $args = array(
        'name'        => $slug,
        'post_type'   => 'page',
        'post_status' => 'publish',
        'numberposts' => 1,
    );

    $pages = get_posts($args);

    if (empty($pages)) {
        return new WP_Error(
            'page_not_found',
            'Page not found: ' . $slug,
            array('status' => 404)
        );
    }

    $page = $pages[0];

    // Flexible Content
    if (have_rows('all_common_components', $page->ID)) {
        while (have_rows('all_common_components', $page->ID)) {
            the_row();

            switch (get_row_layout()) {
// Home Hero Banner
                case 'home_hero_banner':
                    $herobanner = array(
                        'layout' => 'home_hero_banner',                    
                        'sliders' => array(),
                    );

                    $sliders = get_sub_field('hero_banner_repeater');
                    if ($sliders) {
                        foreach ($sliders as $slider) {
                            $herobanner['sliders'][] = array(
                                'tiles' => $slider['hero_banner_title'] ?? '',
                                'heading' => $slider['hero_banner_heading'] ?? '',
                                'sub_heading' => $slider['hero_banner_sub_heading'] ?? '',
                                'description' => $slider['hero_banner_description'] ?? '',
                                'image' => $slider['hero_banner_image'] ?? '',
                                'cta_text' => $slider['hero_banner_cta_text'] ?? '',
                                'cta_url' => $slider['hero_banner_cta_url'] ?? '',
                            );
                        }
                    }

                    $data['hero_banner'] = $herobanner;
                    break;
// Home Our Services section
case 'home_service_cards':

    $ourservices = array(
        'layout' => 'home_service_cards',
        'title' => get_sub_field('home_services_title'),
        'heading' => get_sub_field('home_services_heading'),
        'cards' => array(),
    );

    $cards = get_sub_field('our_services_cards_repeater');

    if (!empty($cards)) {
        foreach ($cards as $card) {
            $ourservices['service_cards'][] = array(
                'icon' => !empty($card['our_services_card_icon']['url'])
                    ? $card['our_services_card_icon']['url']
                    : '',
                'title' => $card['our_services_card_title'] ?? '',
                'description' => $card['our_services_card_description'] ?? '',
                'cta_text' => $card['our_services_card_cta_text'] ?? '',
                'cta_url' => $card['our_services_card_cta_url'] ?? '',
                'cta_icon' => !empty($card['our_services_card_cta_icon']['url'])
                    ? $card['our_services_card_cta_icon']['url']
                    : '',
            );
        }
    }

    $data['our_services'] = $ourservices;

    break;
            }
        }
    }

    return array(
        'status'  => true,
        'message' => 'success',
        'data'    => $data,
    );
}

// Register API Route
add_action('rest_api_init', function () {
    register_rest_route('api', '/pages/(?P<slug>[a-zA-Z0-9-]+)', array(
        'methods'  => array('POST'),
        'callback' => 'all_pages_data',
    ));
});


?>