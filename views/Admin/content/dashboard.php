<?php
/**
 * Dashboard inner content. Wrapped by Admin/layout/admin.php — the page
 * handler renders this view, then renders the layout passing $content.
 *
 * Variables:
 *   $rolesMetadata — merged label/role metadata from Admin::rolesMetadata()
 *   $summary       — array with at least 'users' and 'labels' counts
 *   $communityId   — the community used for this admin scope
 */
$text = Q_Text::get('Admin/content');
$comingSoon = Q::ifset($text, 'Admin', 'ComingSoon', '(coming soon)');

$tiles = array(
	array(
		'key' => 'users',
		'href' => Q_Uri::url('admin/users'),
		'title' => Q::ifset($text, 'Admin', 'Users', 'Users'),
		'description' => 'Browse users by role.',
		'active' => true
	),
	array(
		'key' => 'roles',
		'href' => null,
		'title' => 'Roles',
		'description' => 'Edit labels and role assignments.',
		'active' => false
	),
	array(
		'key' => 'streams',
		'href' => null,
		'title' => 'Streams',
		'description' => 'Moderate streams and access grants.',
		'active' => false
	),
	array(
		'key' => 'config',
		'href' => null,
		'title' => 'Config',
		'description' => 'Inspect effective configuration.',
		'active' => false
	),
	array(
		'key' => 'audit',
		'href' => null,
		'title' => 'Audit',
		'description' => 'Review the audit log.',
		'active' => false
	),
	array(
		'key' => 'status',
		'href' => null,
		'title' => 'Status',
		'description' => 'System health and diagnostics.',
		'active' => false
	)
);

$inner = '';
ob_start();
?>
<div class="Admin_dashboard">
	<section class="Admin_summary">
		<div class="Admin_summary_item">
			<span class="Admin_summary_value"><?php echo (int)Q::ifset($summary, 'users', 0) ?></span>
			<span class="Admin_summary_label">users</span>
		</div>
		<div class="Admin_summary_item">
			<span class="Admin_summary_value"><?php echo (int)Q::ifset($summary, 'labels', 0) ?></span>
			<span class="Admin_summary_label">labels</span>
		</div>
		<div class="Admin_summary_item">
			<span class="Admin_summary_value"><?php echo count($rolesMetadata) ?></span>
			<span class="Admin_summary_label">roles known</span>
		</div>
	</section>
	<section class="Admin_tiles">
		<?php foreach ($tiles as $tile): ?>
			<?php if ($tile['active'] and $tile['href']): ?>
				<a class="Admin_tile Admin_tile_active" href="<?php echo Q_Html::text($tile['href']) ?>">
					<span class="Admin_tile_title"><?php echo Q_Html::text($tile['title']) ?></span>
					<span class="Admin_tile_description"><?php echo Q_Html::text($tile['description']) ?></span>
				</a>
			<?php else: ?>
				<div class="Admin_tile Admin_tile_disabled">
					<span class="Admin_tile_title"><?php echo Q_Html::text($tile['title']) ?></span>
					<span class="Admin_tile_description"><?php echo Q_Html::text($tile['description']) ?></span>
					<span class="Admin_tile_note"><?php echo Q_Html::text($comingSoon) ?></span>
				</div>
			<?php endif; ?>
		<?php endforeach; ?>
	</section>
</div>
<?php
$inner = ob_get_clean();

echo Q::view('Admin/layout/admin.php', array(
	'content' => $inner,
	'activeModule' => 'dashboard'
));
