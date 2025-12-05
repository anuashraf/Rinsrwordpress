<?php
/**
 * Rinsr Custom Template functions and definitions
 *
 * @package RinsrCustomTemplate
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Theme setup.
 */
function rinsr_custom_template_setup() {
	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable post thumbnails.
	add_theme_support( 'post-thumbnails' );

	// Register a primary menu.
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'rinsr-custom-template' ),
		)
	);
}
add_action( 'after_setup_theme', 'rinsr_custom_template_setup' );

/**
 * Enqueue styles.
 */
// function rinsr_custom_template_enqueue_styles() {
// 	wp_enqueue_style(
// 		'rinsr-custom-template-style',
// 		get_stylesheet_uri(),
// 		array(),
// 		wp_get_theme()->get( 'Version' )
// 	);

// 	wp_enqueue_script(
//         'rinsr-custom-template-script',
//         get_stylesheet_directory_uri() . '/js/custom.js',
//         array('jquery'),         // dependencies (optional)
//         wp_get_theme()->get( 'Version' ),
//         true                     // load in footer
//     );
// }
// add_action( 'wp_enqueue_scripts', 'rinsr_custom_template_enqueue_styles' );


function rinsr_custom_template_enqueue_styles() {
    wp_enqueue_style(
        'rinsr-custom-template-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );

    // GSAP 2 (TweenMax) — required for the animation code that uses TimelineLite, SlowMo, Elastic
    wp_enqueue_script(
        'gsap-tweenmax',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/2.1.3/TweenMax.min.js',
        array(),
        '2.1.3',
        true
    );

    // Then your custom script (depends on jQuery and GSAP)
    wp_enqueue_script(
        'rinsr-custom-template-script',
        get_stylesheet_directory_uri() . '/js/custom.js',
        array('jquery','gsap-tweenmax'), // important: ensure gsap loads first
        wp_get_theme()->get( 'Version' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'rinsr_custom_template_enqueue_styles' );


// after wp_enqueue_script( 'rinsr-custom-template-script', ... );
wp_localize_script( 'rinsr-custom-template-script', 'rinsr_ajax', array(
    'ajax_url' => admin_url( 'admin-ajax.php' ),
    'nonce'    => wp_create_nonce( 'rinsr-waitlist-nonce' ),
) );

// optional libs for Lottie & confetti (enqueue once)
wp_enqueue_script( 'lottie', 'https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.9.6/lottie.min.js', array(), null, true );
wp_enqueue_script( 'confetti', 'https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js', array(), null, true );




/**
 * Allow JSON uploads in the media library.
 *
 * @param array $mimes Existing MIME types.
 * @return array Filtered MIME types.
 */
function rinsr_custom_template_allow_json_uploads( $mimes ) {
	$mimes['json'] = 'application/json';
	return $mimes;
}
add_filter( 'upload_mimes', 'rinsr_custom_template_allow_json_uploads' );

function enqueue_lottie_script() {
    wp_enqueue_script(
        'lottie-js',
        'https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.9.6/lottie.min.js',
        array(),
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'enqueue_lottie_script');

function lottie_shortcode($atts) {
    $atts = shortcode_atts(
        array(
            'src' => '',
            'width' => '100%',
            'height' => '400px',
            'id' => 'lottie-' . rand(1000, 9999)
        ),
        $atts,
        'lottie'
    );

    ob_start(); ?>

    <div id="<?php echo $atts['id']; ?>" class="lottie-animation"
         style="width:<?php echo $atts['width']; ?>; height:<?php echo $atts['height']; ?>;">
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            lottie.loadAnimation({
                container: document.getElementById("<?php echo $atts['id']; ?>"),
                renderer: 'svg',
                loop: true,
                autoplay: true,
                path: "<?php echo esc_url($atts['src']); ?>"
            });
        });
    </script>

    <?php
    return ob_get_clean();
}
add_shortcode('lottie', 'lottie_shortcode');


add_action( 'wp_ajax_nopriv_rinsr_waitlist_submit', 'rinsr_waitlist_submit' );
add_action( 'wp_ajax_rinsr_waitlist_submit', 'rinsr_waitlist_submit' );

function rinsr_waitlist_submit() {
    check_ajax_referer( 'rinsr-waitlist-nonce', 'nonce' );

    $name    = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email   = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $phone   = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $country = isset($_POST['country']) ? sanitize_text_field(wp_unslash($_POST['country'])) : '';

    if ( empty($name) || ! is_email($email) ) {
        wp_send_json_error( array('message' => 'Invalid data') );
    }

    $entries = get_option('rinsr_waitlist_entries', array());
    $entries[] = array(
      'name' => $name,
      'email' => $email,
      'phone' => $phone,
      'country' => $country,
      'time' => current_time('mysql'),
    );
    update_option('rinsr_waitlist_entries', $entries);

    // email admin
    wp_mail( get_option('admin_email'), 'New Waitlist signup: ' . $name, "Name: $name\nEmail: $email\nPhone: $phone\nCountry: $country" );

    wp_send_json_success( array('message' => 'Saved') );
}



