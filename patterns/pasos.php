<?php
/**
 * Title: Zhantall · Cómo funciona
 * Slug: zhantall/pasos
 * Categories: zhantall
 */
$steps = array(
	array( '01', 'Eliges', 'Selecciona tu caja o la joya que quieres regalar: aretes, collares, pulseras y más.' ),
	array( '02', 'Personalizas la tarjeta', 'Escribe tu mensaje y lo incluimos en la tarjeta de tu caja.' ),
	array( '03', 'Lo recibes en Charlotte', 'Preparamos tu pedido para entrega local en Charlotte, NC.' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(72px, 9vw, 130px)","bottom":"clamp(72px, 9vw, 130px)","left":"var(--zh-gutter)","right":"var(--zh-gutter)"}}},"backgroundColor":"color1","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-color-1-background-color has-background" style="padding-top:clamp(72px, 9vw, 130px);padding-right:var(--zh-gutter);padding-bottom:clamp(72px, 9vw, 130px);padding-left:var(--zh-gutter)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"clamp(32px, 6vw, 96px)","top":"40px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"className":"zh-label","textColor":"ink-soft"} -->
<p class="zh-label has-ink-soft-color has-text-color">Cómo funciona</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"zh-display zh-reveal","style":{"spacing":{"margin":{"top":"18px"}}}} -->
<h2 class="wp-block-heading zh-display zh-reveal" style="margin-top:18px">Regalar, en tres pasos</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%">
<?php foreach ( $steps as $s ) : ?>
<!-- wp:columns {"isStackedOnMobile":false,"className":"zh-step zh-reveal","style":{"spacing":{"blockGap":{"left":"20px"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile zh-step zh-reveal"><!-- wp:column {"width":"64px"} -->
<div class="wp-block-column" style="flex-basis:64px"><!-- wp:paragraph {"className":"zh-label","textColor":"primary"} -->
<p class="zh-label has-primary-color has-text-color"><?php echo esc_html( $s[0] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $s[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-soft","style":{"spacing":{"margin":{"top":"8px"}}}} -->
<p class="has-ink-soft-color has-text-color" style="margin-top:8px"><?php echo esc_html( $s[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<?php endforeach; ?>
</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
