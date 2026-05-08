<?php

/**
 * Page title for /admin landing.
 */
function Admin_dashboard_response_title()
{
	$text = Q_Text::get('Admin/content');
	return Q::ifset($text, 'Admin', 'Dashboard', 'Admin Dashboard');
}
