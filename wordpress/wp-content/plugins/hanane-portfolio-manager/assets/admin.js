/* global jQuery, wp */
( function ( $ ) {
	'use strict';

	function picker( options, onSelect ) {
		var frame = wp.media( options );
		frame.on( 'select', function () {
			onSelect( frame.state().get( 'selection' ).toJSON() );
		} );
		frame.open();
	}

	function preview( item, wrap ) {
		var url = item.sizes && item.sizes.medium ? item.sizes.medium.url : item.url;
		wrap.html( '<img src="' + url + '" alt="" style="max-width:120px;height:auto;border-radius:8px">' );
	}

	$( function () {
		/* تصویر از کتابخانهٔ رسانه */
		$( document ).on( 'click', '.hpm-media-pick', function ( event ) {
			event.preventDefault();
			var button = $( this );
			var field = button.closest( '.hpm-media' ).find( 'input[type="hidden"]' );
			var box = button.closest( '.hpm-media' ).find( '.hpm-media-preview' );
			picker(
				{ title: 'انتخاب تصویر', library: { type: 'image' }, multiple: false, button: { text: 'استفاده از این تصویر' } },
				function ( selection ) {
					field.val( selection[ 0 ].id );
					preview( selection[ 0 ], box );
				}
			);
		} );

		$( document ).on( 'click', '.hpm-media-clear', function ( event ) {
			event.preventDefault();
			$( this ).closest( '.hpm-media' ).find( 'input[type="hidden"]' ).val( '' );
			$( this ).closest( '.hpm-media' ).find( '.hpm-media-preview' ).empty();
		} );

		/* گالری پروژه */
		$( '#hpm-gallery-add' ).on( 'click', function ( event ) {
			event.preventDefault();
			var input = $( '#hpm_gallery' );
			var box = $( '#hpm-gallery-preview' );
			picker(
				{ title: 'انتخاب تصاویر گالری', library: { type: 'image' }, multiple: 'add' },
				function ( selection ) {
					var ids = ( $( '#hpm_gallery' ).val() || '' ).split( ',' ).filter( Boolean );
					selection.forEach( function ( item ) {
						if ( ids.indexOf( String( item.id ) ) === -1 ) {
							ids.push( String( item.id ) );
							var url = item.sizes && item.sizes.thumbnail ? item.sizes.thumbnail.url : item.url;
							box.append( '<span class="hpm-gallery-item" data-id="' + item.id + '"><img src="' + url + '" alt=""><button type="button" class="hpm-gallery-remove" aria-label="حذف">&times;</button></span>' );
						}
					} );
					$( '#hpm_gallery' ).val( ids.join( ',' ) );
				}
			);
		} );

		$( '#hpm-gallery-preview' ).on( 'click', '.hpm-gallery-remove', function () {
			var item = $( this ).closest( '.hpm-gallery-item' );
			var id = String( item.data( 'id' ) );
			var ids = ( $( '#hpm_gallery' ).val() || '' ).split( ',' ).filter( function ( value ) {
				return value && value !== id;
			} );
			$( '#hpm_gallery' ).val( ids.join( ',' ) );
			item.remove();
		} );

		/* کاور ویدیو */
		$( '#hpm-poster-pick' ).on( 'click', function ( event ) {
			event.preventDefault();
			picker(
				{ title: 'انتخاب کاور ویدیو', library: { type: 'image' }, multiple: false },
				function ( selection ) {
					$( '#hpm_poster' ).val( selection[ 0 ].id );
					preview( selection[ 0 ], $( '#hpm-poster-preview' ) );
				}
			);
		} );

		$( '#hpm-poster-clear' ).on( 'click', function ( event ) {
			event.preventDefault();
			$( '#hpm_poster' ).val( '' );
			$( '#hpm-poster-preview' ).empty();
		} );

		/* فایل ویدیو */
		$( '#hpm-video-file-pick' ).on( 'click', function ( event ) {
			event.preventDefault();
			picker(
				{ title: 'انتخاب فایل ویدیو', library: { type: 'video' }, multiple: false },
				function ( selection ) {
					$( '#hpm_video_file' ).val( selection[ 0 ].id );
					$( '#hpm-video-file-label' ).text( selection[ 0 ].filename || selection[ 0 ].url );
				}
			);
		} );

		/* ردیف‌های تکرارشدنی */
		$( '[data-hpm-add]' ).on( 'click', function ( event ) {
			event.preventDefault();
			var group = $( this ).data( 'hpm-add' );
			var wrap = $( '[data-hpm-repeat="' + group + '"]' );
			var last = wrap.find( '.hpm-repeat-row' ).last();
			var copy = last.clone();
			copy.find( 'input' ).val( '' );
			copy.find( 'select' ).prop( 'selectedIndex', 0 );
			copy.find( '.hpm-media-preview' ).empty();
			wrap.append( copy );
		} );

		$( document ).on( 'click', '.hpm-repeat-remove', function ( event ) {
			event.preventDefault();
			var rows = $( this ).closest( '[data-hpm-repeat]' ).find( '.hpm-repeat-row' );
			if ( rows.length > 1 ) {
				$( this ).closest( '.hpm-repeat-row' ).remove();
			} else {
				$( this ).closest( '.hpm-repeat-row' ).find( 'input' ).val( '' );
				$( this ).closest( '.hpm-repeat-row' ).find( '.hpm-media-preview' ).empty();
			}
		} );

		$( document ).on( 'click', '.hpm-repeat-up', function ( event ) {
			event.preventDefault();
			var row = $( this ).closest( '.hpm-repeat-row' );
			row.prev( '.hpm-repeat-row' ).before( row );
		} );

		$( document ).on( 'click', '.hpm-repeat-down', function ( event ) {
			event.preventDefault();
			var row = $( this ).closest( '.hpm-repeat-row' );
			row.next( '.hpm-repeat-row' ).after( row );
		} );
	} );
} )( jQuery );
