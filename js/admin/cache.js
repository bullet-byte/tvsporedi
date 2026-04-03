$( document ).ready ( function () {
	$( '.btnClearByTag' ).click ( function () {
		var $this = $( this );

		fufi.post (
			'action/admin_Cache/ClearByTag',
			{
				TagName: $this.attr ( 'rel' )
			},
			function () {
				alert ( 'cache under tag "' + $this.attr ( 'rel' ) + '" cleared' );
			}
		);
	} );

	$( '.btnClearByName' ).click ( function () {
		var $this = $( this );

		fufi.post (
			'action/admin_Cache/ClearByName',
			{
				Name: $this.attr ( 'rel' )
			},
			function () {
				alert ( 'cache under name "' + $this.attr ( 'rel' ) + '" cleared' );
			}
		);
	} );

	$( '#btnFlushAll' ).click ( function () {
		if ( confirm ( 'Are you absolutely, positively, sure you wan\'t to do that?' ) === true ) {
			if ( confirm ( 'Seriously?' ) === true ) {
				fufi.post (
					'action/admin_Cache/FlushAll',
					null,
					function () {
						alert ( 'ALL cache flushed' );
					}
				);
			}
		}
	} );
} );