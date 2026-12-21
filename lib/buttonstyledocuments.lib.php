<?php
/* Copyright (C) 2026		SuperAdmin
 * Copyright (C) 2025       Frédéric France         <frederic.france@free.fr>
 *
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
 * \file    bulkprices/lib/bulkprices.lib.php
 * \ingroup bulkprices
 * \brief   Library files with common functions for TextBlocks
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
