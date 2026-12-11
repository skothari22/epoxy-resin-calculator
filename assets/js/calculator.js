/**
 * Epoxy Resin Calculator by Srushti Resin Art
 * https://srushtiresinart.com/
 * License: GPL-2.0-or-later
 */
( function () {
	'use strict';

	var SQ_IN_TO_SQ_CM = 6.4516;

	/**
	 * Pure calculation, exported on window.SRERC for testing.
	 *
	 * @param {Object} input  { shape, diameter, length, width, major, minor, thickness (mm), ratio (2|3) }
	 * @param {Object} config { density (g/cm³), tiers: [{below, pct}] }
	 * @return {Object|null} grams { base, marginPct, total, resin, hardener } or null if invalid.
	 */
	function calculate( input, config ) {
		var areaSqIn;
		if ( input.shape === 'round' ) {
			var r = input.diameter / 2;
			areaSqIn = Math.PI * r * r;
		} else if ( input.shape === 'rectangle' ) {
			areaSqIn = input.length * input.width;
		} else if ( input.shape === 'oval' ) {
			areaSqIn = Math.PI * ( input.major / 2 ) * ( input.minor / 2 );
		} else {
			return null;
		}

		if ( ! ( areaSqIn > 0 ) || ! ( input.thickness > 0 ) ) {
			return null;
		}

		var volumeCm3 = areaSqIn * SQ_IN_TO_SQ_CM * ( input.thickness / 10 );
		var base = volumeCm3 * config.density;

		var marginPct = 0;
		for ( var i = 0; i < config.tiers.length; i++ ) {
			var t = config.tiers[ i ];
			if ( t.below === null || base < t.below ) {
				marginPct = t.pct;
				break;
			}
		}

		var mix = base * ( 1 + marginPct / 100 );
		var ratio = Number( input.ratio ) === 3 ? 3 : 2;

		// Round each part up to the next whole gram so you never come up short.
		var resin = Math.ceil( mix * ratio / ( ratio + 1 ) );
		var hardener = Math.ceil( mix / ( ratio + 1 ) );

		return {
			base: base,
			marginPct: marginPct,
			total: resin + hardener,
			resin: resin,
			hardener: hardener
		};
	}

	window.SRERC = { calculate: calculate };

	function num( form, name ) {
		// querySelector, not form.elements[name]: a field called "length" would clash with elements.length.
		var el = form.querySelector( 'input[name="' + name + '"]' );
		return el ? parseFloat( el.value ) : NaN;
	}

	function checked( form, name ) {
		var el = form.querySelector( 'input[name="' + name + '"]:checked' );
		return el ? el.value : '';
	}

	function init( root ) {
		var config;
		try {
			config = JSON.parse( root.getAttribute( 'data-config' ) );
		} catch ( e ) {
			return;
		}

		var form = root.querySelector( '.srerc__form' );
		var result = root.querySelector( '.srerc__result' );
		var error = root.querySelector( '.srerc__error' );
		var g = ' ' + ( config.i18n && config.i18n.g ? config.i18n.g : 'g' );

		function out( key, text ) {
			root.querySelector( '[data-out="' + key + '"]' ).textContent = text;
		}

		function syncShape() {
			var shape = checked( form, 'shape' );
			var rows = root.querySelectorAll( '[data-shape]' );
			for ( var i = 0; i < rows.length; i++ ) {
				rows[ i ].hidden = rows[ i ].getAttribute( 'data-shape' ) !== shape;
			}
			result.hidden = true;
			error.hidden = true;
		}

		form.addEventListener( 'change', function ( e ) {
			if ( e.target && e.target.name === 'shape' ) {
				syncShape();
			}
		} );

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var res = calculate(
				{
					shape: checked( form, 'shape' ),
					diameter: num( form, 'diameter' ),
					length: num( form, 'length' ),
					width: num( form, 'width' ),
					major: num( form, 'major' ),
					minor: num( form, 'minor' ),
					thickness: num( form, 'thickness' ),
					ratio: checked( form, 'ratio' )
				},
				config
			);

			if ( ! res ) {
				result.hidden = true;
				error.textContent = config.i18n.invalid;
				error.hidden = false;
				return;
			}

			error.hidden = true;
			out( 'total', res.total + g );
			out( 'resin', res.resin + g );
			out( 'hardener', res.hardener + g );
			out(
				'note',
				String( config.i18n.note || '' )
					.replace( '{pct}', res.marginPct )
					.replace( '{ratio}', checked( form, 'ratio' ) )
			);
			result.hidden = false;
		} );

		syncShape();
	}

	function boot() {
		var roots = document.querySelectorAll( '.srerc' );
		for ( var i = 0; i < roots.length; i++ ) {
			init( roots[ i ] );
		}
	}

	if ( typeof document !== 'undefined' ) {
		if ( document.readyState === 'loading' ) {
			document.addEventListener( 'DOMContentLoaded', boot );
		} else {
			boot();
		}
	}
} )();
