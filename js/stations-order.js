$( document ).ready ( function () {
	$( '#SortableList' ).sortable ( {
			//axis: 'y',
			//placeholder: "sortable-placeholder",
			handle: ".icon-move"
	} );
	
	$("#SortableList .stationSelect").click(function(e) {
		$(".VisibleStationCheckBox",$(this).parent()).prop('checked',!($(".VisibleStationCheckBox",$(this).parent()).is(':checked')));
		return false;
	});

	$( '#SortableList' ).disableSelection ();

	$( '#btnStationsSaveOrder' ).click ( function () {
		var visibleStations = '';
		$( '.VisibleStationCheckBox' ).each ( function () {
			if ( this.checked === true ) {
				visibleStations += this.value + ',';
			}
		} );
		visibleStations = visibleStations.substr ( 0, visibleStations.length - 1 );

		if ( visibleStations === '' ) {
			return false;
		}

		try {
			_gaq.push ( [ '_trackPageview', '/sort/save' ] );
		} catch ( err ) {
		}

		// save order & visibility
		$( '#SetStationOrder' ).hide ();
		$( '#SetStationOrderContainer' ).css ( 'text-align', 'center' );
		$( '#StationOrderLoading' ).show ();

		fufi.post (
			'action/Menu/SaveStationsOrderList',
			{
				SortedStations: $( '#SortableList' ).sortable ( 'serialize' ),
				VisibleStations: visibleStations
			},
			function () {
				window.location.reload ( true );
			}
		);
	} );

	$( '#CancelSaveOrderLink' ).click ( function () {
		$( '#MenuContainer' ).show ();
		$( '#SetStationOrderLinksContainer' ).show ();
		$.unblockUI ();

		return false;
	} );

	$( '#ResetOrderLink' ).click ( function () {
		$( '#SetStationOrder' ).hide ();
		$( '#SetStationOrderContainer' ).css ( 'text-align', 'center' );
		$( '#StationOrderLoading' ).show ();

		try {
			_gaq.push ( [ '_trackPageview', '/sort/reset' ] );
		} catch ( err ){
		}

		fufi.post (
			'action/Menu/ResetStationsOrderList',
			null,
			function () {
				window.location.reload ( true );
			}
		);
	} );
} );