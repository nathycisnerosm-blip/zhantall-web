/* Zhantall: interacciones ligeras (sin dependencias). */
( function () {
	'use strict';

	// Selector de sets destacados: al pasar o tocar un nombre, cambia la imagen y la ficha.
	document.querySelectorAll( '.zh-spotlight' ).forEach( function ( root ) {
		var items = root.querySelectorAll( '.zh-spot-item' );
		var panels = root.querySelectorAll( '.zh-spot-panel' );
		function activate( i ) {
			items.forEach( function ( el, j ) { el.classList.toggle( 'is-active', i === j ); } );
			panels.forEach( function ( el, j ) { el.classList.toggle( 'is-active', i === j ); } );
		}
		items.forEach( function ( el, i ) {
			el.addEventListener( 'mouseenter', function () { activate( i ); } );
			el.addEventListener( 'focusin', function () { activate( i ); } );
		} );
		root.classList.add( 'is-ready' );
		activate( 0 );
	} );

	// Aparición suave al hacer scroll.
	var targets = document.querySelectorAll( '.zh-reveal' );
	if ( ! ( 'IntersectionObserver' in window ) || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		targets.forEach( function ( el ) { el.classList.add( 'is-visible' ); } );
		return;
	}
	document.documentElement.classList.add( 'zh-js' );
	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( e ) {
			if ( e.isIntersecting ) { e.target.classList.add( 'is-visible' ); io.unobserve( e.target ); }
		} );
	}, { rootMargin: '0px 0px -10% 0px' } );
	targets.forEach( function ( el ) { io.observe( el ); } );
} )();
