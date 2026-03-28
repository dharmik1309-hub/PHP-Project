<?php
/**
 * Hospital-themed custom cursor for the whole doctor application.
 * Include once per page (footer or before </body> on login pages).
 */
if (defined('DOCMED_DOCTOR_CURSOR_INC')) {
	return;
}
define('DOCMED_DOCTOR_CURSOR_INC', true);
?>
<link rel="stylesheet" href="assets/css/doctor-cursor.css" />
<div id="docmed-cursor-ring" aria-hidden="true"></div>
<div id="docmed-cursor-dot" aria-hidden="true"></div>
<script src="assets/js/doctor-cursor.js"></script>
