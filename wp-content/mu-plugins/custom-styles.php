<?php
/**
 * Plugin Name: Custom Frontend Styles
 * Description: Adds premium UI/UX CSS to the frontend
 */

add_action('wp_head', function() {
?>
<style>
/* ========== GLOBAL RESETS ========== */
body {
    font-family: 'Open Sans', sans-serif;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    overflow-x: hidden;
}

/* Hide default page title */
.entry-title,
.page .entry-title,
.page-title,
h1.wp-block-post-title,
.elementor-page-title {
    display: none !important;
}

/* Remove default WP spacing */
.page .entry-content,
.site-content .entry-content {
    margin: 0;
    padding: 0;
}
.site-content,
.site-main {
    padding: 0 !important;
    margin: 0 !important;
}
.entry-header {
    display: none !important;
}

/* ========== STICKY HEADER ========== */
.sticky-header-custom {
    position: sticky !important;
    top: 0 !important;
    z-index: 9999 !important;
    width: 100% !important;
    transition: box-shadow 0.3s ease;
}

/* ========== BUTTONS ========== */
.elementor-button {
    transition: all 0.3s ease !important;
    cursor: pointer;
}
.elementor-button:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 20px rgba(224, 90, 71, 0.3) !important;
    opacity: 0.92;
}

/* ========== SERVICE CARDS ========== */
.service-card {
    transition: transform 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94), box-shadow 0.35s ease !important;
}
.service-card:hover {
    transform: translateY(-12px) !important;
    box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.12) !important;
}

/* ========== ICON STYLING ========== */
.elementor-icon i {
    transition: transform 0.3s ease, color 0.3s ease;
}
.service-card:hover .elementor-icon i {
    transform: scale(1.15);
}

/* ========== IMAGES ========== */
.elementor-image img {
    transition: transform 0.4s ease !important;
}
.elementor-image:hover img {
    transform: scale(1.03) !important;
}

/* ========== SECTION ANIMATIONS ========== */
.elementor-element {
    transition: opacity 0.5s ease;
}

/* ========== FORM INPUTS ========== */
input[type="text"]:focus,
input[type="email"]:focus,
textarea:focus {
    border-color: #E05A47 !important;
    box-shadow: 0 0 0 3px rgba(224, 90, 71, 0.1) !important;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

/* ========== LINKS ========== */
a {
    transition: color 0.3s ease;
}
footer a:hover,
.elementor-element a:hover {
    color: #E05A47 !important;
}

/* ========== RESPONSIVE: TABLET ========== */
@media (max-width: 1024px) {
    .elementor-container {
        flex-wrap: wrap !important;
    }
    .service-card,
    .e-con-inner > .e-con {
        width: 100% !important;
        min-width: 100% !important;
    }
}

/* ========== RESPONSIVE: MOBILE ========== */
@media (max-width: 768px) {
    .sticky-header-custom {
        padding: 10px 15px !important;
    }
    .sticky-header-custom .e-con {
        flex-direction: column !important;
        gap: 10px !important;
        width: 100% !important;
    }
    h1.elementor-heading-title,
    .elementor-heading-title {
        font-size: 28px !important;
        line-height: 1.2 !important;
    }
    .e-con {
        flex-direction: column !important;
        width: 100% !important;
    }
    .e-con-inner > .e-con {
        width: 100% !important;
    }
}

/* ========== SCROLLBAR ========== */
::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-track {
    background: #F4F7FB;
}
::-webkit-scrollbar-thumb {
    background: #020C1B;
    border-radius: 4px;
}
::-webkit-scrollbar-thumb:hover {
    background: #E05A47;
}

/* ========== SELECTION ========== */
::selection {
    background: #E05A47;
    color: #fff;
}
</style>
<?php
});

// Enqueue Google Font
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('google-font-open-sans', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap', [], null);
});
