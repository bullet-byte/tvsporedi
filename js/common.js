(function ( $ ) {
	$.fn.prettyTextInput = function ( options ) {
		var defaultOptions = {
			defaultStateClass: null,
			defaultValue: null
		};
		var options = $.extend ( defaultOptions, options );

		return this.each ( function () {
			var thisEl = $( this );
			if ( thisEl.val () === '' ) {
				thisEl.val ( options.defaultValue );
			}

			var initialValue = thisEl.val ();

			thisEl.addClass ( options.defaultStateClass );

			thisEl.blur ( function () {
				if ( $.trim ( thisEl.val () ) === '' ) {
					thisEl.val ( initialValue );
					thisEl.addClass ( options.defaultStateClass );
				}
			} ).focus ( function () {
				if ( thisEl.val () === initialValue ) {
					thisEl.removeClass ( options.defaultStateClass );
					thisEl.val ( '' );
				}
			} );
		} );
	}
} ) ( jQuery );  

$( document ).ready ( function () {

	if ( $( '#initPrettySearch' ).val () === '1' ) {
		$( '#txtSearch' ).prettyTextInput ( { defaultStateClass: 'SearchDefaultState' } );
	}

	$( '.ProgramDescriptionLink, .Expand, .Collapse' ).click ( function () {
		var jThis = $( this );
		var programId = jThis.attr ( 'id' ).split ( '_' )[1];

		$( '#DivProgramDescription_' + programId ).toggle ();

		var expandCollapseImgEl = $( '#ProgramDescriptionImg_' + programId );
		if ( expandCollapseImgEl.hasClass ( 'Expand' ) === false ) {
			expandCollapseImgEl.removeClass ( 'Collapse' );
			expandCollapseImgEl.addClass ( 'Expand' );
		} else {
			expandCollapseImgEl.removeClass ( 'Expand' );
			expandCollapseImgEl.addClass ( 'Collapse' );
		}
		

		return false;
	} );

	$( '#SetStationOrderLinksContainer a' ).click ( function () {
		$( '#MenuContainer' ).hide();
		$( '#SetStationOrderLinksContainer' ).hide ();

		var topPosition = $( '#Main' ).css( 'margin-top' ).replace ( 'px', '' ) * 1;
		var divHeight = ( $( window ).height() - topPosition - 20 ) + 'px';
		var divWidth = '183px';
		var divLeft = $( '#Main' ).offset ().left + 'px';
		
		if ($(window).width() < 830) {
			topPosition = $("#HeaderContainer").outerHeight(true)+10;
			divHeight = ( $( window ).height() - topPosition - 20 ) + 'px';
			var divWidth = $('#Main').outerWidth()+"px";
		}

		$( '#SetStationOrderContainer' ).css ( 'height', divHeight ).css ( 'text-align', 'center' );
		$.blockUI ( {
			message: $( '#SetStationOrderContainer' ),
			centerY: 0,
			centerX: 0,
			css: {
				top: topPosition + 'px',
				left: divLeft,
				width: divWidth,
				height: divHeight,
				border: '1px solid #cccccc',
				cursor: '',
				textAlign: 'left'
			}
		} );

		fufi.get (
			'action/Menu/GetStationsOrderList',
			null,
			function ( response ) {
				$( '#StationOrderLoading' ).hide();
				$( '#SetStationOrderContainer' ).css ( 'text-align','left' );
				$( '#SetStationOrder' ).html ( response.getRawContent () );
				$.getScript ( 'https://' + window.location.hostname + '/js/sys/stations-order.js' );
			}
		); 

		return false;
	} ); 
	
	
	$("#mobile-menu").click(function() {
		if ($(this).hasClass("active")) {
			$(this).removeClass("active");
			$("#Menu").removeClass("active");
			$("body").css("overflow-y","auto");
		} else {
			$(this).addClass("active");
			$("#Menu").addClass("active");
			$("body").css("overflow-y","hidden");
		}
		if ($("#mobile-search").hasClass("active")) {
			$("#mobile-search, #Header form").removeClass("active");
		}
		return false;
	});
	$("#mobile-search").click(function() {
		if ($(this).hasClass("active")) {
			$(this).removeClass("active");
			$("#Header form").removeClass("active");
		} else {
			$(this).addClass("active");
			$("#Header form").addClass("active");
		}
		if ($("#mobile-menu").hasClass("active")) {
			$("#mobile-menu, #Menu").removeClass("active");
			$("body").css("overflow-y","auto");
		}
		return false;
	});
	
	// station days
	var mobilePicker = $('<form id="mobileStationPicker"><select></select></form>');
	$("#StationDays a").each(function() {
		var link = $(this).attr("href");
		var text = $.trim($(this).text()).split("\n").join(" - ").replace(/\s+/g," ");
		if ($(this).attr("id") == 'DaySelected') {
			$("select",mobilePicker).append('<option value="'+link+'" selected="selected">'+text+'</option>');
		} else {
			$("select",mobilePicker).append('<option value="'+link+'">'+text+'</option>');
		}
	});
	$("#StationDays").after(mobilePicker);
	$("select",mobilePicker).change(function() {
		window.top.location = $(this).val();
		return false;
	});
	
	// old ios fix
	if (/iP(hone|od|ad)/.test(navigator.platform)) {
		var v = (navigator.appVersion).match(/OS (\d+)_(\d+)_?(\d+)?/);
		var iosVer = parseInt(v[1], 10);
		if ((iosVer > 0) && (iosVer < 5)) {
			$("body").addClass("noMobileFixed");
		}
	}
	
	// old android fix
	if (/Android/.test(navigator.userAgent)) {
		var match = navigator.userAgent.match(/Android\s([0-9\.]*)/);
		if (match && match[1]) {
			var androidVer = parseFloat(match[1]);
			if ((androidVer > 0) && (androidVer < 2.2)) {
				$("body").addClass("noMobileFixed");
			}
		}
	}
	
	
	
} );

/*!
 * jQuery UI Touch Punch 0.2.3
 *
 * Copyright 2011–2014, Dave Furfero
 * Dual licensed under the MIT or GPL Version 2 licenses.
 *
 * Depends:
 *  jquery.ui.widget.js
 *  jquery.ui.mouse.js
 */
(function ($) {

  // Detect touch support
  $.support.touch = 'ontouchend' in document;

  // Ignore browsers without touch support
  if (!$.support.touch) {
    return;
  }

  var mouseProto = $.ui.mouse.prototype,
      _mouseInit = mouseProto._mouseInit,
      _mouseDestroy = mouseProto._mouseDestroy,
      touchHandled;

  /**
   * Simulate a mouse event based on a corresponding touch event
   * @param {Object} event A touch event
   * @param {String} simulatedType The corresponding mouse event
   */
  function simulateMouseEvent (event, simulatedType) {

    // Ignore multi-touch events
    if (event.originalEvent.touches.length > 1) {
      return;
    }

    event.preventDefault();

    var touch = event.originalEvent.changedTouches[0],
        simulatedEvent = document.createEvent('MouseEvents');
    
    // Initialize the simulated mouse event using the touch event's coordinates
    simulatedEvent.initMouseEvent(
      simulatedType,    // type
      true,             // bubbles                    
      true,             // cancelable                 
      window,           // view                       
      1,                // detail                     
      touch.screenX,    // screenX                    
      touch.screenY,    // screenY                    
      touch.clientX,    // clientX                    
      touch.clientY,    // clientY                    
      false,            // ctrlKey                    
      false,            // altKey                     
      false,            // shiftKey                   
      false,            // metaKey                    
      0,                // button                     
      null              // relatedTarget              
    );

    // Dispatch the simulated event to the target element
    event.target.dispatchEvent(simulatedEvent);
  }

  /**
   * Handle the jQuery UI widget's touchstart events
   * @param {Object} event The widget element's touchstart event
   */
  mouseProto._touchStart = function (event) {

    var self = this;

    // Ignore the event if another widget is already being handled
    if (touchHandled || !self._mouseCapture(event.originalEvent.changedTouches[0])) {
      return;
    }

    // Set the flag to prevent other widgets from inheriting the touch event
    touchHandled = true;

    // Track movement to determine if interaction was a click
    self._touchMoved = false;

    // Simulate the mouseover event
    simulateMouseEvent(event, 'mouseover');

    // Simulate the mousemove event
    simulateMouseEvent(event, 'mousemove');

    // Simulate the mousedown event
    simulateMouseEvent(event, 'mousedown');
  };

  /**
   * Handle the jQuery UI widget's touchmove events
   * @param {Object} event The document's touchmove event
   */
  mouseProto._touchMove = function (event) {

    // Ignore event if not handled
    if (!touchHandled) {
      return;
    }

    // Interaction was not a click
    this._touchMoved = true;

    // Simulate the mousemove event
    simulateMouseEvent(event, 'mousemove');
  };

  /**
   * Handle the jQuery UI widget's touchend events
   * @param {Object} event The document's touchend event
   */
  mouseProto._touchEnd = function (event) {

    // Ignore event if not handled
    if (!touchHandled) {
      return;
    }

    // Simulate the mouseup event
    simulateMouseEvent(event, 'mouseup');

    // Simulate the mouseout event
    simulateMouseEvent(event, 'mouseout');

    // If the touch interaction did not move, it should trigger a click
    if (!this._touchMoved) {

      // Simulate the click event
      simulateMouseEvent(event, 'click');
    }

    // Unset the flag to allow other widgets to inherit the touch event
    touchHandled = false;
  };

  /**
   * A duck punch of the $.ui.mouse _mouseInit method to support touch events.
   * This method extends the widget with bound touch event handlers that
   * translate touch events to mouse events and pass them to the widget's
   * original mouse event handling methods.
   */
  mouseProto._mouseInit = function () {
    
    var self = this;

    // Delegate the touch handlers to the widget's element
    self.element.bind({
      touchstart: $.proxy(self, '_touchStart'),
      touchmove: $.proxy(self, '_touchMove'),
      touchend: $.proxy(self, '_touchEnd')
    });

    // Call the original $.ui.mouse init method
    _mouseInit.call(self);
  };

  /**
   * Remove the touch event handlers
   */
  mouseProto._mouseDestroy = function () {
    
    var self = this;

    // Delegate the touch handlers to the widget's element
    self.element.unbind({
      touchstart: $.proxy(self, '_touchStart'),
      touchmove: $.proxy(self, '_touchMove'),
      touchend: $.proxy(self, '_touchEnd')
    });

    // Call the original $.ui.mouse destroy method
    _mouseDestroy.call(self);
  };

})(jQuery);

//expandable links in menu
$(".ExpandableLink").click(function () 
{
    $header = $(this);
    //getting the next element
    $content = $header.next();
    //open up the content needed - toggle the slide- if visible, slide up, if not slidedown.
    $content.slideToggle(200, function () {
        //execute this after slideToggle is done
        //change text of header based on visibility of content div
        $header.text(function () {
            //change text based on condition
            return $content.is(":visible") ? "zapri" : "Å¾e predvajano";
        });
    });
});

//expandable links in menu
$(".SomeTest").click(function () 
{
});