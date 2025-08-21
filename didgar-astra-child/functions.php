
<?php
/**
 * Didgar Astra Child functions
 */

// Enqueue Vazirmatn font via CDN + child style
add_action('wp_enqueue_scripts', function() {
  // Vazirmatn variable font (SIL OFL) via jsDelivr (no blocking style set here)
  wp_enqueue_style('vazirmatn', 'https://cdn.jsdelivr.net/npm/vazirmatn@33.0.2/dist/font-face.css', [], null);
  wp_enqueue_style('didgar-child-style', get_stylesheet_uri(), ['vazirmatn'], wp_get_theme()->get('Version'));
});

// Force RTL if site language is fa_IR
add_filter('locale', function($locale){
  if (is_admin()) return $locale;
  return $locale;
});

// Hide phone numbers until order placed (basic heuristic)
add_filter('the_content', function($content){
  // Mask obvious phone patterns to discourage off-platform contact
  $content = preg_replace('/(0\d{2,3}[\s-]?\d{3}[\s-]?\d{4})/u', '<span class="masked-phone" title="برای امنیت، تماس پس از ثبت سفارش نمایش داده می‌شود">****-***-***</span>', $content);
  return $content;
}, 20);

// Add body class for didgar brand
add_filter('body_class', function($classes){
  $classes[] = 'didgar-brand';
  return $classes;
});

// Simple endpoint placeholder for AI matching (to be implemented via FastAPI microservice)
add_action('rest_api_init', function(){
  register_rest_route('didgar/v1', '/match', [
    'methods'  => 'POST',
    'callback' => function(WP_REST_Request $request){
      $params = $request->get_json_params();
      // Expect: description, city, lat, lng, skills[]
      return new WP_REST_Response([
        'ok' => true,
        'message' => 'AI Matching placeholder – connect FastAPI service here.',
        'input' => $params,
        'candidates' => []
      ], 200);
    },
    'permission_callback' => '__return_true'
  ]);
});
