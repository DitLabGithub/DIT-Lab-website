<?php
/**
 * DIT-LAB THEME FUNCTIONS
 * Everything the theme needs to work: fonts, styles, content types and small helpers.
 *
 * Sections in this file:
 * 1. Theme setup (Underscores defaults)
 * 2. Styles and scripts
 * 3. Content types (Vacatures, Agenda, Team)
 * 4. Helpers used by the templates
 *
 * Translations (English) are done with the TranslatePress plugin, not in code.
 * To change English text: open the site while logged in and click "Translate Site" in the top bar.
 */

if ( ! defined( '_S_VERSION' ) ) {
	define( '_S_VERSION', '1.0.0' );
}


/* =========================================================
 * 1. THEME SETUP (Underscores defaults)
 * ========================================================= */

// Turns on WordPress features: page titles, featured images, the menu, the logo and HTML5 markup
function dit_lab_setup() {
	load_theme_textdomain( 'dit-lab', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	// The main menu, edited in Weergave > Menu's (Appearance > Menus)
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'dit-lab' ),
		)
	);

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	add_theme_support(
		'custom-background',
		apply_filters(
			'dit_lab_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );

	// The DIT-Lab logo in the header, changed in Weergave > Customizer > Site-identiteit
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'dit_lab_setup' );

// Default content width (Underscores default)
function dit_lab_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'dit_lab_content_width', 640 );
}
add_action( 'after_setup_theme', 'dit_lab_content_width', 0 );

// Sidebar widget area (Underscores default, not used in the design)
function dit_lab_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'dit-lab' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'dit-lab' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'dit_lab_widgets_init' );

// Underscores helper files
require get_template_directory() . '/inc/custom-header.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/customizer.php';

if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}


/* =========================================================
 * 2. STYLES AND SCRIPTS
 * ========================================================= */

// Underscores navigation script (and the comment reply script on pages with comments)
function dit_lab_scripts() {
	wp_enqueue_script( 'dit-lab-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'dit_lab_scripts' );

// Google fonts, the compiled Tailwind CSS and the dropdown script
// Tailwind: edit src/input.css and run "npm run dev" to rebuild assets/tailwind.css
function ditlab_tailwind() {
	wp_enqueue_style( 'ditlab-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap', array(), null );
	// filemtime = new version number every time the CSS changes, so browsers don't show an old cached file
	wp_enqueue_style( 'ditlab-tailwind', get_template_directory_uri() . '/assets/tailwind.css', array(), filemtime( get_template_directory() . '/assets/tailwind.css' ) );
	wp_enqueue_script( 'dit-lab-dropdown', get_template_directory_uri() . '/assets/js/dropdown.js', array(), _S_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'ditlab_tailwind' );


/* =========================================================
 * 3. CONTENT TYPES
 * Each one adds its own item to the WordPress admin menu.
 * ========================================================= */

// Vacatures (internships and graduation projects), shown on the Vacatures page
function ditlab_register_vacature() {
	register_post_type( 'vacature', array(
		'labels'       => array(
			'name'          => 'Vacatures',
			'singular_name' => 'Vacature',
			'add_new_item'  => 'Nieuwe vacature',
			'edit_item'     => 'Vacature bewerken',
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-businessperson',
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		'rewrite'      => array( 'slug' => 'vacature' ), // URL: /vacature/name-of-vacature/
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'ditlab_register_vacature' );

// Agenda items (events), shown on the Agenda page
function ditlab_register_agenda() {
	register_post_type( 'agenda', array(
		'labels'       => array(
			'name'          => 'Agenda',
			'singular_name' => 'Agenda-item',
			'add_new_item'  => 'Nieuw agenda-item',
			'edit_item'     => 'Agenda-item bewerken',
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-calendar-alt',
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		'rewrite'      => array( 'slug' => 'agenda' ), // URL: /agenda/name-of-event/
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'ditlab_register_agenda' );

// Team members, shown on the Het team page (no page of their own, so not public)
function ditlab_register_team() {
	register_post_type( 'teamlid', array(
		'labels'    => array(
			'name'          => 'Team',
			'singular_name' => 'Teamlid',
			'add_new_item'  => 'Nieuw teamlid',
		),
		'public'    => false,
		'show_ui'   => true,
		'menu_icon' => 'dashicons-groups',
		'supports'  => array( 'title', 'thumbnail' ),
	) );
}
add_action( 'init', 'ditlab_register_team' );

// Other content types (like Games) and the ACF custom fields
require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/acf-fields.php';


/* =========================================================
 * 4. HELPERS USED BY THE TEMPLATES
 * ========================================================= */

// Saves the reading time (in minutes, 200 words per minute) on every article, so we can sort on it
function ditlab_save_leestijd( $post_id ) {
	if ( wp_is_post_revision( $post_id ) ) return;
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	update_post_meta( $post_id, 'leestijd', max( 1, ceil( $words / 200 ) ) );
}
add_action( 'save_post_post', 'ditlab_save_leestijd' );

// Builds one filter dropdown on the Artikelen page (used for Sorteer op, Categorie and Vakgebied)
// $name = URL parameter, $label = button text, $options = value => text, $current = chosen value
function ditlab_filter_dropdown( $name, $label, $options, $current ) {
	// Show the chosen option on the button, or the label if nothing is chosen
	$shown = ( $current !== '' && isset( $options[ $current ] ) ) ? $options[ $current ] : $label;
	?>
	<details class="group relative" data-filter>
		<summary class="flex items-center gap-2 bg-[#4950BC] text-white font-medium rounded-md px-4 py-2 cursor-pointer list-none [&::-webkit-details-marker]:hidden">
			<span data-label><?php echo esc_html( $shown ); ?></span>
			<svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
		</summary>
		<div class="absolute left-0 top-full mt-1 z-20 min-w-full bg-[#4950BC] rounded-md py-2 shadow-lg">
			<?php foreach ( $options as $value => $text ) : ?>
				<label class="block px-4 py-1.5 text-white whitespace-nowrap cursor-pointer hover:bg-[#1A1F5E]">
					<input type="radio" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" class="hidden peer" <?php checked( $current, $value ); ?>>
					<span class="peer-checked:font-bold"><?php echo esc_html( $text ); ?></span>
				</label>
			<?php endforeach; ?>
		</div>
	</details>
	<?php
}

// Returns the date of an agenda item as text, e.g. "Donderdag 10-6-2026" (English on English pages)
function ditlab_agenda_date( $post_id ) {
	$date = get_field( 'event_date', $post_id );
	if ( ! $date ) return '';
	return ucfirst( date_i18n( 'l j-n-Y', strtotime( $date ) ) );
}

require get_template_directory() . '/inc/detail-form-upload.php';