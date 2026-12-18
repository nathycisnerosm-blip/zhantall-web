<?php
/**
 * Title: Zhantall · Qué trae tu caja
 * Slug: zhantall/caja
 * Categories: zhantall
 */
$img   = esc_url( get_theme_file_uri( 'assets/images/caja-navidad.webp' ) );
$ella  = esc_url( get_theme_file_uri( 'assets/images/caja-para-ella.webp' ) );
$el    = esc_url( get_theme_file_uri( 'assets/images/caja-para-el.webp' ) );
$specs = array(
	array( 'Joya', 'Laminada en oro' ),
	array( 'Osito', 'De peluche' ),
	array( 'Vela', 'Decorativa' ),
	array( 'Flores', 'Tejidas' ),
	array( 'Tarjeta', 'Para tu mensaje' ),
);
$versions = array(
	array( $ella, 'Para ella', 'Con ramito de flores tejidas', 'Caja de regalo con osito, tulipanes tejidos, collar de corazón, vela y tarjeta Te quiero' ),
	array( $el, 'Para él', 'Con encendedor en lugar de flores', 'Caja de regalo con osito, cadena dorada con cruz, encendedor, vela y tarjeta' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(72px, 9vw, 130px)","bottom":"clamp(72px, 9vw, 130px)","left":"var(--zh-gutter)","right":"var(--zh-gutter)"}}},"backgroundColor":"page-background","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-page-background-background-color has-background" style="padding-top:clamp(72px, 9vw, 130px);padding-right:var(--zh-gutter);padding-bottom:clamp(72px, 9vw, 130px);padding-left:var(--zh-gutter)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"clamp(32px, 6vw, 96px)","top":"40px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:cover {"url":"<?php echo $img; ?>","dimRatio":0,"minHeight":620,"contentPosition":"bottom left","className":"zh-feature","style":{"spacing":{"padding":{"top":"18px","bottom":"18px","left":"18px","right":"18px"}}}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left zh-feature" style="padding-top:18px;padding-right:18px;padding-bottom:18px;padding-left:18px;min-height:620px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="Caja de regalo Zhantall con pulsera laminada en oro, flores tejidas, osito, vela y tarjeta" src="<?php echo $img; ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"zh-glass","style":{"spacing":{"padding":{"top":"16px","bottom":"16px","left":"18px","right":"18px"},"blockGap":"8px"}},"layout":{"type":"constrained","contentSize":"240px","justifyContent":"left"}} -->
<div class="wp-block-group zh-glass" style="padding-top:16px;padding-right:18px;padding-bottom:16px;padding-left:18px">
<?php foreach ( $specs as $s ) : ?>
<!-- wp:group {"className":"zh-spec","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group zh-spec"><!-- wp:paragraph {"className":"zh-label","textColor":"ink-soft"} -->
<p class="zh-label has-ink-soft-color has-text-color"><?php echo esc_html( $s[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9375rem"}}} -->
<p style="font-size:0.9375rem"><?php echo esc_html( $s[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:paragraph {"className":"zh-label","textColor":"ink-soft"} -->
<p class="zh-label has-ink-soft-color has-text-color">Nuestras cajas</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"zh-display zh-reveal","style":{"spacing":{"margin":{"top":"18px"}}}} -->
<h2 class="wp-block-heading zh-display zh-reveal" style="margin-top:18px">Todo lo que trae tu caja</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-soft","style":{"typography":{"fontSize":"1.0625rem"},"spacing":{"margin":{"top":"20px"}}}} -->
<p class="has-ink-soft-color has-text-color" style="margin-top:20px;font-size:1.0625rem">Cada caja llega con una joya, un osito de peluche, una vela, un ramito de flores tejidas y una tarjeta para tu mensaje. ¿Es para él? Cambiamos las flores por un encendedor.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"28px"},"blockGap":"10px"}}} -->
<div class="wp-block-buttons" style="margin-top:28px"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/product-category/sets-de-regalo/">Ver cajas de regalo</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"zh-btn-ghost"} -->
<div class="wp-block-button zh-btn-ghost"><a class="wp-block-button__link wp-element-button" href="/contacto/">Escríbenos</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"margin":{"top":"clamp(40px, 5vw, 64px)"},"blockGap":{"left":"16px","top":"16px"}}}} -->
<div class="wp-block-columns" style="margin-top:clamp(40px, 5vw, 64px)">
<?php foreach ( $versions as $v ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"<?php echo $v[0]; ?>","dimRatio":0,"minHeight":420,"contentPosition":"bottom left","className":"zh-card zh-reveal","style":{"spacing":{"padding":{"top":"14px","bottom":"14px","left":"14px","right":"14px"}}}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left zh-card zh-reveal" style="padding-top:14px;padding-right:14px;padding-bottom:14px;padding-left:14px;min-height:420px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo esc_attr( $v[3] ); ?>" src="<?php echo $v[0]; ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"zh-glass","style":{"spacing":{"padding":{"top":"14px","bottom":"14px","left":"16px","right":"16px"},"blockGap":"2px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group zh-glass" style="padding-top:14px;padding-right:16px;padding-bottom:14px;padding-left:16px"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.375rem"}}} -->
<h3 class="wp-block-heading" style="font-size:1.375rem"><a href="/product-category/sets-de-regalo/"><?php echo esc_html( $v[1] ); ?> →</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zh-label","textColor":"ink-soft"} -->
<p class="zh-label has-ink-soft-color has-text-color"><?php echo esc_html( $v[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
