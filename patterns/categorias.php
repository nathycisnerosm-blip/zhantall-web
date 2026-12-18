<?php
/**
 * Title: Zhantall · Para cada ocasión
 * Slug: zhantall/categorias
 * Categories: zhantall
 */
$up    = content_url( 'uploads/2026/11/' );
$cards = array(
	array( 'set-brilla-ella.webp', 'Para ella', 'Collares, aretes y brillos', '/product-category/regalos/', 'Estuche con collar de cristal y aretes a juego' ),
	array( 'set-estilo-el.webp', 'Para él', 'Acero con diseño sobrio', '/product/set-estilo-el/', 'Caja con pulsera y cadena de acero inoxidable' ),
	array( 'duo-pulseras-pareja.webp', 'Para compartir', 'Pulseras a juego', '/product/duo-pulseras-pareja/', 'Dos pulseras a juego, dorada y plateada, junto a su cajita' ),
	array( 'set-osito-brillo.webp', 'Sets con osito', 'Listos para entregar', '/product-category/sets-de-regalo/', 'Osito de peluche en caja con ventana con joyas a juego' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(72px, 9vw, 130px)","bottom":"clamp(56px, 7vw, 100px)","left":"var(--zh-gutter)","right":"var(--zh-gutter)"},"blockGap":"0"}},"backgroundColor":"page-background","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-page-background-background-color has-background" style="padding-top:clamp(72px, 9vw, 130px);padding-right:var(--zh-gutter);padding-bottom:clamp(56px, 7vw, 100px);padding-left:var(--zh-gutter)"><!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","className":"zh-label","textColor":"ink-soft"} -->
<p class="has-text-align-center zh-label has-ink-soft-color has-text-color">Para cada ocasión</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","className":"zh-display zh-reveal"} -->
<h2 class="wp-block-heading has-text-align-center zh-display zh-reveal">Un detalle para cada persona</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zh-cards","style":{"spacing":{"margin":{"top":"clamp(40px, 5vw, 64px)"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group zh-cards" style="margin-top:clamp(40px, 5vw, 64px)">
<?php foreach ( $cards as $c ) : $img = esc_url( $up . $c[0] ); ?>
<!-- wp:cover {"url":"<?php echo $img; ?>","dimRatio":0,"minHeight":440,"contentPosition":"bottom left","className":"zh-card","style":{"spacing":{"padding":{"top":"14px","bottom":"14px","left":"14px","right":"14px"}}}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left zh-card" style="padding-top:14px;padding-right:14px;padding-bottom:14px;padding-left:14px;min-height:440px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo esc_attr( $c[4] ); ?>" src="<?php echo $img; ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"zh-glass","style":{"spacing":{"padding":{"top":"14px","bottom":"14px","left":"16px","right":"16px"},"blockGap":"2px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group zh-glass" style="padding-top:14px;padding-right:16px;padding-bottom:14px;padding-left:16px"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.375rem"}}} -->
<h3 class="wp-block-heading" style="font-size:1.375rem"><a href="<?php echo esc_url( $c[3] ); ?>"><?php echo esc_html( $c[1] ); ?> →</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zh-label","textColor":"ink-soft"} -->
<p class="zh-label has-ink-soft-color has-text-color"><?php echo esc_html( $c[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
