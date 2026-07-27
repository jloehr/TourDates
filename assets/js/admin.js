/**
 * TourDates admin scripts.
 * Adds a confirmation prompt before deleting a gig.
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var message = ( window.tourDatesAdmin && window.tourDatesAdmin.confirmDelete )
			? window.tourDatesAdmin.confirmDelete
			: 'Delete this gig?';

		var links = document.querySelectorAll( '.tourdates-delete' );
		links.forEach( function ( link ) {
			link.addEventListener( 'click', function ( event ) {
				if ( ! window.confirm( message ) ) {
					event.preventDefault();
				}
			} );
		} );
	} );
} )();
