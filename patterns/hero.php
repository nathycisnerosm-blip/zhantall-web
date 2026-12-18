<?php
/**
 * Title: Zhantall · Portada
 * Slug: zhantall/hero
 * Categories: zhantall, banner
 */
$up    = content_url( 'uploads/2026/11/' );
$img   = esc_url( $up . 'element_0-1.webp' );
$thumb = esc_url( $up . 'set-osito-dulce-300x300.webp' );
?>
<!-- wp:cover {"url":"<?php echo $img; ?>","dimRatio":10,"overlayColor":"dark","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.55},"minHeight":100,"minHeightUnit":"vh","contentPosition":"bottom center","isDark":true,"align":"full","className":"zh-hero","style":{"spacing":{"padding":{"top":"120px","bottom":"84px","left":"var(--zh-gutter)","right":"var(--zh-gutter)"}}}} -->
<div class="wp-block-cover alignfull is-dark has-custom-content-position is-position-bottom-center zh-hero" style="padding-top:120px;padding-right:var(--zh-gutter);padding-bottom:84px;padding-left:var(--zh-gutter);min-height:100vh"><span aria-hidden="true" class="wp-block-cover__background has-dark-background-color has-background-dim-10 has-background-dim"></span><img class="wp-block-cover__image-background" alt="Caja de regalo con ventana, osito de peluche y tarjeta sobre una mesa con luz natural" src="<?php echo $img; ?>" style="object-position:50% 55%" data-object-fit="cover" data-object-position="50% 55%"/><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"constrained","contentSize":"980px"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":1,"textColor":"light"} -->
<h1 class="wp-block-heading has-text-align-center has-light-color has-text-color">El regalo perfecto, listo para entregar</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><a class="zh-chip" href="/product-category/sets-de-regalo/"><img src="<?php echo $thumb; ?>" alt="" width="30" height="30"/>Cajas con joya, osito, vela y flores</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
