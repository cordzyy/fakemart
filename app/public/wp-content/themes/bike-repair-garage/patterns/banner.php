<?php
/**
 * Banner Section
 * 
 * slug: bike-repair-garage/banner
 * title: Banner
 * categories: bike-repair-garage
 */

return array(
    'title'      =>__( 'Banner', 'bike-repair-garage' ),
    'categories' => array( 'bike-repair-garage' ),
    'content'    => '<!-- wp:group {"className":"bike-banner-section","style":{"dimensions":{"minHeight":"600px"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"backgroundColor":"thirdaccent","layout":{"type":"constrained","contentSize":"80%"}} -->
<div id="banner-section" class="wp-block-group bike-banner-section has-thirdaccent-background-color has-background" style="min-height:600px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"verticalAlignment":"bottom","className":"banner-image-section"} -->
<div class="wp-block-column is-vertically-aligned-bottom banner-image-section"><!-- wp:image {"id":33,"sizeSlug":"full","linkDestination":"none","className":"banner-image-sec-img"} -->
<figure class="wp-block-image size-full banner-image-sec-img"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/banner-bike.png" alt="" class="wp-image-33"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"banner-image-sec-back","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group banner-image-sec-back" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:html -->
<svg xmlns="http://www.w3.org/2000/svg" width="510" height="530" viewBox="0 0 410 430" fill="none">
<g opacity="0.7">
<mask id="path-1-inside-1_586_10" fill="white">
<path d="M0 205C0 91.7816 91.7816 0 205 0V0C318.218 0 410 91.7816 410 205V430H0V205Z"/>
</mask>
<path d="M-40 205C-40 69.6902 69.6902 -40 205 -40C340.31 -40 450 69.6902 450 205H370C370 113.873 296.127 40 205 40C113.873 40 40 113.873 40 205H-40ZM410 430H0H410ZM-40 430V205C-40 69.6902 69.6902 -40 205 -40V40C113.873 40 40 113.873 40 205V430H-40ZM205 -40C340.31 -40 450 69.6902 450 205V430H370V205C370 113.873 296.127 40 205 40V-40Z" fill="url(#paint0_linear_586_10)" mask="url(#path-1-inside-1_586_10)"/>
</g>
<defs>
<linearGradient id="paint0_linear_586_10" x1="259.479" y1="-4.44279e-06" x2="30.625" y2="445.724" gradientUnits="userSpaceOnUse">
<stop stop-color="var(--wp--preset--color--accent)"/>
<stop offset="0.995954" stop-color="var(--wp--preset--color--secaccent)"/>
</linearGradient>
</defs>
</svg>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"level":1,"className":"banner-heading wow fadeInUp","style":{"elements":{"link":{"color":{"text":"var:preset|color|accent"}}},"typography":{"fontSize":"55px","fontStyle":"normal","fontWeight":"700","lineHeight":"1.2"}},"textColor":"accent"} -->
<h1 class="wp-block-heading banner-heading wow fadeInUp has-accent-color has-text-color has-link-color" style="font-size:55px;font-style:normal;font-weight:700;line-height:1.2">'. esc_html__('Best Bike Repair','bike-repair-garage').'<br>'. esc_html__('& Maintenance Services ','bike-repair-garage').'</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"banner-text wow fadeInDown","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontStyle":"normal","fontWeight":"500","lineHeight":1.6}},"textColor":"background","fontSize":"upper-heading"} -->
<p class="banner-text wow fadeInDown has-background-color has-text-color has-link-color has-upper-heading-font-size" style="font-style:normal;font-weight:500;line-height:1.6">'. esc_html__('Professional two-wheeler servicing, repairs, detailing performance upgrades. Trusted by riders for precision and care.','bike-repair-garage').'</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"textColor":"background","gradient":"primary-gradient","className":"banner-button01 wow fadeInRight","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"upper-heading"} -->
<div class="wp-block-button banner-button01 wow fadeInRight"><a class="wp-block-button__link has-background-color has-primary-gradient-gradient-background has-text-color has-background has-link-color has-upper-heading-font-size has-custom-font-size wp-element-button" style="font-style:normal;font-weight:600" rel="">'. esc_html__('Book Service','bike-repair-garage').'</a></div>
<!-- /wp:button -->

<!-- wp:button {"backgroundColor":"thirdaccent","textColor":"background","className":"banner-button02 is-style-fill wow fadeInLeft","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"upper-heading","borderColor":"background"} -->
<div class="wp-block-button banner-button02 is-style-fill wow fadeInLeft"><a class="wp-block-button__link has-background-color has-thirdaccent-background-color has-text-color has-background has-link-color has-border-color has-background-border-color has-upper-heading-font-size has-custom-font-size wp-element-button" style="font-style:normal;font-weight:600">'. esc_html__('View All Services','bike-repair-garage').'</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->',
);