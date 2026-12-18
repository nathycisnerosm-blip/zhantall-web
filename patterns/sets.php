<?php
/**
 * Title: Zhantall · Sets destacados
 * Slug: zhantall/sets
 * Categories: zhantall
 */
$up   = content_url( 'uploads/2026/11/' );
$sets = array(
	array(
		'name'  => 'Set Osito Dulce',
		'url'   => '/product/set-osito-dulce/',
		'img'   => 'set-osito-dulce.webp',
		'alt'   => 'Set Osito Dulce: caja con ventana, osito de peluche, collar de corazón y tarjeta',
		'price' => '$34.99',
		'specs' => array( array( 'Joya', 'Collar con dije de corazón dorado' ), array( 'Incluye', 'Osito, caja con ventana y tarjeta' ) ),
	),
	array(
		'name'  => 'Set Osito Perla',
		'url'   => '/product/set-osito-perla/',
		'img'   => 'set-osito-perla.webp',
		'alt'   => 'Set Osito Perla: osito de peluche en caja con ventana, aretes de perla y tarjeta',
		'price' => '$34.99',
		'specs' => array( array( 'Joya', 'Aretes de perla' ), array( 'Incluye', 'Osito, caja con ventana y tarjeta personalizable' ) ),
	),
	array(
		'name'  => 'Set Osito Brillo',
		'url'   => '/product/set-osito-brillo/',
		'img'   => 'set-osito-brillo.webp',
		'alt'   => 'Set Osito Brillo: osito de peluche en caja con ventana con collar, aretes y pulsera',
		'price' => '$42.99',
		'specs' => array( array( 'Joya', 'Collar, aretes y pulsera a juego' ), array( 'Incluye', 'Osito, caja con ventana y tarjeta personalizable' ) ),
	),
);
?>
<!-- wp:group {"align":"full","className":"zh-dark zh-spotlight","style":{"spacing":{"padding":{"top":"clamp(72px, 9vw, 130px)","bottom":"clamp(72px, 9vw, 130px)","left":"var(--zh-gutter)","right":"var(--zh-gutter)"},"blockGap":"0"},"border":{"top":{"color":"rgba(255,255,255,0.10)","width":"1px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull zh-dark zh-spotlight" style="border-top-color:rgba(255,255,255,0.10);border-top-width:1px;padding-top:clamp(72px, 9vw, 130px);padding-right:var(--zh-gutter);padding-bottom:clamp(72px, 9vw, 130px);padding-left:var(--zh-gutter)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"clamp(32px, 6vw, 96px)","top":"40px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"44%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%"><!-- wp:paragraph {"className":"zh-label zh-muted-on-dark"} -->
<p class="zh-label zh-muted-on-dark">Sets destacados</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zh-spot-list","style":{"spacing":{"margin":{"top":"26px"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group zh-spot-list" style="margin-top:26px">
<?php foreach ( $sets as $s ) : ?>
<!-- wp:heading {"level":3,"className":"zh-spot-item","textColor":"light"} -->
<h3 class="wp-block-heading zh-spot-item has-light-color has-text-color"><a href="<?php echo esc_url( $s['url'] ); ?>"><?php echo esc_html( $s['name'] ); ?></a></h3>
<!-- /wp:heading -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zh-muted-on-dark","style":{"spacing":{"margin":{"top":"30px"}},"typography":{"fontSize":"0.9375rem"}}} -->
<p class="zh-muted-on-dark" style="margin-top:30px;font-size:0.9375rem">Cada set llega en caja con ventana, con osito de peluche y una tarjeta para tu mensaje.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"zh-btn-light","style":{"spacing":{"margin":{"top":"24px"}}}} -->
<div class="wp-block-buttons zh-btn-light" style="margin-top:24px"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/product-category/sets-de-regalo/">Ver todos los sets</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"56%","className":"zh-spot-stage"} -->
<div class="wp-block-column zh-spot-stage" style="flex-basis:56%">
<?php foreach ( $sets as $s ) : $img = esc_url( $up . $s['img'] ); ?>
<!-- wp:cover {"url":"<?php echo $img; ?>","dimRatio":0,"minHeight":560,"contentPosition":"bottom left","className":"zh-spot-panel","style":{"spacing":{"padding":{"top":"20px","bottom":"20px","left":"20px","right":"20px"}}}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left zh-spot-panel" style="padding-top:20px;padding-right:20px;padding-bottom:20px;padding-left:20px;min-height:560px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo esc_attr( $s['alt'] ); ?>" src="<?php echo $img; ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"zh-glass","style":{"spacing":{"padding":{"top":"18px","bottom":"18px","left":"20px","right":"20px"},"blockGap":"10px"},"dimensions":{"minHeight":""}},"layout":{"type":"constrained","contentSize":"300px","justifyContent":"left"}} -->
<div class="wp-block-group zh-glass" style="padding-top:18px;padding-right:20px;padding-bottom:18px;padding-left:20px">
<?php foreach ( $s['specs'] as $spec ) : ?>
<!-- wp:group {"className":"zh-spec","style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group zh-spec"><!-- wp:paragraph {"className":"zh-label","textColor":"ink-soft"} -->
<p class="zh-label has-ink-soft-color has-text-color"><?php echo esc_html( $spec[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9375rem","lineHeight":"1.35"}}} -->
<p style="font-size:0.9375rem;line-height:1.35"><?php echo esc_html( $spec[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>

<!-- wp:group {"className":"zh-spec","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group zh-spec"><!-- wp:paragraph {"className":"zh-price"} -->
<p class="zh-price"><?php echo esc_html( $s['price'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $s['url'] ); ?>">Ver set</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
<?php endforeach; ?>
</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
