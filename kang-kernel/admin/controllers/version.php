<?php defined('KANG') or die('Kang.');

// Title of the page
$layout['title'] = $L->g('Version') . ' - ' . $layout['title'];

// ============================================================================
// POST Method, update Kang
// ============================================================================

// Process signed updates through the Version plugin.
if (($_SERVER['REQUEST_METHOD'] == 'POST') && pluginActivated('pluginVersion')) {
	getPlugin('pluginVersion')->handleUpdatePost();
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
	Alert::set($L->g('Install updates from Kang releases.'), ALERT_STATUS_FAIL);
	Redirect::page('version');
}