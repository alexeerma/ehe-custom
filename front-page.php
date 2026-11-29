<?php defined( 'ABSPATH' ) || exit; ?>
<?php
get_header();

$ehc_bg       = ehc_opt( 'home', 'hero_bg' );
$ehc_logo     = ehc_opt( 'home', 'hero_logo' );
$ehc_tagline  = ehc_opt( 'home', 'hero_tagline' );
$ehc_team     = ehc_specialists();
$ehc_services = ehc_services();
$ehc_posts    = get_posts( array( 'numberposts' => 9, 'no_found_rows' => true ) );
?>

<section class="ehc-hero">
	<?php if ( $ehc_bg ) : ?>
		<?php echo wp_get_attachment_image( $ehc_bg, 'full', false, array( 'class' => 'ehc-hero__bg', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ) ); ?>
	<?php else : ?>
		<img class="ehc-hero__bg" src="<?php echo esc_url( EHC_URI . '/assets/img/hero-bg.jpg?ver=' . EHC_VERSION ); ?>" width="1024" height="1280" alt="" fetchpriority="high">
		<?php // Dandelion: static seed (multiply) + fibres (screen); fibres animated by assets/js/hero-gl.js on desktop. ?>
		<div class="ehc-hero__flower" aria-hidden="true">
			<img class="ehc-hero__seed" src="<?php echo esc_url( EHC_URI . '/assets/img/flower-seed.jpg?ver=' . EHC_VERSION ); ?>" width="1200" height="900" alt="">
			<img class="ehc-hero__fibers" src="<?php echo esc_url( EHC_URI . '/assets/img/flower-fibers.jpg?ver=' . EHC_VERSION ); ?>" width="1200" height="1200" alt="">
			<canvas class="ehc-hero__gl"></canvas>
		</div>
	<?php endif; ?>
	<span class="ehc-hero__fade" aria-hidden="true"></span>
	<div class="ehc-container ehc-hero__inner">
		<h1 class="ehc-hero__logo">
			<?php if ( $ehc_logo ) : ?>
				<?php echo wp_get_attachment_image( $ehc_logo, 'large', false, array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager' ) ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( EHC_URI . '/assets/img/logo-dark.svg' ); ?>" width="380" height="197" alt="<?php bloginfo( 'name' ); ?>" fetchpriority="high" data-ehc-hero-logo>
			<?php endif; ?>
		</h1>
		<div class="ehc-hero__side">
			<?php if ( $ehc_tagline ) : ?><p class="ehc-hero__tagline"><?php echo nl2br( esc_html( $ehc_tagline ) ); ?></p><?php endif; ?>
			<?php ehc_booking_button( ehc_opt( 'home', 'cta_label' ), 'ehc-button ehc-button--lg' ); ?>
		</div>
	</div>
</section>

<?php if ( $ehc_team ) : ?>
	<section class="ehc-section ehc-section--paper" id="meeskond">
		<div class="ehc-container">
			<?php ehc_section_head( ehc_opt( 'home', 'team_eyebrow' ), ehc_opt( 'home', 'team_heading' ), '', 'center' ); ?>
			<ul class="ehc-people">
				<?php foreach ( $ehc_team as $ehc_p ) { get_template_part( 'template-parts/specialist-card', null, array( 'post' => $ehc_p ) ); } ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/help', null, array( 'class' => 'ehc-section--sand' ) ); ?>

<?php if ( $ehc_services ) : ?>
	<section class="ehc-section ehc-section--linen" id="teenused">
		<div class="ehc-container">
			<div class="ehc-head-row">
				<?php ehc_section_head( ehc_opt( 'home', 'services_eyebrow' ), ehc_opt( 'home', 'services_heading' ) ); ?>
				<?php $ehc_all = ehc_template_url( 'templates/page-services.php' ); ?>
				<?php if ( $ehc_all && ehc_opt( 'home', 'services_link' ) ) : ?>
					<a class="ehc-link" href="<?php echo esc_url( $ehc_all ); ?>"><?php echo esc_html( ehc_opt( 'home', 'services_link' ) ); ?> <span aria-hidden="true">→</span></a>
				<?php endif; ?>
			</div>
			<ul class="ehc-services">
				<?php foreach ( $ehc_services as $ehc_p ) { get_template_part( 'template-parts/service-card', null, array( 'post' => $ehc_p ) ); } ?>
			</ul>
			<?php if ( ehc_opt( 'home', 'services_note' ) ) : ?><p class="ehc-note"><?php echo esc_html( ehc_opt( 'home', 'services_note' ) ); ?></p><?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( '1' === ehc_opt( 'home', 'show_about' ) ) : ?>
	<section class="ehc-section ehc-section--linen">
		<div class="ehc-container"><?php get_template_part( 'template-parts/about-block', null, array( 'button' => true ) ); ?></div>
	</section>
<?php endif; ?>

<?php if ( $ehc_posts ) : ?>
	<section class="ehc-section ehc-section--paper">
		<div class="ehc-container">
			<?php ehc_section_head( ehc_opt( 'home', 'articles_eyebrow' ), ehc_opt( 'home', 'articles_heading' ), '', 'center' ); ?>
			<?php get_template_part( 'template-parts/post-carousel', null, array( 'posts' => $ehc_posts ) ); ?>
			<?php if ( ehc_posts_page_url() && ehc_opt( 'home', 'articles_button' ) ) : ?>
				<p class="ehc-center"><a class="ehc-button ehc-button--outline" href="<?php echo esc_url( ehc_posts_page_url() ); ?>"><?php echo esc_html( ehc_opt( 'home', 'articles_button' ) ); ?></a></p>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<?php get_footer(); ?>
