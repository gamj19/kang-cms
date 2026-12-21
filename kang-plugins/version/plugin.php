<?php

class pluginVersion extends Plugin
{

	public function init()
	{
		$this->dbFields = array(
			'showCurrentVersion' => true,
			'newVersionAlert' => true
		);
	}

	public function form()
	{
		global $L;

		$html  = '<div>';
		$html .= '<label>' . $L->get('Show current version in the sidebar') . '</label>';
		$html .= '<select name="showCurrentVersion">';
		$html .= '<option value="true" ' . ($this->getValue('showCurrentVersion') === true ? 'selected' : '') . '>' . $L->get('Enabled') . '</option>';
		$html .= '<option value="false" ' . ($this->getValue('showCurrentVersion') === false ? 'selected' : '') . '>' . $L->get('Disabled') . '</option>';
		$html .= '</select>';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>' . $L->get('Show alert when there is a new version in the sidebar') . '</label>';
		$html .= '<select name="newVersionAlert">';
		$html .= '<option value="true" ' . ($this->getValue('newVersionAlert') === true ? 'selected' : '') . '>' . $L->get('Enabled') . '</option>';
		$html .= '<option value="false" ' . ($this->getValue('newVersionAlert') === false ? 'selected' : '') . '>' . $L->get('Disabled') . '</option>';
		$html .= '</select>';
		$html .= '</div>';

		return $html;
	}

	public function adminSidebar()
	{
		global $L;
		if (!$this->getValue('showCurrentVersion')) {
			return '';
		}

		$html = '<a id="current-version" class="current-version nav-link" href="' . HTML_PATH_ADMIN_ROOT . 'version' . '"><span class="fa fa-info-circle"></span> ' . $L->get('Version') . ' ' . (defined('KANG_PRO') ? '<span class="bi-heart" style="color: #ffc107"></span>' : '');
		if ($this->getValue('newVersionAlert') && $this->loadCoreUpdater()) {
			$release = CoreUpdater::getRelease();
			if ($release !== false && CoreUpdater::available($release)) {
				$html .= ' <span class="badge bg-danger">' . $L->get('New') . '</span>';
			}
		}
		$html .= '</a>';
		return $html;
	}

	// Automatic updates require a signed Kang release feed configured in boot variables.
	private function loadCoreUpdater()
	{
		if (empty(CORE_UPDATE_URL) || empty(CORE_UPDATE_PUBLIC_KEYS) || empty($GLOBALS['CORE_UPDATE_ALLOWED_HOSTS'])) {
			return false;
		}

		require_once($this->phpPath() . 'coreupdater.class.php');
		return true;
	}

	// Renders the Updates section of the admin Version page
	public function renderUpdates()
	{
		global $L, $security;

		if (!$this->loadCoreUpdater()) {
			return '<p><a href="' . KANG_RELEASES_URL . '">' . $L->g('Kang releases') . '</a></p>';
		}

		$html = '';
		$release = CoreUpdater::getRelease();
		if (!Signature::available()) {
			$html .= '<div class="alert alert-warning">' . $L->g('Install the PHP extension sodium or openssl to check and install the updates of Kang') . '</div>';
		} elseif ($release === false) {
			$html .= '<p>' . $L->g('Unable to check the updates of Kang') . '</p>';
		} elseif (!CoreUpdater::available($release)) {
			$html .= '<p>' . $L->g('You have the last version of Kang') . '</p>';
		} else {
			$newVersion = Sanitize::html($release['version']);
			$download = CoreUpdater::allowedURL($release['download']) ? Sanitize::html($release['download']) : '';
			$notWritable = CoreUpdater::notWritable();

			$html .= '<p>' . sprintf($L->g('Kang %s is available'), $newVersion) . '</p>';

			if (!CoreUpdater::phpCompatible($release)) {
				$html .= '<div class="alert alert-warning">' . sprintf($L->g('The new version of Kang requires PHP %s'), Sanitize::html($release['php'])) . '</div>';
			} elseif (!empty($notWritable)) {
				// The update is not possible, the files are replaced by hand
				$html .= '<div class="alert alert-warning">' . $L->g('Kang can not write in these directories') . ' <code>' . Sanitize::html(implode(', ', $notWritable)) . '</code>. ' . $L->g('Update Kang manually replacing the files') . '</div>';
				if ($download !== '') {
					$html .= '<a class="btn btn-primary" href="' . $download . '">' . $L->g('Download') . ' Kang ' . $newVersion . '</a>';
				}
			} else {
				if (defined('KANG_PRO') && CoreUpdater::changesMinorVersion($release)) {
					$html .= '<div class="alert alert-warning">' . sprintf($L->g('The Kang PRO license is for this version, after the update download the license for Kang %s from Patreon'), $newVersion) . '</div>';
				}
				$html .= '<p class="text-muted">' . $L->g('The content and the settings are not modified, the previous version is restored if the update fails') . '</p>';
				$confirmation = Sanitize::html(addslashes(sprintf($L->g('Update Kang to the version %s?'), $release['version'])));
				$updating = Sanitize::html(addslashes($L->g('Updating Kang, this can take a minute, do not close this page')));
				$html .= '<form method="post" action="' . HTML_PATH_ADMIN_ROOT . 'version" onsubmit="if(!confirm(\'' . $confirmation . '\')){return false;} var b=this.querySelector(\'button\'); b.disabled=true; b.innerHTML=\'<span class=&quot;fa fa-spinner fa-spin&quot;></span> ' . $updating . '\'; return true;">';
				$html .= '<input type="hidden" name="tokenCSRF" value="' . $security->getTokenCSRF() . '">';
				$html .= '<button type="submit" class="btn btn-primary">' . $L->g('Update') . ' Kang ' . $newVersion . '</button>';
				$html .= '</form>';
			}
		}
		return $html;
	}

	// Handles the POST of the update form on the admin Version page
	public function handleUpdatePost()
	{
		global $L;

		checkRole(array('admin'));

		if (!$this->loadCoreUpdater()) {
			Alert::set($L->g('Install updates from Kang releases.'), ALERT_STATUS_FAIL);
			Redirect::page('version');
		}

		// The download and the copy can take longer than the default limit
		@set_time_limit(300);

		if (CoreUpdater::update() === false) {
			Alert::set(CoreUpdater::$error, ALERT_STATUS_FAIL);
		} else {
			Alert::set($L->g('Kang has been updated'));
		}

		Redirect::page('version');
	}
}
