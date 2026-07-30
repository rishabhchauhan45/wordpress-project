<?php
require_once('wp-load.php');
$page = get_page_by_title('Home');
if (!$page) {
    echo "Home page not found.";
    exit;
}

function rand_id() { return substr(md5(uniqid(rand(), true)), 0, 7); }

function make_container($settings = [], $elements = [], $isInner = false) {
    return [
        "id" => rand_id(),
        "elType" => "container",
        "settings" => $settings,
        "elements" => $elements,
        "isInner" => $isInner
    ];
}

function make_widget($type, $settings = []) {
    return [
        "id" => rand_id(),
        "elType" => "widget",
        "widgetType" => $type,
        "settings" => $settings,
        "elements" => []
    ];
}

$sections = [];

// 1. Header (Sticky)
$sections[] = make_container([
    "_css_classes" => "sticky-header-custom",
    "direction" => "row",
    "justify_content" => "space-between",
    "align_items" => "center",
    "padding" => ["unit" => "px", "top" => "20", "right" => "5%", "bottom" => "20", "left" => "5%", "isLinked" => false],
    "background_background" => "classic",
    "background_color" => "#FFFFFF",
    "box_shadow_box_shadow_type" => "yes",
    "box_shadow_box_shadow" => ["horizontal" => 0, "vertical" => 4, "blur" => 20, "spread" => 0, "color" => "rgba(0,0,0,0.05)"]
], [
    make_container(["width" => "30%"], [
        make_widget("heading", ["title" => "BrandLogo.", "title_color" => "#020C1B", "typography_typography" => "custom", "typography_font_weight" => "800", "typography_font_size" => ["unit" => "px", "size" => 24]])
    ], true),
    make_container(["width" => "70%", "justify_content" => "flex-end", "direction" => "row", "align_items" => "center", "gap" => ["unit" => "px", "size" => 30]], [
        make_widget("html", ["html" => "<style>.sticky-header-custom { position: sticky !important; top: 0 !important; z-index: 9999 !important; width: 100%; }</style>"]),
        make_widget("heading", ["title" => "Home &nbsp;&nbsp;&nbsp; About &nbsp;&nbsp;&nbsp; Services &nbsp;&nbsp;&nbsp; Contact", "title_color" => "#5B6B7C", "typography_typography" => "custom", "typography_font_weight" => "600", "typography_font_size" => ["unit" => "px", "size" => 15]]),
        make_widget("button", ["text" => "Get a Quote", "button_background_color" => "#E05A47", "border_radius" => ["unit" => "px", "top" => "30", "right" => "30", "bottom" => "30", "left" => "30", "isLinked" => true], "typography_typography" => "custom", "typography_font_weight" => "600", "padding" => ["unit" => "px", "top" => "12", "right" => "24", "bottom" => "12", "left" => "24", "isLinked" => false]])
    ], true)
]);

// 2. Hero
$sections[] = make_container([
    "min_height" => ["unit" => "vh", "size" => 95],
    "background_background" => "gradient",
    "background_color" => "#020C1B",
    "background_color_b" => "#071D3A",
    "background_gradient_type" => "linear",
    "background_gradient_angle" => ["unit" => "deg", "size" => 135],
    "justify_content" => "center",
    "align_items" => "center",
    "content_width" => "boxed",
    "padding" => ["unit" => "px", "top" => "0", "right" => "5%", "bottom" => "0", "left" => "5%", "isLinked" => false]
], [
    make_widget("heading", ["title" => "Empower Your Business<br>With Premium Solutions.", "title_color" => "#FFFFFF", "align" => "center", "typography_typography" => "custom", "typography_font_weight" => "800", "typography_font_size" => ["unit" => "px", "size" => 64], "typography_line_height" => ["unit" => "em", "size" => 1.1], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "20", "left" => "0", "isLinked" => false]]),
    make_widget("text-editor", ["editor" => "<p style='color:#A6B4C4;text-align:center;font-size:20px;max-width:700px;margin:0 auto;line-height:1.6;'>We deliver state-of-the-art enterprise solutions designed to accelerate your growth and scale your operations beautifully.</p>", "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "40", "left" => "0", "isLinked" => false]]),
    make_container(["direction" => "row", "justify_content" => "center", "gap" => ["unit" => "px", "size" => 20]], [
        make_widget("button", ["text" => "Get Started Today", "button_background_color" => "#E05A47", "border_radius" => ["unit" => "px", "top" => "30", "right" => "30", "bottom" => "30", "left" => "30", "isLinked" => true], "padding" => ["unit" => "px", "top" => "16", "right" => "32", "bottom" => "16", "left" => "32", "isLinked" => false], "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 16]]),
        make_widget("button", ["text" => "Learn More", "button_background_color" => "transparent", "button_text_color" => "#FFFFFF", "button_border_border" => "solid", "button_border_width" => ["unit" => "px", "top" => "2", "right" => "2", "bottom" => "2", "left" => "2", "isLinked" => true], "button_border_color" => "#FFFFFF", "border_radius" => ["unit" => "px", "top" => "30", "right" => "30", "bottom" => "30", "left" => "30", "isLinked" => true], "padding" => ["unit" => "px", "top" => "14", "right" => "32", "bottom" => "14", "left" => "32", "isLinked" => false], "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 16]])
    ], true)
]);

// 3. About
$sections[] = make_container([
    "direction" => "row",
    "padding" => ["unit" => "px", "top" => "120", "right" => "5%", "bottom" => "120", "left" => "5%", "isLinked" => false],
    "align_items" => "center",
    "gap" => ["unit" => "px", "size" => 60]
], [
    make_container(["width" => "50%"], [
        make_widget("image", ["image" => ["url" => "https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80"], "border_radius" => ["unit" => "px", "top" => "20", "right" => "20", "bottom" => "20", "left" => "20", "isLinked" => true], "box_shadow_box_shadow_type" => "yes", "box_shadow_box_shadow" => ["horizontal" => 0, "vertical" => 20, "blur" => 40, "spread" => -10, "color" => "rgba(2,12,27,0.2)"]])
    ], true),
    make_container(["width" => "50%"], [
        make_widget("heading", ["title" => "ABOUT OUR COMPANY", "title_color" => "#E05A47", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 14], "typography_letter_spacing" => ["unit" => "px", "size" => 2], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "10", "left" => "0", "isLinked" => false]]),
        make_widget("heading", ["title" => "Building the Future of Enterprise Software.", "title_color" => "#020C1B", "typography_typography" => "custom", "typography_font_weight" => "800", "typography_font_size" => ["unit" => "px", "size" => 42], "typography_line_height" => ["unit" => "em", "size" => 1.2], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "20", "left" => "0", "isLinked" => false]]),
        make_widget("text-editor", ["editor" => "<p style='color:#5B6B7C;font-size:18px;line-height:1.7;margin-bottom:30px;'>With over a decade of experience, we provide exceptional digital solutions that transform businesses. Our dedicated team focuses on scalable architecture, beautiful design, and robust performance.</p>"]),
        make_widget("button", ["text" => "Discover More", "button_background_color" => "transparent", "button_text_color" => "#020C1B", "button_border_border" => "solid", "button_border_width" => ["unit" => "px", "top" => "2", "right" => "2", "bottom" => "2", "left" => "2", "isLinked" => true], "button_border_color" => "#020C1B", "border_radius" => ["unit" => "px", "top" => "30", "right" => "30", "bottom" => "30", "left" => "30", "isLinked" => true], "padding" => ["unit" => "px", "top" => "14", "right" => "32", "bottom" => "14", "left" => "32", "isLinked" => false], "typography_typography" => "custom", "typography_font_weight" => "700"])
    ], true)
]);

// 4. Services (Cards)
$card_settings = [
    "background_background" => "classic",
    "background_color" => "#FFFFFF",
    "padding" => ["unit" => "px", "top" => "50", "right" => "40", "bottom" => "50", "left" => "40", "isLinked" => false],
    "border_radius" => ["unit" => "px", "top" => "16", "right" => "16", "bottom" => "16", "left" => "16", "isLinked" => true],
    "box_shadow_box_shadow_type" => "yes",
    "box_shadow_box_shadow" => ["horizontal" => 0, "vertical" => 15, "blur" => 35, "spread" => -5, "color" => "rgba(0,0,0,0.05)"],
    // Elementor doesn't support hover transform via JSON easily without PRO, but we can add CSS to the container via html widget
];

$sections[] = make_container([
    "padding" => ["unit" => "px", "top" => "120", "right" => "5%", "bottom" => "120", "left" => "5%", "isLinked" => false],
    "background_background" => "classic",
    "background_color" => "#F4F7FB"
], [
    make_widget("html", ["html" => "<style>.service-card { transition: transform 0.3s ease, box-shadow 0.3s ease; } .service-card:hover { transform: translateY(-10px); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.1) !important; }</style>"]),
    make_widget("heading", ["title" => "OUR EXPERTISE", "title_color" => "#E05A47", "align" => "center", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 14], "typography_letter_spacing" => ["unit" => "px", "size" => 2]]),
    make_widget("heading", ["title" => "Services We Provide", "title_color" => "#020C1B", "align" => "center", "typography_typography" => "custom", "typography_font_weight" => "800", "typography_font_size" => ["unit" => "px", "size" => 42], "margin" => ["unit" => "px", "top" => "10", "right" => "0", "bottom" => "60", "left" => "0", "isLinked" => false]]),
    make_container(["direction" => "row", "gap" => ["unit" => "px", "size" => 30], "justify_content" => "space-between"], [
        make_container(array_merge(["width" => "32%", "_css_classes" => "service-card"], $card_settings), [
            make_widget("icon", ["icon" => ["value" => "fas fa-laptop-code", "library" => "fa-solid"], "icon_color" => "#E05A47", "icon_size" => ["unit" => "px", "size" => 40], "align" => "left", "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "20", "left" => "0", "isLinked" => false]]),
            make_widget("heading", ["title" => "Web Development", "title_color" => "#020C1B", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 24], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "15", "left" => "0", "isLinked" => false]]),
            make_widget("text-editor", ["editor" => "<p style='color:#5B6B7C;line-height:1.6;'>Modern, responsive websites built with the latest technologies to ensure performance and scalability.</p>"])
        ], true),
        make_container(array_merge(["width" => "32%", "_css_classes" => "service-card"], $card_settings), [
            make_widget("icon", ["icon" => ["value" => "fas fa-mobile-alt", "library" => "fa-solid"], "icon_color" => "#E05A47", "icon_size" => ["unit" => "px", "size" => 40], "align" => "left", "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "20", "left" => "0", "isLinked" => false]]),
            make_widget("heading", ["title" => "App Design", "title_color" => "#020C1B", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 24], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "15", "left" => "0", "isLinked" => false]]),
            make_widget("text-editor", ["editor" => "<p style='color:#5B6B7C;line-height:1.6;'>Intuitive and engaging mobile applications designed to provide an excellent user experience on all devices.</p>"])
        ], true),
        make_container(array_merge(["width" => "32%", "_css_classes" => "service-card"], $card_settings), [
            make_widget("icon", ["icon" => ["value" => "fas fa-chart-pie", "library" => "fa-solid"], "icon_color" => "#E05A47", "icon_size" => ["unit" => "px", "size" => 40], "align" => "left", "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "20", "left" => "0", "isLinked" => false]]),
            make_widget("heading", ["title" => "Digital Marketing", "title_color" => "#020C1B", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 24], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "15", "left" => "0", "isLinked" => false]]),
            make_widget("text-editor", ["editor" => "<p style='color:#5B6B7C;line-height:1.6;'>Data-driven marketing strategies to increase your reach, drive traffic, and boost conversions effectively.</p>"])
        ], true)
    ], true)
]);

// 5. Why Choose Us
$feature_card = [
    "background_background" => "classic",
    "background_color" => "#FFFFFF",
    "padding" => ["unit" => "px", "top" => "30", "right" => "30", "bottom" => "30", "left" => "30", "isLinked" => false],
    "border_radius" => ["unit" => "px", "top" => "12", "right" => "12", "bottom" => "12", "left" => "12", "isLinked" => true],
    "border_border" => "solid",
    "border_width" => ["unit" => "px", "top" => "1", "right" => "1", "bottom" => "1", "left" => "1", "isLinked" => true],
    "border_color" => "#E5E9F2"
];

$sections[] = make_container([
    "padding" => ["unit" => "px", "top" => "120", "right" => "5%", "bottom" => "120", "left" => "5%", "isLinked" => false],
    "background_background" => "classic",
    "background_color" => "#FFFFFF"
], [
    make_widget("heading", ["title" => "WHY CHOOSE US", "title_color" => "#E05A47", "align" => "center", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 14], "typography_letter_spacing" => ["unit" => "px", "size" => 2]]),
    make_widget("heading", ["title" => "Core Advantages", "title_color" => "#020C1B", "align" => "center", "typography_typography" => "custom", "typography_font_weight" => "800", "typography_font_size" => ["unit" => "px", "size" => 42], "margin" => ["unit" => "px", "top" => "10", "right" => "0", "bottom" => "60", "left" => "0", "isLinked" => false]]),
    make_container(["direction" => "row", "gap" => ["unit" => "px", "size" => 30]], [
        make_container(array_merge(["width" => "25%"], $feature_card), [
            make_widget("icon", ["icon" => ["value" => "fas fa-users", "library" => "fa-solid"], "icon_color" => "#E05A47", "icon_size" => ["unit" => "px", "size" => 32], "align" => "left", "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "15", "left" => "0", "isLinked" => false]]),
            make_widget("heading", ["title" => "Expert Team", "title_color" => "#020C1B", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 20]])
        ], true),
        make_container(array_merge(["width" => "25%"], $feature_card), [
            make_widget("icon", ["icon" => ["value" => "fas fa-rocket", "library" => "fa-solid"], "icon_color" => "#E05A47", "icon_size" => ["unit" => "px", "size" => 32], "align" => "left", "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "15", "left" => "0", "isLinked" => false]]),
            make_widget("heading", ["title" => "Fast Delivery", "title_color" => "#020C1B", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 20]])
        ], true),
        make_container(array_merge(["width" => "25%"], $feature_card), [
            make_widget("icon", ["icon" => ["value" => "fas fa-headset", "library" => "fa-solid"], "icon_color" => "#E05A47", "icon_size" => ["unit" => "px", "size" => 32], "align" => "left", "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "15", "left" => "0", "isLinked" => false]]),
            make_widget("heading", ["title" => "24/7 Support", "title_color" => "#020C1B", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 20]])
        ], true),
        make_container(array_merge(["width" => "25%"], $feature_card), [
            make_widget("icon", ["icon" => ["value" => "fas fa-trophy", "library" => "fa-solid"], "icon_color" => "#E05A47", "icon_size" => ["unit" => "px", "size" => 32], "align" => "left", "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "15", "left" => "0", "isLinked" => false]]),
            make_widget("heading", ["title" => "Award Winning", "title_color" => "#020C1B", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 20]])
        ], true)
    ], true)
]);

// 6. Contact
$sections[] = make_container([
    "direction" => "row",
    "padding" => ["unit" => "px", "top" => "120", "right" => "5%", "bottom" => "120", "left" => "5%", "isLinked" => false],
    "background_background" => "classic",
    "background_color" => "#020C1B",
    "gap" => ["unit" => "px", "size" => 60],
    "align_items" => "center"
], [
    make_container(["width" => "50%"], [
        make_widget("heading", ["title" => "GET IN TOUCH", "title_color" => "#E05A47", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 14], "typography_letter_spacing" => ["unit" => "px", "size" => 2], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "10", "left" => "0", "isLinked" => false]]),
        make_widget("heading", ["title" => "Ready to Start Your Project?", "title_color" => "#FFFFFF", "typography_typography" => "custom", "typography_font_weight" => "800", "typography_font_size" => ["unit" => "px", "size" => 42], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "30", "left" => "0", "isLinked" => false]]),
        make_widget("text-editor", ["editor" => "<p style='color:#A6B4C4;font-size:18px;line-height:1.7;margin-bottom:40px;'>We're here to help and answer any question you might have. We look forward to hearing from you.</p>"]),
        make_widget("icon-box", ["title_text" => "Headquarters", "description_text" => "123 Business Ave, New York, NY 10001", "icon" => ["value" => "fas fa-map-marker-alt", "library" => "fa-solid"], "icon_color" => "#E05A47", "title_color" => "#FFFFFF", "description_color" => "#A6B4C4", "icon_position" => "left", "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "20", "left" => "0", "isLinked" => false]]),
        make_widget("icon-box", ["title_text" => "Call Us", "description_text" => "+1 (555) 123-4567", "icon" => ["value" => "fas fa-phone-alt", "library" => "fa-solid"], "icon_color" => "#E05A47", "title_color" => "#FFFFFF", "description_color" => "#A6B4C4", "icon_position" => "left", "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "20", "left" => "0", "isLinked" => false]]),
        make_widget("icon-box", ["title_text" => "Email Us", "description_text" => "hello@company.com", "icon" => ["value" => "fas fa-envelope", "library" => "fa-solid"], "icon_color" => "#E05A47", "title_color" => "#FFFFFF", "description_color" => "#A6B4C4", "icon_position" => "left"])
    ], true),
    make_container(["width" => "50%"], [
        make_widget("text-editor", ["editor" => "<div style='background:#FFFFFF;padding:50px;border-radius:16px;box-shadow:0 20px 40px rgba(0,0,0,0.2);'><h3 style='color:#020C1B;margin-top:0;margin-bottom:20px;font-size:24px;font-weight:700;'>Send us a Message</h3><form><input type='text' placeholder='Full Name' style='width:100%;padding:15px;margin-bottom:20px;border:1px solid #E5E9F2;border-radius:8px;font-family:inherit;font-size:16px;outline:none;'><input type='email' placeholder='Email Address' style='width:100%;padding:15px;margin-bottom:20px;border:1px solid #E5E9F2;border-radius:8px;font-family:inherit;font-size:16px;outline:none;'><textarea placeholder='Your Message' rows='4' style='width:100%;padding:15px;margin-bottom:20px;border:1px solid #E5E9F2;border-radius:8px;font-family:inherit;font-size:16px;outline:none;resize:none;'></textarea><button type='button' style='width:100%;background:#E05A47;color:#fff;border:none;padding:16px;border-radius:30px;font-weight:700;font-size:16px;cursor:pointer;'>Submit Now</button></form></div>"])
    ], true)
]);

// 7. Footer
$sections[] = make_container([
    "direction" => "row",
    "padding" => ["unit" => "px", "top" => "80", "right" => "5%", "bottom" => "40", "left" => "5%", "isLinked" => false],
    "background_background" => "classic",
    "background_color" => "#01060D",
    "gap" => ["unit" => "px", "size" => 40]
], [
    make_container(["width" => "30%"], [
        make_widget("heading", ["title" => "BrandLogo.", "title_color" => "#FFFFFF", "typography_typography" => "custom", "typography_font_weight" => "800", "typography_font_size" => ["unit" => "px", "size" => 28], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "20", "left" => "0", "isLinked" => false]]),
        make_widget("text-editor", ["editor" => "<p style='color:#A6B4C4;line-height:1.7;margin-bottom:20px;'>Innovating digital solutions for a connected world.</p>"]),
        make_widget("text-editor", ["editor" => "<div style='display:flex;gap:15px;'><a href='#' style='color:#A6B4C4;font-size:20px;'><i class='fab fa-twitter'></i></a><a href='#' style='color:#A6B4C4;font-size:20px;'><i class='fab fa-linkedin'></i></a><a href='#' style='color:#A6B4C4;font-size:20px;'><i class='fab fa-facebook'></i></a></div>"])
    ], true),
    make_container(["width" => "20%"], [
        make_widget("heading", ["title" => "Company", "title_color" => "#FFFFFF", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 20], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "20", "left" => "0", "isLinked" => false]]),
        make_widget("text-editor", ["editor" => "<ul style='list-style:none;padding:0;margin:0;line-height:2.2;color:#A6B4C4;'><li><a href='#' style='color:inherit;text-decoration:none;'>About Us</a></li><li><a href='#' style='color:inherit;text-decoration:none;'>Services</a></li><li><a href='#' style='color:inherit;text-decoration:none;'>Careers</a></li><li><a href='#' style='color:inherit;text-decoration:none;'>Contact</a></li></ul>"])
    ], true),
    make_container(["width" => "20%"], [
        make_widget("heading", ["title" => "Resources", "title_color" => "#FFFFFF", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 20], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "20", "left" => "0", "isLinked" => false]]),
        make_widget("text-editor", ["editor" => "<ul style='list-style:none;padding:0;margin:0;line-height:2.2;color:#A6B4C4;'><li><a href='#' style='color:inherit;text-decoration:none;'>Blog</a></li><li><a href='#' style='color:inherit;text-decoration:none;'>Case Studies</a></li><li><a href='#' style='color:inherit;text-decoration:none;'>Help Center</a></li><li><a href='#' style='color:inherit;text-decoration:none;'>Privacy Policy</a></li></ul>"])
    ], true),
    make_container(["width" => "30%"], [
        make_widget("heading", ["title" => "Newsletter", "title_color" => "#FFFFFF", "typography_typography" => "custom", "typography_font_weight" => "700", "typography_font_size" => ["unit" => "px", "size" => 20], "margin" => ["unit" => "px", "top" => "0", "right" => "0", "bottom" => "20", "left" => "0", "isLinked" => false]]),
        make_widget("text-editor", ["editor" => "<p style='color:#A6B4C4;line-height:1.7;margin-bottom:20px;'>Subscribe to our newsletter for the latest updates.</p><form style='display:flex;'><input type='email' placeholder='Email Address' style='flex:1;padding:12px 15px;border:none;border-radius:30px 0 0 30px;outline:none;'><button type='button' style='background:#E05A47;color:#fff;border:none;padding:12px 25px;border-radius:0 30px 30px 0;font-weight:600;'>Subscribe</button></form>"])
    ], true)
]);

// Copyright bar at the bottom of Footer
$sections[] = make_container([
    "padding" => ["unit" => "px", "top" => "20", "right" => "5%", "bottom" => "20", "left" => "5%", "isLinked" => false],
    "background_background" => "classic",
    "background_color" => "#01060D",
    "border_border" => "solid",
    "border_width" => ["unit" => "px", "top" => "1", "right" => "0", "bottom" => "0", "left" => "0", "isLinked" => true],
    "border_color" => "#1A2533"
], [
    make_widget("text-editor", ["editor" => "<p style='color:#A6B4C4;text-align:center;margin:0;'>&copy; 2026 BrandLogo. All rights reserved.</p>"])
]);


update_post_meta($page->ID, '_elementor_data', json_encode($sections));
update_post_meta($page->ID, '_elementor_edit_mode', 'builder');
update_post_meta($page->ID, '_elementor_template_type', 'wp-page');
// Hide the page title in Elementor page settings
update_post_meta($page->ID, '_elementor_page_settings', json_encode(["hide_title" => "yes"]));

echo "Successfully updated Elementor data with modern UI/UX for Home page!\n";
?>
