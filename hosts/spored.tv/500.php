<?php
Ob_Clean ();
Header ( 'HTTP/1.1 503 Service Temporarily Unavailable' );
Header ( 'Status: 503 Service Temporarily Unavailable' );
Header ( 'Retry-After: 60' );
Include ( '500.html' );
?>