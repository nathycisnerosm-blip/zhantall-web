<?php
/**
 * Title: Zhantall · Manifiesto y cifras
 * Slug: zhantall/manifiesto
 * Categories: zhantall
 */
$stats = array(
	array( 'Desde $12.99', 'Aretes, collares y pulseras con acabado dorado o plateado.' ),
	array( '3 pasos', 'Eliges, personalizas la tarjeta y lo recibes listo para regalar.' ),
	array( 'Charlotte, NC', 'Preparamos cada pedido para entrega local.' ),
);
?>
<!-- wp:group {"align":"full","className":"zh-dark","style":{"spacing":{"padding":{"top":"clamp(96px, 14vw, 180px)","bottom":"clamp(72px, 10vw, 140px)","left":"var(--zh-gutter)","right":"var(--zh-gutter)"},"blockGap":"0"}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull zh-dark" style="padding-top:clamp(96px, 14vw, 180px);padding-right:var(--zh-gutter);padding-bottom:clamp(72px, 10vw, 140px);padding-left:var(--zh-gutter)"><!-- wp:paragraph {"align":"center","className":"zh-label zh-muted-on-dark zh-reveal"} -->
<p class="has-text-align-center zh-label zh-muted-on-dark zh-reveal">Zhantall · Joyería para regalar</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","className":"zh-display zh-reveal","style":{"spacing":{"margin":{"top":"22px"}}},"textColor":"light"} -->
<h2 class="wp-block-heading has-text-align-center zh-display zh-reveal has-light-color has-text-color" style="margin-top:22px">Joya, osito, vela, flores y tarjeta.<br><span style="color:rgba(255,255,255,0.45)">Todo listo para regalar.</span></h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"margin":{"top":"clamp(64px, 9vw, 120px)"},"blockGap":{"left":"32px","top":"36px"}}}} -->
<div class="wp-block-columns" style="margin-top:clamp(64px, 9vw, 120px)">
<?php foreach ( $stats as $s ) : ?>
<!-- wp:column {"className":"zh-stat zh-reveal"} -->
<div class="wp-block-column zh-stat zh-reveal"><!-- wp:paragraph {"className":"zh-stat-value"} -->
<p class="zh-stat-value"><?php echo esc_html( $s[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zh-muted-on-dark","style":{"typography":{"fontSize":"0.9375rem"},"spacing":{"margin":{"top":"14px"}}}} -->
<p class="zh-muted-on-dark" style="margin-top:14px;font-size:0.9375rem"><?php echo esc_html( $s[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
