<?php

/**
 * Renders the /admin/users read-only listing.
 *
 * Uses Users_Contact rows where userId = community to enumerate everyone
 * who has at least one role at the configured community. Optionally
 * filters by ?label=Users/admins (or any other label).
 *
 * MVP: read-only. Label add/remove mutations are deferred to a follow-up
 * (see plan §3.1 and POST handler stub in build order).
 */
function Admin_users_response_content()
{
	$communityId = Admin::communityId();

	$selectedLabel = Q::ifset($_REQUEST, 'label', null);
	if ($selectedLabel !== null and !is_string($selectedLabel)) {
		$selectedLabel = null;
	}

	$criteria = array('userId' => $communityId);
	if (!empty($selectedLabel)) {
		$criteria['label'] = $selectedLabel;
	}

	$contacts = Users_Contact::select()
		->where($criteria)
		->limit(100)
		->fetchDbRows();

	// Group contacts by contactUserId so we can collect every label per user
	$rolesByUser = array();
	$userIds = array();
	foreach ($contacts as $c) {
		$uid = $c->contactUserId;
		if (!isset($rolesByUser[$uid])) {
			$rolesByUser[$uid] = array();
			$userIds[] = $uid;
		}
		$rolesByUser[$uid][] = $c->label;
	}

	$users = array();
	if (!empty($userIds)) {
		$rows = Users_User::select()
			->where(array('id' => $userIds))
			->fetchDbRows(null, '', 'id');
		foreach ($userIds as $uid) {
			if (isset($rows[$uid])) {
				$users[$uid] = $rows[$uid];
			}
		}
	}

	$labels = Admin::rolesMetadata();

	// TODO: Phase 2 — pagination, sort options, last-seen column, identifier
	// verification badge, bulk-action affordance.

	return Q::view('Admin/content/users.php', @compact(
		'users', 'rolesByUser', 'labels', 'selectedLabel', 'communityId'
	));
}
