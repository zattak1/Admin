<?php

/**
 * Inject the Admin plugin's CSS/JS only on Admin-module pages, and
 * expose Q.Admin.isAdmin to the client so chrome can render without a
 * round-trip.
 *
 * Scoped to the Admin module so that host apps that include this plugin
 * don't pay the asset cost on every page — the admin UI is opt-in by
 * URL.
 */
function Admin_before_Q_responseExtras()
{
	$uri = Q_Dispatcher::uri();
	$module = ($uri and isset($uri->module)) ? $uri->module : null;

	// always expose the boolean — chrome on a host page may want to
	// show an "Admin" entry point without loading full Admin assets
	Q_Response::setScriptData('Q.Admin.isAdmin', Admin::isAdmin());

	if ($module !== 'Admin') {
		return;
	}

	Q_Response::addStylesheet('{{Admin}}/css/Admin.css', 'Admin');
	Q_Response::addScript('{{Admin}}/js/Admin.js', 'Admin');
}
