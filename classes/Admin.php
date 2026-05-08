<?php
/**
 * Admin plugin static facade.
 *
 * Provides the coarse, label-based admin gate for any Qbix-based app.
 * The plugin is intentionally app-agnostic: the admin label, owner label,
 * and community id are all read from config and never hardcoded against
 * any particular host.
 *
 * @module Admin
 */
/**
 * Static methods for admin auth checks and label/role discovery.
 *
 * @class Admin
 */
abstract class Admin
{
	/**
	 * Returns true if the given user holds the configured admin or owner
	 * label at the configured community. Result is cached per-request on
	 * Q::$state so repeated checks within a single request are cheap.
	 *
	 * The optional $permission argument is reserved for the Phase-2
	 * fine-grained permission map (e.g. "streams.delete"). In MVP it is
	 * accepted for forward compatibility but otherwise ignored.
	 *
	 * @method isAdmin
	 * @static
	 * @param {Users_User|string|null} [$user=null] User row, user id, or null
	 *   to use the logged-in user.
	 * @param {string|null} [$permission=null] Reserved for Phase-2 fine-grained
	 *   permission key. Ignored in MVP.
	 * @return {boolean}
	 */
	static function isAdmin($user = null, $permission = null)
	{
		// Phase 2: layered permission check using $permission against
		// Admin/auth/permissions/* — for MVP we only do the coarse label gate.

		$userId = self::_resolveUserId($user);
		if (empty($userId)) {
			return false;
		}

		if (isset(Q::$state['Admin']['isAdmin'][$userId])) {
			return Q::$state['Admin']['isAdmin'][$userId];
		}

		$communityId = self::communityId();
		$labels = array(self::adminLabel(), self::ownerLabel());
		$roles = Users::roles($communityId, $labels, array(), $userId);
		$result = !empty($roles);

		if (!isset(Q::$state['Admin'])) {
			Q::$state['Admin'] = array();
		}
		if (!isset(Q::$state['Admin']['isAdmin'])) {
			Q::$state['Admin']['isAdmin'] = array();
		}
		Q::$state['Admin']['isAdmin'][$userId] = $result;

		return $result;
	}

	/**
	 * Throws Users_Exception_NotAuthorized unless the current user
	 * (or supplied user) passes Admin::isAdmin. Use at the top of
	 * any admin-only handler.
	 *
	 * @method requireAdmin
	 * @static
	 * @param {string|null} [$permission=null] Reserved for Phase-2
	 *   fine-grained permission map. Forwarded to isAdmin().
	 * @throws {Users_Exception_NotAuthorized}
	 * @return {void}
	 */
	static function requireAdmin($permission = null)
	{
		if (!self::isAdmin(null, $permission)) {
			throw new Users_Exception_NotAuthorized();
		}
	}

	/**
	 * Returns the community id used for admin auth checks.
	 * Falls back to Users::communityId() when not explicitly configured.
	 *
	 * @method communityId
	 * @static
	 * @return {string}
	 */
	static function communityId()
	{
		$configured = Q_Config::get('Admin', 'auth', 'communityId', null);
		return $configured ? $configured : Users::communityId();
	}

	/**
	 * Returns the configured admin label (defaults to "Users/admins").
	 *
	 * @method adminLabel
	 * @static
	 * @return {string}
	 */
	static function adminLabel()
	{
		return Q_Config::get('Admin', 'auth', 'adminLabel', 'Users/admins');
	}

	/**
	 * Returns the configured owner label (defaults to "Users/owners").
	 *
	 * @method ownerLabel
	 * @static
	 * @return {string}
	 */
	static function ownerLabel()
	{
		return Q_Config::get('Admin', 'auth', 'ownerLabel', 'Users/owners');
	}

	/**
	 * Returns merged metadata describing the host's labels / roles.
	 *
	 * Sources are walked in order and merged (later sources only fill in
	 * missing keys):
	 *   1. Users/communities/roles  — Yoga-style declaration
	 *   2. Users/onInsert/roles     — Loopedin-style declaration
	 *   3. built-in fallback covering the canonical Qbix labels.
	 *
	 * Each entry is keyed by label and contains at minimum a "title".
	 * Hosts are free to add icon, canAdd, canRemove, canSee fields.
	 *
	 * @method rolesMetadata
	 * @static
	 * @return {array} label => array of metadata
	 */
	static function rolesMetadata()
	{
		$communities = Q_Config::get('Users', 'communities', 'roles', array());
		if (!is_array($communities)) {
			$communities = array();
		}
		$onInsert = Q_Config::get('Users', 'onInsert', 'roles', array());
		if (!is_array($onInsert)) {
			$onInsert = array();
		}

		$fallback = array(
			'Users/owners' => array(
				'title' => 'Owner',
				'icon' => 'labels/Users/owners'
			),
			'Users/admins' => array(
				'title' => 'Admin',
				'icon' => 'labels/Users/admins'
			),
			'Users/members' => array(
				'title' => 'Member',
				'icon' => 'labels/Users/members'
			),
			'Users/guests' => array(
				'title' => 'Guest',
				'icon' => 'labels/Users/guests'
			)
		);

		$merged = array();
		foreach (array($communities, $onInsert, $fallback) as $source) {
			foreach ($source as $label => $info) {
				if (!isset($merged[$label])) {
					$merged[$label] = is_array($info) ? $info : array('title' => $info);
				} else if (is_array($info)) {
					// fill in missing keys without overwriting earlier sources
					foreach ($info as $k => $v) {
						if (!array_key_exists($k, $merged[$label])) {
							$merged[$label][$k] = $v;
						}
					}
				}
			}
		}

		return $merged;
	}

	/**
	 * Internal helper: turn a Users_User|string|null into a user id string,
	 * or null if no user is available.
	 *
	 * @method _resolveUserId
	 * @static
	 * @protected
	 * @param {Users_User|string|null} $user
	 * @return {string|null}
	 */
	protected static function _resolveUserId($user)
	{
		if ($user instanceof Users_User) {
			return $user->id;
		}
		if (is_string($user) and $user !== '') {
			return $user;
		}
		$loggedIn = Users::loggedInUser(false, false);
		return $loggedIn ? $loggedIn->id : null;
	}
}
