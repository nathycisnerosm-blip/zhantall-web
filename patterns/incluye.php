<?php
/**
 * Title: Zhantall · El momento de abrirla
 * Slug: zhantall/incluye
 * Categories: zhantall
 */
$img   = esc_url( get_theme_file_uri( 'assets/images/abriendo-caja.webp' ) );
$items = array(
	array( '01', 'Joya laminada en oro' ),
	array( '02', 'Osito de peluche' ),
	array( '03', 'Vela decorativa' ),
	array( '04', 'Flores tejidas' ),
	array( '05', 'Tarjeta para tu mensaje' ),
);
?>
<!-- wp:group {"align":"full","className":"zh-dark","style":{"spacing":{"padding":{"top":"clamp(72px, 9vw, 130px)","bottom":"clamp(72px, 9vw, 130px)","left":"var(--zh-gutter)","right":"var(--zh-gutter)"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull zh-dark" style="padding-top:clamp(72px, 9vw, 130px);padding-right:var(--zh-gutter);padding-bottom:clamp(72px, 9vw, 130px);padding-left:var(--zh-gutter)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"clamp(32px, 6vw, 96px)","top":"48px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:paragraph {"className":"zh-label zh-muted-on-dark"} -->
<p class="zh-label zh-muted-on-dark">Cada caja incluye</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"zh-display zh-reveal","style":{"spacing":{"margin":{"top":"18px"}}},"textColor":"light"} -->
<h2 class="wp-block-heading zh-display zh-reveal has-light-color has-text-color" style="margin-top:18px">El momento de abrirla<br><span style="color:rgba(255,255,255,0.45)">también es parte del regalo.</span></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"zh-list","style":{"spacing":{"margin":{"top":"clamp(32px, 4vw, 52px)"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group zh-list" style="margin-top:clamp(32px, 4vw, 52px)">
<?php foreach ( $items as $it ) : ?>
<!-- wp:group {"className":"zh-list-row zh-reveal","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group zh-list-row zh-reveal"><!-- wp:paragraph {"className":"zh-label zh-muted-on-dark"} -->
<p class="zh-label zh-muted-on-dark"><?php echo esc_html( $it[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(1.25rem, 2vw, 1.6rem)","letterSpacing":"-0.02em"}}} -->
<p style="font-size:clamp(1.25rem, 2vw, 1.6rem);letter-spacing:-0.02em"><?php echo esc_html( $it[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zh-muted-on-dark","style":{"spacing":{"margin":{"top":"22px"}},"typography":{"fontSize":"0.9375rem"}}} -->
<p class="zh-muted-on-dark" style="margin-top:22px;font-size:0.9375rem">¿Es para él? Cambiamos las flores por un encendedor.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:cover {"url":"<?php echo $img; ?>","dimRatio":0,"focalPoint":{"x":0.5,"y":0.45},"minHeight":720,"contentPosition":"bottom left","className":"zh-feature zh-tall","style":{"spacing":{"padding":{"top":"18px","bottom":"18px","left":"18px","right":"18px"}}}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left zh-feature zh-tall" style="padding-top:18px;padding-right:18px;padding-bottom:18px;padding-left:18px;min-height:720px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="Mujer sonriendo mientras saca un osito navideño de su caja Zhantall, con una pulsera dorada de trébol en la muñeca" src="<?php echo $img; ?>" style="object-position:50% 45%" data-object-fit="cover" data-object-position="50% 45%"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"zh-glass-dark","style":{"spacing":{"padding":{"top":"12px","bottom":"12px","left":"16px","right":"16px"},"blockGap":"2px"}},"layout":{"type":"constrained","contentSize":"260px","justifyContent":"left"}} -->
<div class="wp-block-group zh-glass-dark" style="padding-top:12px;padding-right:16px;padding-bottom:12px;padding-left:16px"><!-- wp:paragraph {"className":"zh-label"} -->
<p class="zh-label">Edición navideña</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9375rem"}}} -->
<p style="font-size:0.9375rem">Pulsera de trébol, osito con gorro y flores tejidas</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
