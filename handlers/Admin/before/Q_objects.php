<?php

/**
 * Gate the entire /admin/* URL space behind Admin::requireAdmin().
 *
 * Fired before Q/objects, which is early enough to short-circuit the
 * dispatcher with a Users_Exception_NotAuthorized when the current user
 * does not hold the configured admin or owner label. The framework then
 * surfaces the standard not-authorized response (typically a redirect
 * to the login flow).
 *
 * Detection uses the dispatched URI's module rather than the raw request
 * URI so that any host-side rewrites or aliases pointing into Admin
 * are also gated.
 */
function Admin_before_Q_objects()
{
	$uri = Q_Dispatcher::uri();
	if (!$uri) {
		return;
	}
	$module = isset($uri->module) ? $uri->module : null;
	if ($module !== 'Admin') {
		return;
	}

	Admin::requireAdmin();
}
