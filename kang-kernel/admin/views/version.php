<?php

echo Bootstrap::pageTitle(array('title'=>$L->g('Version'), 'icon'=>'info-circle'));

echo '
<div class="table-card mt-3">
<table class="table">
	<tbody>
';

echo '<tr>';
echo '<td class="row-muted w-25">'.$L->g('Edition').'</td>';
if (defined('KANG_PRO')) {
	echo '<td>PRO - '.$L->g('Thanks for supporting Kang').' <span class="fa fa-heart" style="color: #ffc107"></span></td>';
} elseif (defined('KANG_PRO_LICENSE_INVALID')) {
	echo '<td>Standard - '.sprintf($L->g('The Kang PRO license is not valid for this version'), Sanitize::html(KANG_PRO_LICENSE_INVALID), Sanitize::html(KANG_VERSION)).'</td>';
} else {
	echo '<td>Standard</td>';
}
echo '</tr>';

echo '<tr>';
echo '<td class="row-muted">'.$L->g('Version').'</td>';
echo '<td>'.KANG_VERSION.'</td>';
echo '</tr>';

echo '<tr>';
echo '<td class="row-muted">'.$L->g('Codename').'</td>';
echo '<td>'.KANG_CODENAME.'</td>';
echo '</tr>';

echo '<tr>';
echo '<td class="row-muted">'.$L->g('Build number').'</td>';
echo '<td>'.KANG_BUILD.'</td>';
echo '</tr>';

echo '<tr>';
echo '<td class="row-muted">'.$L->g('Disk usage').'</td>';
echo '<td>'.Filesystem::bytesToHumanFileSize(Filesystem::getSize(PATH_ROOT)).'</td>';
echo '</tr>';

echo '<tr>';
echo '<td><a href="'.HTML_PATH_ADMIN_ROOT.'developers'.'">'.$L->g('Developers').'</a></td>';
echo '<td></td>';
echo '</tr>';

echo '
	</tbody>
</table>
</div>
';

// Updates are available to administrators.
if ($login->role() === 'admin') {
	echo Bootstrap::formTitle(array('title' => $L->g('Updates')));

	if (pluginActivated('pluginVersion')) {
		echo getPlugin('pluginVersion')->renderUpdates();
	} else {
		echo '<p>' . sprintf($L->g('Enable the %s plugin to check for updates of Kang'), $L->g('Version')) . ' <a href="' . HTML_PATH_ADMIN_ROOT . 'plugins' . '">' . $L->g('Plugins') . '</a></p>';
	}
}
