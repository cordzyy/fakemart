<?php
/**
 * Team Section
 * 
 * slug: bike-repair-garage/team-section
 * title: Team Section
 * categories: bike-repair-garage
 */

    return array(
        'title'      =>__( 'Team Section', 'bike-repair-garage' ),
        'categories' => array( 'bike-repair-garage' ),
        'content'    => '<!-- wp:spacer {"height":"30px"} -->
<div style="height:30px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0","padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"66.66%","className":"service-sec-content","style":{"spacing":{"blockGap":"0"}}} -->
<div class="wp-block-column service-sec-content" style="flex-basis:66.66%"><!-- wp:group {"className":"service-section-main-icon","style":{"dimensions":{"minHeight":""},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"textColor":"accent","layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group service-section-main-icon has-accent-color has-text-color has-link-color"><!-- wp:html -->
<i class="fa-solid fa-motorcycle"></i>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:heading {"className":"wow fadeInUp","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontSize":"27px"}},"textColor":"background"} -->
<h2 class="wp-block-heading wow fadeInUp has-background-color has-text-color has-link-color" style="font-size:27px">'. esc_html__('Our Services','bike-repair-garage').'</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wow fadeInDown","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontSize":"upper-heading"} -->
<p class="wow fadeInDown has-background-color has-text-color has-link-color has-upper-heading-font-size">'. esc_html__('Best Bike Repair & Maintenance Services','bike-repair-garage').'</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"className":"custom-service-arrow","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group custom-service-arrow"><!-- wp:html -->
<i class="fa-solid fa-arrow-left service-prev wow fadeInRight"></i>
<!-- /wp:html -->

<!-- wp:html -->
<i class="fa-solid fa-arrow-right service-next wow fadeInLeft"></i>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-section-group","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group service-section-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"0","left":"0"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"10%"} -->
<div class="wp-block-column" style="flex-basis:10%"></div>
<!-- /wp:column -->

<!-- wp:column {"width":"90%"} -->
<div class="wp-block-column" style="flex-basis:90%"><!-- wp:query {"queryId":16,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true,"taxQuery":null,"parents":[],"format":[]},"className":"service-post-query wow zoomIn"} -->
<div class="wp-block-query service-post-query wow zoomIn"><!-- wp:post-template {"className":"service-section-grid owl-carousel","style":{"spacing":{"blockGap":"0"},"border":{"width":"0px","style":"none"}}} -->
<!-- wp:group {"className":"service-section-group01","style":{"dimensions":{"minHeight":"400px"},"color":{"background":"#cbcbcb"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}},"border":{"radius":{"topLeft":"10px","topRight":"10px","bottomLeft":"10px","bottomRight":"10px"}}},"layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group service-section-group01 has-background" style="border-top-left-radius:10px;border-top-right-radius:10px;border-bottom-left-radius:10px;border-bottom-right-radius:10px;background-color:#cbcbcb;min-height:400px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:post-featured-image {"height":"400px","style":{"border":{"radius":{"topLeft":"10px","topRight":"10px","bottomLeft":"10px","bottomRight":"10px"},"width":"0px","style":"none"}}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"service-section-group02","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group service-section-group02"><!-- wp:post-title {"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontStyle":"normal","fontWeight":"700"}},"textColor":"background","fontSize":"normal"} /-->

<!-- wp:post-excerpt {"excerptLength":15,"style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontStyle":"normal","fontWeight":"500","lineHeight":"1.4"}},"textColor":"background","fontSize":"small"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"30px"} -->
<div style="height:30px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->',
    );