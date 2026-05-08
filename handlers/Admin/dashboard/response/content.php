<?php

/**
 * Renders the /admin landing dashboard.
 *
 * Builds a small summary (total users, total labels) plus the merged
 * roles metadata from Admin::rolesMetadata() so the dashboard can show
 * available role badges with their host-supplied titles/icons.
 */
function Admin_dashboard_response_content()
{
	$rolesMetadata = Admin::rolesMetadata();

	$communityId = Admin::communityId();

	$summary = array(
		'users' => Users_User::select('COUNT(1)')->execute()->fetchColumn(0),
		'labels' => Users_Label::select('COUNT(1)')->where(array(
			'userId' => $communityId
		))->execute()->fetchColumn(0)
	);

	return Q::view('Admin/content/dashboard.php', @compact(
		'rolesMetadata', 'summary', 'communityId'
	));
}
