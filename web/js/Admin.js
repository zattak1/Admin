/**
 * Admin plugin's front-end namespace.
 *
 * Minimal in MVP — establishes Q.Admin and reads the boolean
 * Q.Admin.isAdmin set server-side by the Q_responseExtras handler.
 *
 * Q.Tool.define stubs (Admin/dashboard, Admin/users) are intentionally
 * not registered here yet — keep the JS surface area tiny until a tool
 * actually needs client-side behavior.
 *
 * @module Admin
 * @class Admin
 */
"use strict";
(function (Q) {

var Admin = Q.Admin = Q.plugins.Admin = Q.Admin || Q.plugins.Admin || {};

// Server-supplied: true if the current user holds the configured admin
// or owner label at the configured community. Read once at startup; the
// session cache server-side means re-reading is cheap if needed.
Admin.isAdmin = !!Q.getObject('Q.Admin.isAdmin', Q.Response && Q.Response.scriptData ? Q.Response.scriptData() : null);

// TODO: Phase 2 — Q.Tool.define('Admin/dashboard', ...) and
// Q.Tool.define('Admin/users', ...) when interactive tools land.

})(Q);
