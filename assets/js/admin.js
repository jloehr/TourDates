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

		var forms = document.querySelectorAll( '.tourdates-delete-form' );
		forms.forEach( function ( form ) {
			form.addEventListener( 'submit', function ( event ) {
				if ( ! window.confirm( message ) ) {
					event.preventDefault();
				}
			} );
		} );
	} );
} )();
