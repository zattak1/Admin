<?php
/**
 * Bootstrap CLI: grant the configured admin label to a user.
 *
 * Usage:
 *   php scripts/Q/run.php Admin/promoteUser <userId>
 *
 * Idempotent: if the label is already assigned, this script reports
 * the existing assignment and exits 0. The host's first admin is
 * usually promoted by the community owner immediately after install.
 */

$FROM_APP = defined('RUNNING_FROM_APP');

$argv = $_SERVER['argv'];
$usage = "Usage: php {$argv[0]} " . ($FROM_APP ? '' : '<app_root> ') . '<userId>';

$help = <<<EOT
Grant the configured admin label (Admin/auth/adminLabel, default
"Users/admins") to a user. Pass the userId as the only argument. Re-running
on an already-promoted user is a no-op.

$usage

EOT;

if (isset($argv[1]) and in_array($argv[1], array('--help', '-h', '-?', '/h', '/?'))) {
	die($help);
}

// Grab the trailing positional arg whether or not we ran from app
$userId = $FROM_APP ? Q::ifset($argv, 1, null) : Q::ifset($argv, 2, null);
if (empty($userId)) {
	die($help . PHP_EOL . "Missing userId." . PHP_EOL);
}

$label = Admin::adminLabel();

$user = Users_User::fetch($userId, false);
if (!$user) {
	die("No such user: $userId" . PHP_EOL);
}

// $updateIfExists = false makes this idempotent: existing assignment
// is left intact. $skipAccess = true so the bootstrap doesn't require
// a logged-in actor with permission already.
Users_Label::addLabel(
	$label,
	$userId,
	null,    // title — pulled from config / text
	null,    // icon — pulled from config / convention
	false,   // asUserId = false → run as Q::app()
	false,   // updateIfExists
	true     // skipAccess
);

echo "Granted '$label' to user $userId" . PHP_EOL;
