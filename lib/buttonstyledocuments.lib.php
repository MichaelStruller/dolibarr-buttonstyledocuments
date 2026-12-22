<?php
/* Copyright (C) 2026 Michael Struller <micha@struller.de>
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * \file    buttonstyledocuments/lib/buttonstyledocuments.lib.php
 * \ingroup buttonstyledocuments
 * \brief   Library files with common functions for buttonstyledocuments
 */

/**
 * Prepare admin pages header
 *
 * @return array<array{string,string,string}>
 */
function buttonstyledocumentsAdminPrepareHead()
{
	global $langs, $conf;

	// global $db;
	$langs->load("buttonstyledocuments@buttonstyledocuments");

	$h = 0;
	$head = array();

	$head[$h][0] = dolBuildUrl(dol_buildpath("/buttonstyledocuments/admin/setup.php", 1));
	$head[$h][1] = $langs->trans("Settings");
	$head[$h][2] = 'settings';
	$h++;
	
	if (file_exists('buildzip.php'))
	{
    		//print "The file ../build/buildzip.php exists";
		$head[$h][0] = dolBuildUrl(dol_buildpath("/buttonstyledocuments/admin/buildzip.php", 1));
		$head[$h][1] = $langs->trans("BUILDZIP");
		$head[$h][2] = 'buildzip';
		$h++;
	}
	complete_head_from_modules($conf, $langs, null, $head, $h, 'buttonstyledocuments@bbuttonstyledocuments');

	complete_head_from_modules($conf, $langs, null, $head, $h, 'buttonstyledocuments@bbuttonstyledocuments', 'remove');

	return $head;
}


/**
 * Copyright (C) 2026 auvo-design <r.vogel@auvo-design.de>
 * Query the GitHub API for the module's latest published release.
 * Cache the result (success OR failure) in a Dolibarr constant for 24 hours to
 * avoid retrying a slow network request every time the admin page is opened.
 *
 * @param object $db               Handle DB Dolibarr
 * @param string $currentVersion   Current module version (e.g. "1.1.0")
 * @return array|null              ['version' => 'x.y.z', 'url' => 'https://...']
 *                                 if a newer version exists, otherwise null
 */
function buttonstyledocuments_check_latest_release($db, $currentVersion)
{
	// Can be switched off (firewalls without internet access, privacy): the
	// only outgoing request of the module, to api.github.com, admin page only.
	
	if (!getDolGlobalInt('BUTTONSTYLEDOCUMENTS_UPDATE_CHECK', 1)) {
		return null;
	}
	
	
	$now = time();
	$cacheRaw = getDolGlobalString('BUTTONSTYLEDOCUMENTS_UPDATE_CHECK_CACHE', '');
	$cache = !empty($cacheRaw) ? json_decode($cacheRaw, true) : null;
	
	
	$latest = null;
	$htmlUrl = '';
	if (is_array($cache) && isset($cache['ts']) && ($now - (int) $cache['ts']) < 86400) {
		$latest  = $cache['version'] ?? null;
		$htmlUrl = $cache['url']     ?? '';
	} else {
		$latest = null;
		$htmlUrl = '';
		if (function_exists('curl_init')) {
			$url = 'https://api.github.com/repos/MichaelStruller/dolibarr-buttonstyledocuments/releases/latest';
			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_USERAGENT, 'Buttonstyledocuments-UpdateCheck');
			curl_setopt($ch, CURLOPT_TIMEOUT, 5);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
			$json = @curl_exec($ch);
			$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			curl_close($ch);

			if ($httpCode === 200 && !empty($json)) {
				$data = json_decode($json, true);
				if (is_array($data) && !empty($data['tag_name'])) {
					$latest  = ltrim($data['tag_name'], 'v');
					$htmlUrl = $data['html_url'] ?? '';
					// Defensive validation: accept only an official github.com URL for this repository.
					if (!preg_match('#^https://github\.com/MichaelStruller/dolibarr-buttonstyledocuments/#', $htmlUrl)) {
						$htmlUrl = 'https://github.com/MichaelStruller/dolibarr-buttonstyledocuments/releases';
					}
				}
			}
		}

		// Cache failures too (version null): an unreachable GitHub must not slow
		// down the admin page by five seconds on every visit for 24 hours.
		
		dolibarr_set_const($db, 'BUTTONSTYLEDOCUMENTS_UPDATE_CHECK_CACHE', json_encode([
			'ts'      => $now,
			'version' => $latest,
			'url'     => $htmlUrl,
		]), 'chaine', 0, '', 0);
		
	}
	if (!empty($latest) && version_compare($latest, $currentVersion, '>')) {
		return ['version' => $latest, 'url' => $htmlUrl];
	}
	return null;
}
