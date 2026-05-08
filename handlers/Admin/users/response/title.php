<?php

/**
 * Page title for /admin/users.
 */
function Admin_users_response_title()
{
	$text = Q_Text::get('Admin/content');
	$prefix = Q::ifset($text, 'Admin', 'Title', 'Admin');
	$tab = Q::ifset($text, 'Admin', 'Users', 'Users');
	return $prefix . ': ' . $tab;
}
