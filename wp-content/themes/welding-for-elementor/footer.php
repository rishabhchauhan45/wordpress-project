<?php
if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}
?>
<?php get_template_part('template-parts/footer/footer'); ?>

<!-- smooth-content div end -->
</div>
</div>

<!-- Back to top button -->
<?php if (get_theme_mod('welding_for_elementor_back_to_top', true)) : ?>
  <button id="back-to-top" aria-label="<?php esc_attr_e('Back to top', 'welding-for-elementor'); ?>">
    <i class="fa fa-arrow-up"></i>
  </button>
<?php endif; ?>
<!-- WordPress footer scripts -->
<?php wp_footer(); ?>
</body>

</html>