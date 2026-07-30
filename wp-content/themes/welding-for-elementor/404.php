<?php
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
get_header();
?>
<section class="tr-error-ptb pt-100 pb-100">
    <div class="container">
        <div class="col-12">
            <div class="tr-error-content text-center">
                <h1 class="tr-error-title"><?php echo esc_html__('404', 'welding-for-elementor'); ?></h1>
                <h2 class="tr-error-subtitle"><?php echo esc_html__('Page not found', 'welding-for-elementor'); ?></h2>
                <p><?php echo esc_html__("Whoops, this is embarrassing. Looks like the page you were looking for wasn't found.", "welding-for-elementor"); ?></p>
                <a class="tr-btn mt-20" href="<?php echo esc_url(home_url('/')); ?>">
                    <span><?php echo esc_html__("Back to Home", "welding-for-elementor"); ?></span>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>