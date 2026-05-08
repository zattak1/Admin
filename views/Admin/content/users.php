<?php
/**
 * Users listing inner content.
 *
 * Variables:
 *   $users         — id => Users_User row, ordered by appearance in $rolesByUser
 *   $rolesByUser   — userId => array of label strings
 *   $labels        — merged label metadata (Admin::rolesMetadata())
 *   $selectedLabel — currently filtered label, or null
 *   $communityId   — the community used for this admin scope
 */
$text = Q_Text::get('Admin/content');

$inner = '';
ob_start();
?>
<div class="Admin_users">
	<form class="Admin_users_filter" method="get" action="<?php echo Q_Html::text(Q_Uri::url('admin/users')) ?>">
		<label for="Admin_users_label">Filter by role:</label>
		<select id="Admin_users_label" name="label" onchange="this.form.submit()">
			<option value=""<?php echo empty($selectedLabel) ? ' selected' : '' ?>>All</option>
			<?php foreach ($labels as $label => $info): ?>
				<option value="<?php echo Q_Html::text($label) ?>"<?php echo $selectedLabel === $label ? ' selected' : '' ?>>
					<?php echo Q_Html::text(Q::ifset($info, 'title', $label)) ?>
				</option>
			<?php endforeach; ?>
		</select>
		<noscript><button type="submit">Apply</button></noscript>
	</form>

	<?php if (empty($users)): ?>
		<p class="Admin_users_empty">No users matched.</p>
	<?php else: ?>
		<table class="Admin_users_table">
			<thead>
				<tr>
					<th>Icon</th>
					<th>Display name</th>
					<th>User ID</th>
					<th>Roles</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($users as $userId => $user): ?>
					<tr>
						<td class="Admin_users_icon">
							<?php $icon = method_exists($user, 'iconUrl') ? $user->iconUrl(40) : ''; ?>
							<?php if ($icon): ?>
								<img src="<?php echo Q_Html::text($icon) ?>" width="40" height="40" alt="" />
							<?php endif; ?>
						</td>
						<td><?php echo Q_Html::text(isset($user->displayName) ? $user->displayName : $userId) ?></td>
						<td class="Admin_users_id"><code><?php echo Q_Html::text($userId) ?></code></td>
						<td class="Admin_users_roles">
							<?php $userLabels = Q::ifset($rolesByUser, $userId, array()); ?>
							<?php foreach ($userLabels as $l): ?>
								<?php $title = Q::ifset($labels, $l, 'title', $l); ?>
								<span class="Admin_role_badge" title="<?php echo Q_Html::text($l) ?>"><?php echo Q_Html::text($title) ?></span>
							<?php endforeach; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</div>
<?php
$inner = ob_get_clean();

echo Q::view('Admin/layout/admin.php', array(
	'content' => $inner,
	'activeModule' => 'users'
));
