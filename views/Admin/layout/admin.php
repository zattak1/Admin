<?php
/**
 * Shared chrome for Admin pages.
 *
 * Expects $content (string) — the rendered inner page — and optionally
 * $activeModule (string) to highlight the current sidebar item.
 *
 * The sidebar exposes the active modules and dimmed stubs for the
 * deferred ones, so the dashboard reads as complete-but-staged rather
 * than partial.
 */
$activeModule = isset($activeModule) ? $activeModule : '';
$text = Q_Text::get('Admin/content');
$titleText = Q::ifset($text, 'Admin', 'Title', 'Admin');
$comingSoon = Q::ifset($text, 'Admin', 'ComingSoon', '(coming soon)');

$active = array(
	'dashboard' => array('href' => Q_Uri::url('admin'), 'label' => Q::ifset($text, 'Admin', 'Dashboard', 'Dashboard')),
	'users' => array('href' => Q_Uri::url('admin/users'), 'label' => Q::ifset($text, 'Admin', 'Users', 'Users'))
);

$stubs = array('roles', 'streams', 'config', 'audit', 'status');
?>
<div class="Admin_layout">
	<header class="Admin_header">
		<h1 class="Admin_title"><?php echo Q_Html::text($titleText) ?></h1>
	</header>
	<div class="Admin_body">
		<nav class="Admin_sidebar">
			<ul class="Admin_nav">
				<?php foreach ($active as $key => $entry): ?>
					<li class="Admin_navItem<?php echo ($activeModule === $key ? ' Admin_navItem_active' : '') ?>">
						<a href="<?php echo Q_Html::text($entry['href']) ?>"><?php echo Q_Html::text($entry['label']) ?></a>
					</li>
				<?php endforeach; ?>
				<?php foreach ($stubs as $key): ?>
					<li class="Admin_navItem Admin_navItem_disabled">
						<span class="Admin_navItem_label"><?php echo Q_Html::text(ucfirst($key)) ?></span>
						<span class="Admin_navItem_note"><?php echo Q_Html::text($comingSoon) ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<main class="Admin_content">
			<?php echo isset($content) ? $content : '' ?>
		</main>
	</div>
</div>
