<?php
// Control core classes to avoid errors
if (class_exists('CSF')) {


  //THEME OPTIONS CONFIG
  $prefix = 'tp_opt';

  CSF::createOptions($prefix, array(
    'menu_title'       => 'Theme Options',
    'menu_slug'        => 'my-framework',
    'framework_title'  => 'Theme Options',
  ));


  // LANGUAGE DEFINITIONS
  $languages = array(
    'en' => 'English',
    'vi' => 'Vietnamese',
    'ar' => 'Arabic',
  );


  /*---------------ENGLISH HEADER START HERE-------------------*/
  CSF::createSection($prefix, array(
    'title'  => 'Header - English',
    'fields' => array(

      array(
        'id'   => 'header_logo_en',
        'type' => 'upload',
      ),
      array(
        'id'   => 'header_logo_url_en',
        'type' => 'link',
      ),

      // Get in touch data EN for AGENTS
      array(
        'id'    => 'agents_title_en',
        'type'  => 'text',
        'title' => 'Agents Title (EN)',
      ),

      array(
        'id'    => 'agents_subtitle_en',
        'type'  => 'text',
        'title' => 'Agents Subtitle (EN)',
      ),

      array(
        'id'    => 'agents_subtitle_one_en',
        'type'  => 'text',
        'title' => 'Agents Subtitle One (EN)',
      ),

      array(
        'id'    => 'agents_btn_text_en',
        'type'  => 'text',
        'title' => 'Agents Button Text (EN)',
      ),

      array(
        'id'    => 'agents_btn_url_en',
        'type'  => 'text',
        'title' => 'Agents Button URL (EN)',
      ),

      // Get in touch data EN for SOLUTIONS
      array(
        'id'    => 'solutions_title_en',
        'type'  => 'text',
        'title' => 'Solutions Title (EN)',
      ),

      array(
        'id'    => 'solutions_subtitle_en',
        'type'  => 'text',
        'title' => 'Solutions Subtitle (EN)',
      ),

      array(
        'id'    => 'solutions_subtitle_one_en',
        'type'  => 'text',
        'title' => 'Solutions Subtitle One (EN)',
      ),

      array(
        'id'    => 'solutions_btn_text_en',
        'type'  => 'text',
        'title' => 'Solutions Button Text (EN)',
      ),

      array(
        'id'    => 'solutions_btn_url_en',
        'type'  => 'text',
        'title' => 'Solutions Button URL (EN)',
      ),

      // Get in touch data EN for COMPANY
      array(
        'id'    => 'company_title_en',
        'type'  => 'text',
        'title' => 'Company Title (EN)',
      ),

      array(
        'id'    => 'company_subtitle_en',
        'type'  => 'text',
        'title' => 'Company Subtitle (EN)',
      ),

      array(
        'id'    => 'company_subtitle_one_en',
        'type'  => 'text',
        'title' => 'Company Subtitle One (EN)',
      ),

      array(
        'id'    => 'company_btn_text_en',
        'type'  => 'text',
        'title' => 'Company Button Text (EN)',
      ),

      array(
        'id'    => 'company_btn_url_en',
        'type'  => 'text',
        'title' => 'Company Button URL (EN)',
      ),

      // Get in touch data EN for RESOURCES
      array(
        'id'    => 'resources_title_en',
        'type'  => 'text',
        'title' => 'Resources Title (EN)',
      ),

      array(
        'id'    => 'resources_subtitle_en',
        'type'  => 'text',
        'title' => 'Resources Subtitle (EN)',
      ),

      array(
        'id'    => 'resources_subtitle_one_en',
        'type'  => 'text',
        'title' => 'Resources Subtitle One (EN)',
      ),

      array(
        'id'    => 'resources_btn_text_en',
        'type'  => 'text',
        'title' => 'Resources Button Text (EN)',
      ),

      array(
        'id'    => 'resources_btn_url_en',
        'type'  => 'text',
        'title' => 'Resources Button URL (EN)',
      ),

      // ----------  Blazey AI Card for EN ----------
      array(
        'id'    => 'blazey_ai_icon_image',
        'type'  => 'upload',
        'title' => 'Blazey AI Icon Image (EN)',
      ),

      array(
        'id'    => 'blazey_ai_title_en',
        'type'  => 'text',
        'title' => 'Blazey AI Title (EN)',
      ),

      array(
        'id'    => 'blazey_ai_subtitle_en',
        'type'  => 'text',
        'title' => 'Blazey AI Subtitle (EN)',
      ),

      array(
        'id'    => 'blazey_ai_btn_text_en',
        'type'  => 'text',
        'title' => 'Blazey AI Button Text (EN)',
      ),

      array(
        'id'    => 'blazey_ai_btn_url_en',
        'type'  => 'text',
        'title' => 'Blazey AI Button URL (EN)',
      ),

      // Announcement Bar Component
      
      array(
        'id'    => 'announcement_bar_start_text_en',
        'type'  => 'text',
        'title' => 'Announcement Bar Start Text (EN)',
      ),
      array(
        'id'    => 'announcement_bar_middle_text_en',
        'type'  => 'text',
        'title' => 'Announcement Bar Middle Text (EN)',
      ),
      array(
        'id'    => 'announcement_bar_btn_text_en',
        'type'  => 'text',
        'title' => 'Announcement Bar Button Text (EN)',
      ),
      array(
        'id'    => 'announcement_bar_btn_url_en',
        'type'  => 'text',
        'title' => 'Announcement Bar Button URL (EN)',
      ),

      // array(
      //   'id'     => 'announcement_bars',
      //   'type'   => 'group',
      //   'title'  => 'Announcement Bars',
      //   'button_title' => 'Add New Bar',
      //   'max'    => 6,
      //   'fields' => [

      //     array(
      //       'id'    => 'start_text',
      //       'type'  => 'textarea',
      //       'title' => 'Start Text',
      //     ),

      //     array(
      //       'id'    => 'btn_text',
      //       'type'  => 'text',
      //       'title' => 'Button Text',
      //     ),

      //     array(
      //       'id'    => 'btn_url',
      //       'type'  => 'text',
      //       'title' => 'Button URL',
      //     ),

      //   ]
      // ),
    )
  ));

  /*---------------VIETNAM HEADER START HERE-------------------*/

  CSF::createSection($prefix, array(
    'title'  => 'Header - Vietnamese',
    'fields' => array(

      // Header logo
      array(
        'id'   => 'header_logo_vi',
        'type' => 'upload',
        'title' => 'Header Logo (vi)',
      ),
      array(
        'id'   => 'header_logo_url_vi',
        'type' => 'link',
        'title' => 'Header Logo URL (vi)',
      ),

      // Get in touch data vi for AGENTS
      array(
        'id'    => 'agents_title_vi',
        'type'  => 'text',
        'title' => 'Agents Title (vi)',
      ),

      array(
        'id'    => 'agents_subtitle_vi',
        'type'  => 'text',
        'title' => 'Agents Subtitle (vi)',
      ),

      array(
        'id'    => 'agents_subtitle_one_vi',
        'type'  => 'text',
        'title' => 'Agents Subtitle One (vi)',
      ),

      array(
        'id'    => 'agents_btn_text_vi',
        'type'  => 'text',
        'title' => 'Agents Button Text (vi)',
      ),

      array(
        'id'    => 'agents_btn_url_vi',
        'type'  => 'text',
        'title' => 'Agents Button URL (vi)',
      ),

      // Get in touch data vi for SOLUTIONS
      array(
        'id'    => 'solutions_title_vi',
        'type'  => 'text',
        'title' => 'Solutions Title (vi)',
      ),

      array(
        'id'    => 'solutions_subtitle_vi',
        'type'  => 'text',
        'title' => 'Solutions Subtitle (vi)',
      ),

      array(
        'id'    => 'solutions_subtitle_one_vi',
        'type'  => 'text',
        'title' => 'Solutions Subtitle One (vi)',
      ),

      array(
        'id'    => 'solutions_btn_text_vi',
        'type'  => 'text',
        'title' => 'Solutions Button Text (vi)',
      ),

      array(
        'id'    => 'solutions_btn_url_vi',
        'type'  => 'text',
        'title' => 'Solutions Button URL (vi)',
      ),

      // Get in touch data vi for COMPANY
      array(
        'id'    => 'company_title_vi',
        'type'  => 'text',
        'title' => 'Company Title (vi)',
      ),

      array(
        'id'    => 'company_subtitle_vi',
        'type'  => 'text',
        'title' => 'Company Subtitle (vi)',
      ),

      array(
        'id'    => 'company_subtitle_one_vi',
        'type'  => 'text',
        'title' => 'Company Subtitle One (vi)',
      ),

      array(
        'id'    => 'company_btn_text_vi',
        'type'  => 'text',
        'title' => 'Company Button Text (vi)',
      ),

      array(
        'id'    => 'company_btn_url_vi',
        'type'  => 'text',
        'title' => 'Company Button URL (vi)',
      ),

      // Get in touch data vi for RESOURCES
      array(
        'id'    => 'resources_title_vi',
        'type'  => 'text',
        'title' => 'Resources Title (vi)',
      ),

      array(
        'id'    => 'resources_subtitle_vi',
        'type'  => 'text',
        'title' => 'Resources Subtitle (vi)',
      ),

      array(
        'id'    => 'resources_subtitle_one_vi',
        'type'  => 'text',
        'title' => 'Resources Subtitle One (vi)',
      ),

      array(
        'id'    => 'resources_btn_text_vi',
        'type'  => 'text',
        'title' => 'Resources Button Text (vi)',
      ),

      array(
        'id'    => 'resources_btn_url_vi',
        'type'  => 'text',
        'title' => 'Resources Button URL (vi)',
      ),

      // ---------- Blazey AI Card for vi ----------
      array(
        'id'    => 'blazey_ai_icon_image_vi',
        'type'  => 'upload',
        'title' => 'Blazey AI Icon Image (vi)',
      ),

      array(
        'id'    => 'blazey_ai_title_vi',
        'type'  => 'text',
        'title' => 'Blazey AI Title (vi)',
      ),

      array(
        'id'    => 'blazey_ai_subtitle_vi',
        'type'  => 'text',
        'title' => 'Blazey AI Subtitle (vi)',
      ),

      array(
        'id'    => 'blazey_ai_btn_text_vi',
        'type'  => 'text',
        'title' => 'Blazey AI Button Text (vi)',
      ),

      array(
        'id'    => 'blazey_ai_btn_url_vi',
        'type'  => 'text',
        'title' => 'Blazey AI Button URL (vi)',
      ),
      // Announcement Bar Component
      array(
        'id'    => 'announcement_bar_start_text_vi',
        'type'  => 'text',
        'title' => 'Announcement Bar Start Text (VI)',
      ),
      array(
        'id'    => 'announcement_bar_middle_text_vi',
        'type'  => 'text',
        'title' => 'Announcement Bar Middle Text (VI)',
      ),
      array(
        'id'    => 'announcement_bar_btn_text_vi',
        'type'  => 'text',
        'title' => 'Announcement Bar Button Text (VI)',
      ),
      array(
        'id'    => 'announcement_bar_btn_url_vi',
        'type'  => 'text',
        'title' => 'Announcement Bar Button URL (VI)',
      ),
    )
  ));

  /*---------------ARABIC HEADER START HERE-------------------*/

  CSF::createSection($prefix, array(
    'title'  => 'Header - Arabic',
    'fields' => array(

      // Header logo
      array(
        'id'   => 'header_logo_ar',
        'type' => 'upload',
        'title' => 'Header Logo (ar)',
      ),
      array(
        'id'   => 'header_logo_url_ar',
        'type' => 'link',
        'title' => 'Header Logo URL (ar)',
      ),

      // AGENTS
      array(
        'id'    => 'agents_title_ar',
        'type'  => 'text',
        'title' => 'Agents Title (ar)',
      ),
      array(
        'id'    => 'agents_subtitle_ar',
        'type'  => 'text',
        'title' => 'Agents Subtitle (ar)',
      ),
      array(
        'id'    => 'agents_subtitle_one_ar',
        'type'  => 'text',
        'title' => 'Agents Subtitle One (ar)',
      ),
      array(
        'id'    => 'agents_btn_text_ar',
        'type'  => 'text',
        'title' => 'Agents Button Text (ar)',
      ),
      array(
        'id'    => 'agents_btn_url_ar',
        'type'  => 'text',
        'title' => 'Agents Button URL (ar)',
      ),

      // SOLUTIONS
      array(
        'id'    => 'solutions_title_ar',
        'type'  => 'text',
        'title' => 'Solutions Title (ar)',
      ),
      array(
        'id'    => 'solutions_subtitle_ar',
        'type'  => 'text',
        'title' => 'Solutions Subtitle (ar)',
      ),
      array(
        'id'    => 'solutions_subtitle_one_ar',
        'type'  => 'text',
        'title' => 'Solutions Subtitle One (ar)',
      ),
      array(
        'id'    => 'solutions_btn_text_ar',
        'type'  => 'text',
        'title' => 'Solutions Button Text (ar)',
      ),
      array(
        'id'    => 'solutions_btn_url_ar',
        'type'  => 'text',
        'title' => 'Solutions Button URL (ar)',
      ),

      // COMPANY
      array(
        'id'    => 'company_title_ar',
        'type'  => 'text',
        'title' => 'Company Title (ar)',
      ),
      array(
        'id'    => 'company_subtitle_ar',
        'type'  => 'text',
        'title' => 'Company Subtitle (ar)',
      ),
      array(
        'id'    => 'company_subtitle_one_ar',
        'type'  => 'text',
        'title' => 'Company Subtitle One (ar)',
      ),
      array(
        'id'    => 'company_btn_text_ar',
        'type'  => 'text',
        'title' => 'Company Button Text (ar)',
      ),
      array(
        'id'    => 'company_btn_url_ar',
        'type'  => 'text',
        'title' => 'Company Button URL (ar)',
      ),

      // RESOURCES
      array(
        'id'    => 'resources_title_ar',
        'type'  => 'text',
        'title' => 'Resources Title (ar)',
      ),
      array(
        'id'    => 'resources_subtitle_ar',
        'type'  => 'text',
        'title' => 'Resources Subtitle (ar)',
      ),
      array(
        'id'    => 'resources_subtitle_one_ar',
        'type'  => 'text',
        'title' => 'Resources Subtitle One (ar)',
      ),
      array(
        'id'    => 'resources_btn_text_ar',
        'type'  => 'text',
        'title' => 'Resources Button Text (ar)',
      ),
      array(
        'id'    => 'resources_btn_url_ar',
        'type'  => 'text',
        'title' => 'Resources Button URL (ar)',
      ),

      // Blazey AI Card for ar
      array(
        'id'    => 'blazey_ai_icon_image_ar',
        'type'  => 'upload',
        'title' => 'Blazey AI Icon Image (ar)',
      ),
      array(
        'id'    => 'blazey_ai_title_ar',
        'type'  => 'text',
        'title' => 'Blazey AI Title (ar)',
      ),
      array(
        'id'    => 'blazey_ai_subtitle_ar',
        'type'  => 'text',
        'title' => 'Blazey AI Subtitle (ar)',
      ),
      array(
        'id'    => 'blazey_ai_btn_text_ar',
        'type'  => 'text',
        'title' => 'Blazey AI Button Text (ar)',
      ),
      array(
        'id'    => 'blazey_ai_btn_url_ar',
        'type'  => 'text',
        'title' => 'Blazey AI Button URL (ar)',
      ),
      // Announcement Bar Component
      array(
        'id'    => 'announcement_bar_start_text_ar',
        'type'  => 'text',
        'title' => 'Announcement Bar Start Text (AR)',
      ),
      array(
        'id'    => 'announcement_bar_middle_text_ar',
        'type'  => 'text',
        'title' => 'Announcement Bar Middle Text (AR)',
      ),
      array(
        'id'    => 'announcement_bar_btn_text_ar',
        'type'  => 'text',
        'title' => 'Announcement Bar Button Text (AR)',
      ),
      array(
        'id'    => 'announcement_bar_btn_url_ar',
        'type'  => 'text',
        'title' => 'Announcement Bar Button URL (AR)',
      ),
    )
  ));

  // FOOTER – MULTI LANGUAGE (DYNAMIC)
  foreach ($languages as $lang_code => $lang_name) {
    CSF::createSection($prefix, array(
      'title'  => "Footer {$lang_name}",
      'fields' => array(

        array(
          'id'    => "footer_logo_{$lang_code}",
          'type'  => 'upload',
          'title' => "Footer Logo ({$lang_name})",
        ),
        array(
          'id'    => "footer_logo_link_{$lang_code}",
          'type'  => 'link',
          'title' => "Footer Logo Link ({$lang_name})",
        ),
        array(
          'id'    => "footer_logo_sub_title_{$lang_code}",
          'type'  => 'text',
          'title' => "Footer Logo Sub Title ({$lang_name})",
        ),
        array(
          'id'    => "footer_copyright_{$lang_code}",
          'type'  => 'text',
          'title' => "Copyright ({$lang_name})",
        ),
      ),
    ));
  }

  // FOOTER HELP CARD – MULTI LANGUAGE (DYNAMIC)
  foreach ($languages as $lang_code => $lang_name) {
    CSF::createSection($prefix, array(
      'title'  => "Footer Help Card {$lang_name}",
      'fields' => array(

        // CARD MAIN TITLE
        array(
          'id'    => "footer_help_title_{$lang_code}",
          'type'  => 'text',
          'title' => "Card Title ({$lang_name})",
        ),

        // CTA BUTTON
        array(
          'id'    => "footer_help_btn_text_{$lang_code}",
          'type'  => 'text',
          'title' => "Button Text ({$lang_name})",
        ),

        array(
          'id'    => "footer_help_btn_url_{$lang_code}",
          'type'  => 'text',
          'title' => "Button URL ({$lang_name})",
        ),

        // CALL BLOCK
        array(
          'id'    => "footer_help_call_title_{$lang_code}",
          'type'  => 'text',
          'title' => "Call Title ({$lang_name})",
        ),

        // CALL DESCRIPTION TEXT
        array(
          'id'    => "footer_help_call_desc_{$lang_code}",
          'type'  => 'text',
          'title' => "Call Description ({$lang_name})",
        ),

        array(
          'id'    => "footer_help_call_number_{$lang_code}",
          'type'  => 'text',
          'title' => "Phone Number ({$lang_name})",
        ),

        array(
          'id'    => "footer_help_call_time_{$lang_code}",
          'type'  => 'text',
          'title' => "Working Time ({$lang_name})",
        ),

        // EMAIL BLOCK
        array(
          'id'    => "footer_help_email_title_{$lang_code}",
          'type'  => 'text',
          'title' => "Email Title ({$lang_name})",
        ),

        // EMAIL DESCRIPTION TEXT
        array(
          'id'    => "footer_help_email_desc_{$lang_code}",
          'type'  => 'text',
          'title' => "Email Description ({$lang_name})",
        ),

        array(
          'id'    => "footer_help_email_address_{$lang_code}",
          'type'  => 'text',
          'title' => "Support Email ({$lang_name})",
        ),

        array(
          'id'    => "footer_help_email_note_{$lang_code}",
          'type'  => 'text',
          'title' => "Email Note ({$lang_name})",
        ),

      ),
    ));
  }

  // SOCIAL MEDIA – ENGLISH
  CSF::createSection($prefix, array(
    'title'  => 'Social Media English',
    'fields' => array(
      array('id' => 'en_facebook_logo',  'type' => 'upload', 'title' => 'Facebook Logo'),
      array('id' => 'en_facebook_url',   'type' => 'text',   'title' => 'Facebook URL'),
      array('id' => 'en_linkedin_logo',  'type' => 'upload', 'title' => 'LinkedIn Logo'),
      array('id' => 'en_linkedin_url',   'type' => 'text',   'title' => 'LinkedIn URL'),
      array('id' => 'en_twitter_logo',   'type' => 'upload', 'title' => 'Twitter Logo'),
      array('id' => 'en_twitter_url',    'type' => 'text',   'title' => 'Twitter URL'),
      array('id' => 'en_instagram_logo', 'type' => 'upload', 'title' => 'Instagram Logo'),
      array('id' => 'en_instagram_url',  'type' => 'text',   'title' => 'Instagram URL'),
      array('id' => 'en_youtube_logo',   'type' => 'upload', 'title' => 'YouTube Logo'),
      array('id' => 'en_youtube_url',    'type' => 'text',   'title' => 'YouTube URL'),
    )
  ));

  // SOCIAL MEDIA – VIETNAMESE
  CSF::createSection($prefix, array(
    'title'  => 'Social Media Vietnamese',
    'fields' => array(
      array('id' => 'vi_facebook_logo',  'type' => 'upload', 'title' => 'Facebook Logo'),
      array('id' => 'vi_facebook_url',   'type' => 'text',   'title' => 'Facebook URL'),
      array('id' => 'vi_linkedin_logo',  'type' => 'upload', 'title' => 'LinkedIn Logo'),
      array('id' => 'vi_linkedin_url',   'type' => 'text',   'title' => 'LinkedIn URL'),
      array('id' => 'vi_twitter_logo',   'type' => 'upload', 'title' => 'Twitter Logo'),
      array('id' => 'vi_twitter_url',    'type' => 'text',   'title' => 'Twitter URL'),
      array('id' => 'vi_instagram_logo', 'type' => 'upload', 'title' => 'Instagram Logo'),
      array('id' => 'vi_instagram_url',  'type' => 'text',   'title' => 'Instagram URL'),
      array('id' => 'vi_youtube_logo',   'type' => 'upload', 'title' => 'YouTube Logo'),
      array('id' => 'vi_youtube_url',    'type' => 'text',   'title' => 'YouTube URL'),
    )
  ));

  // SOCIAL MEDIA – ARABIC
  CSF::createSection($prefix, array(
    'title'  => 'Social Media Arabic',
    'fields' => array(
      array('id' => 'ar_facebook_logo',  'type' => 'upload', 'title' => 'Facebook Logo'),
      array('id' => 'ar_facebook_url',   'type' => 'text',   'title' => 'Facebook URL'),
      array('id' => 'ar_linkedin_logo',  'type' => 'upload', 'title' => 'LinkedIn Logo'),
      array('id' => 'ar_linkedin_url',   'type' => 'text',   'title' => 'LinkedIn URL'),
      array('id' => 'ar_twitter_logo',   'type' => 'upload', 'title' => 'Twitter Logo'),
      array('id' => 'ar_twitter_url',    'type' => 'text',   'title' => 'Twitter URL'),
      array('id' => 'ar_instagram_logo', 'type' => 'upload', 'title' => 'Instagram Logo'),
      array('id' => 'ar_instagram_url',  'type' => 'text',   'title' => 'Instagram URL'),
      array('id' => 'ar_youtube_logo',   'type' => 'upload', 'title' => 'YouTube Logo'),
      array('id' => 'ar_youtube_url',    'type' => 'text',   'title' => 'YouTube URL'),
    )
  ));
}
