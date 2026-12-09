<?php
/**
 * HEADER (top bar on every page)
 * Logo, main menu, contact button and the NL/EN language switch.
 *
 * Where to edit:
 * - Menu items: Weergave > Menu's (Appearance > Menus)
 * - Logo: Weergave > Customizer > Site-identiteit
 * - English text: open the site and click "Translate Site" in the top bar
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site min-h-screen flex flex-col">
	<!-- Hidden link for keyboard and screen reader users to skip the menu -->
	<a class="skip-link screen-reader-text" href="#primary">Naar inhoud</a>

	<?php
	$is_home = is_front_page();
	$waves   = get_template_directory_uri() . '/assets/img/waves.png';
	?>
	<header id="masthead" class="relative isolate px-4 pt-4 <?php echo $is_home ? 'pb-12' : ''; ?>">

		<!-- Wave background, only on the home page -->
		<?php if ( $is_home ) : ?>
			<div class="absolute inset-0 -z-10 bg-cover bg-bottom bg-no-repeat"
				style="background-image: url('<?php echo esc_url( $waves ); ?>');"></div>
		<?php endif; ?>

		<div class="max-w-[1400px] mx-auto flex items-center justify-between gap-6 rounded-full border border-ditlab-teal/40 shadow-sm bg-white/85 backdrop-blur-sm px-6 py-2">

			<!-- Logo (falls back to the site name if no logo is uploaded) -->
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="shrink-0">
				<?php if ( has_custom_logo() ) :
					echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'h-8 w-auto' ) );
				else : ?>
					<span class="text-xl font-bold text-ditlab-blue"><?php bloginfo( 'name' ); ?></span>
				<?php endif; ?>
			</a>

			<!-- Main menu -->
			<nav id="site-navigation">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'menu-1',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'menu_class'     => 'flex items-center gap-8 text-sm',
					'fallback_cb'    => false, // Show nothing instead of a random page list when no menu is set
				) );
				?>
			</nav>

			<div class="flex items-center gap-8 shrink-0">
				<!-- Contact button (gets the "current" style when you're on the contact page) -->
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn shrink-0 <?php echo is_page( 'contact' ) ? 'btn-current' : ''; ?>">Neem contact op</a>

				<!-- NL/EN switch (TranslatePress): goes to the same page in the other language -->
				<?php if ( function_exists( 'trp_custom_language_switcher' ) ) :
					global $TRP_LANGUAGE; // Current language, e.g. nl_NL or en_GB
					$langs = trp_custom_language_switcher(); ?>
					<!-- data-no-translation: stops TranslatePress from translating "NL" and "EN" -->
					<div class="flex items-center border border-[#1A1F5E] rounded-lg overflow-hidden" data-no-translation>
						<?php foreach ( $langs as $lang ) :
							$current = ( $lang['language_code'] === $TRP_LANGUAGE ); ?>
							<a href="<?php echo esc_url( $lang['current_page_url'] ); ?>"
								hreflang="<?php echo esc_attr( $lang['short_language_name'] ); ?>"
								aria-label="<?php echo esc_attr( $lang['language_name'] ); ?>"
								<?php echo $current ? 'aria-current="true"' : ''; ?>
								class="px-2 py-1 text-lg <?php echo $current
									? 'bg-[#1A1F5E] text-[#009E9E] font-bold rounded-lg'
									: 'text-black hover:text-[#4950BC]'; ?>">
								<?php echo esc_html( strtoupper( $lang['short_language_name'] ) ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</header>