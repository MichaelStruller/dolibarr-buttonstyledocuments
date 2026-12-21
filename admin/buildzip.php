<?php
/* Copyright (C) 2004-2017  Laurent Destailleur     <eldy@users.sourceforge.net>
 * Copyright (C) 2024       Frédéric France         <frederic.france@free.fr>
 * Copyright (C) 2026		SuperAdmin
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
 * \file    expandeddocbuilder/admin/setup.php
 * \ingroup expandeddocbuilder
 * \brief   ExpandedDocbuilder setup page.
 */

// Load Dolibarr environment
$res = 0;
// Try main.inc.php into web root known defined into CONTEXT_DOCUMENT_ROOT (not always defined)
if (!$res && !empty($_SERVER["CONTEXT_DOCUMENT_ROOT"])) {
	$res = @include str_replace("..", "", $_SERVER["CONTEXT_DOCUMENT_ROOT"])."/main.inc.php";
}
// Try main.inc.php into web root detected using web root calculated from SCRIPT_FILENAME
$tmp = empty($_SERVER['SCRIPT_FILENAME']) ? '' : $_SERVER['SCRIPT_FILENAME'];
$tmp2 = realpath(__FILE__);
$i = strlen($tmp) - 1;
$j = strlen($tmp2) - 1;
while ($i > 0 && $j > 0 && isset($tmp[$i]) && isset($tmp2[$j]) && $tmp[$i] == $tmp2[$j]) {
	$i--;
	$j--;
}
if (!$res && $i > 0 && file_exists(substr($tmp, 0, ($i + 1))."/main.inc.php")) {
	$res = @include substr($tmp, 0, ($i + 1))."/main.inc.php";
}
if (!$res && $i > 0 && file_exists(dirname(substr($tmp, 0, ($i + 1)))."/main.inc.php")) {
	$res = @include dirname(substr($tmp, 0, ($i + 1)))."/main.inc.php";
}
// Try main.inc.php using relative path
if (!$res && file_exists("../../main.inc.php")) {
	$res = @include "../../main.inc.php";
}
if (!$res && file_exists("../../../main.inc.php")) {
	$res = @include "../../../main.inc.php";
}
if (!$res) {
	die("Include of main fails");
}

// Libraries
require_once DOL_DOCUMENT_ROOT."/core/lib/admin.lib.php";
require_once DOL_DOCUMENT_ROOT.'/core/lib/files.lib.php';
//



// Translations
$langs->loadLangs(array(
	"admin", 
	"errors", 
	//"expandeddocbuilder@expandeddocbuilder", 
	"other", 
	"modulebuilder" ));
//$langs->loadLangs(array("admin", "modulebuilder", "exports", "other", "cron", "errors", "uxdocumentation"));
// Initialize a technical object to manage hooks of page. Note that conf->hooks_modules contains an array of hook context
/** @var HookManager $hookmanager */
//$hookmanager->initHooks(array('expandeddocbuildersetup', 'globalsetup'));

// Parameters
$action = GETPOST('action', 'aZ09');
$backtopage = GETPOST('backtopage', 'alpha');
$modulepart = GETPOST('modulepart', 'aZ09');	// Used by actions_setmoduleoptions.inc.php

$value = GETPOST('value', 'alpha');
$label = GETPOST('label', 'alpha');
$scandir = GETPOST('scan_dir', 'alpha');
$type = 'myobject';

$error = 0;
$setupnotempty = 0;

// Access control
if (!$user->admin)
{
	accessforbidden();
}


// Set this to 1 to use the factory to manage constants. Warning, the generated module will be compatible with version v15+ only
$useFormSetup = 1;

if (!class_exists('FormSetup'))
{
	require_once DOL_DOCUMENT_ROOT.'/core/class/html.formsetup.class.php';
}


/**
 * auto detect module name and version from file name
 *
 * @return  (string|string)[] module name and module version
	ToDO error handling
  */
function detectModuleName()
{
	$modulefile = '';
	$name  = '';
	$class = '';
	$tab = glob("../core/modules/mod*.class.php");
	if (count($tab) == 0)
	{
		//print "[fail] Error on auto detect data : there is no mod*.class.php file into core/modules dir\n";
		//exit(1);
		return 0;
	}
	if (count($tab) == 1)
	{
		$file = $tab[0];
		$pattern = "/.*mod(?<mod>.*)\.class\.php/";
		if (preg_match_all($pattern, $file, $matches))
		{
			$modulefile = $file;
			$class = reset($matches['mod']);
			$name = strtolower($class); //reset($matches['mod']));
		}
		if (!file_exists($file) || $name == "")
		{
			//	echo "[fail] Error on auto detect data\n";
			return 0; //exit(2);
		}
	} else {
		//print "[fail] Error there is more than one mod*.class.php file into core/modules dir\n";
		return 0; //exit(3);
	}
	return [(string) $name, (string) $class, (string) $modulefile] ;//]; // , (string) $version];
	//return $name;
}

list($moduleName, $moduleClass, $moduleFile) = detectModuleName();


if ($moduleName && file_exists('../lib/'.$moduleName.'.lib.php') )
{
	require_once '../lib/'.$moduleName.'.lib.php';
}
else
{
	print '<br>'.$langs->trans("requireFileNotFound");
	$action = '';
}

/*
 * Actions
 */

if ($action == 'buildzip')
{
	$dir = dol_buildpath($moduleName, 0);
	$dirtoscanrel = basename($dir).'/core/modules/';
	$pathtofile = $dirtoscanrel.basename($moduleFile);

	// Zip file to build
	$FILENAMEZIP = '';

	// Load module
	dol_include_once($pathtofile);
	$class = 'mod'.$moduleClass;

	if (class_exists($class))
	{
		try {
			$moduleobj = new $class($db);
			'@phan-var-force DolibarrModules $moduleobj';
			// @var DolibarrModules $moduleobj
		} catch (Exception $e) {
			$error++;
			dol_print_error($db, $e->getMessage());
		}
	} else {
		$error++;
		$langs->load("errors");
		dol_print_error($db, $langs->trans("ErrorFailedToLoadModuleDescriptorFor", $module));
		exit;
	}

	/**
	 * if you want to exclude some files from your zip
	 *
	 * @var string[]
	 */
	$exclude = '\/bin\/|\.git|\.old|\.back|\.ssh';

	// ============================================= end of configuration

	include DOL_DOCUMENT_ROOT.'/core/actions_setmoduleoptions.inc.php';
	$actions = array();
	if(file_exists('../build/modulebuildzip.php'))
	{
		include '../build/modulebuildzip.php';
	}

	if($actions && count($actions) )
	{
		foreach ($actions as $run_action)#
		{
			if(function_exists($run_action))
			{
				//z´the include file or function do not know $langs
				$run_action($langs);
				//print $run_action().'<br>';
			}
		}
	}

	$arrayversion = explode('.', $moduleobj->version, 3);
	if (count($arrayversion))
	{
		$FILENAMEZIP = "module_".$moduleName.'-'.$arrayversion[0].(empty($arrayversion[1]) ? '.0' : '.'.$arrayversion[1]).(empty($arrayversion[2]) ? '' : '.'.$arrayversion[2]).'.zip';

		$dirofmodule = dol_buildpath($moduleName, 0).'/bin';
		$outputfilezip = $dirofmodule.'/'.$FILENAMEZIP;

		if (!dol_is_dir($dirofmodule))
		{
			dol_mkdir($dirofmodule);
		}

		//in \core\lib\files.lib.php function dol_compress_dir() we can get an windows path seperator '\' so the regex will not exclude
		// we replace the / with \ in the regex
		if(DIRECTORY_SEPARATOR == '\\')
		{
			//print 'DIRECTORY_SEPARATOR: '.DIRECTORY_SEPARATOR.'<br>';
			$exclude = preg_replace('/\//', '\\', $exclude);
		}

		$result = dol_compress_dir($dir, $outputfilezip, 'zip', '/'.$exclude.'/', $moduleName);

		if ($result > 0)
		{
			setEventMessages($langs->trans("ZipFileGeneratedInto", $outputfilezip), null);
		}
		else
		{
			$error++;
			$langs->load("errors");
			setEventMessages($langs->trans("ErrorFailToGenerateFile", $outputfilezip), null, 'errors');
		}


	}
	else
	{
		$error++;
		$langs->load("errors");
		setEventMessages($langs->trans("ErrorCheckVersionIsDefined"), null, 'errors');
	}
}

$action = 'edit';


/*
 * View
 */

$form = new Form($db);

$help_url = '';

$title = "BuildZip";
//'../lib/'.$names[0].'.lib.php')
llxHeader('', $langs->trans($title), $help_url, '', 0, 0, '', '', '', 'mod-'.$moduleName.' page-admin'); //expandeddocbuilder page-admin');

// Subheader
$linkback = '<a href="'.($backtopage ? $backtopage : DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1').'">'.img_picto($langs->trans("BackToModuleList"), 'back', 'class="pictofixedwidth"').'<span class="hideonsmartphone">'.$langs->trans("BackToModuleList").'</span></a>';

print load_fiche_titre($langs->trans($title), $linkback, 'title_setup');

// Configuration header
//$head = expandeddocbuilderAdminPrepareHead();
//$controlclassname = 'Actions'.ucfirst($module);
//$actionInstance = new $controlclassname($this->db);
$functionname = $moduleName.'AdminPrepareHead';
//$head = $names[0].AdminPrepareHead();
$head = $functionname();

//print dol_get_fiche_head($head, 'buildzip', $langs->trans($title), -1, "expandeddocbuilder@expandeddocbuilder");
print dol_get_fiche_head($head, 'buildzip', $langs->trans($title), -1, "'.$moduleName.'@'.$moduleName.'");

// Setup page goes here
//echo '<span class="opacitymedium">'.$langs->trans("ExpandedDocbuilderSetupPage").'</span><br><br>';
echo '<span class="opacitymedium">'.$langs->trans("BuildZip").'</span><br><br>';


/*if ($action == 'edit') {
 print $formSetup->generateOutput(true);
 print '<br>';
 } elseif (!empty($formSetup->items)) {
 print $formSetup->generateOutput();
 print '<div class="tabsAction">';
 print '<a class="butAction" href="'.$_SERVER["PHP_SELF"].'?action=edit&token='.newToken().'">'.$langs->trans("Modify").'</a>';
 print '</div>';
 }
 */

$formSetupBuildzip = new FormSetup($db);
$item = $formSetupBuildzip->newItem('MODULE_BUILDZIP')->setAsTitle();
$formSetupBuildzip->formHiddenInputs['action'] = 'buildzip';
$formSetupBuildzip->htmlButtonLabel = 'ModuleBuildZip';
if (!empty($formSetupBuildzip->items) && $moduleName)
{
	$setupnotempty = 1;
	//print $formSetupBuildzip->generateOutput(false,false,'EXPANDEDDOCBUILDER_DOCUMENT_BUILDZIP_SETUP'); //,'setup-title fieldrequired minwidth500');

	//generateTableOutput($editMode = false, $hideTitle = false, $title = '', $cssfirstcolumn = '')
	//generateLineOutput($item,
	$editMode = false;
	$hideTitle = ''; //null;
	$cssfirstcolumn = '';
	//

	//if ($editMode) {
		$out = '<form ' . $formSetupBuildzip->generateAttributesStringFromArray($formSetupBuildzip->formAttributes) . ' >';
		$out .= '<input type="hidden" name="page_y" value="">';

		// generate hidden values from $this->formHiddenInputs
		if (!empty($formSetupBuildzip->formHiddenInputs) && is_array($formSetupBuildzip->formHiddenInputs)) {
			foreach ($formSetupBuildzip->formHiddenInputs as $hiddenKey => $hiddenValue) {
				$out .= '<input type="hidden" name="'.dol_escape_htmltag($hiddenKey).'" value="' . dol_escape_htmltag($hiddenValue) . '">';
			}
		}
	//}



	/*
	$title = 'EXPANDEDDOCBUILDER_DOCUMENT_BUILDZIP_SETUP';
	$out .= '<div class="div-table-responsive-no-min">';
		$out .= '<table class="noborder centpercent">';
		if (empty($hideTitle))
		{
			if (empty($title))
			{
				$title = $langs->transnoentitiesnoconv("Parameter");
			}
			$out .= '<thead>';
			$out .= '<tr class="liste_titre">';

			$out .= '	<td'.($cssfirstcolumn ? ' class="'.$cssfirstcolumn.'"' : '').'>' . dolPrintHTML($title) . '</td>';

			$out .= '	<td></td>';
			$out .= '</tr>';
			$out .= '</thead>';
		}

			// Sort items before render
			//$//this->sortingItems();
			$out .= '<tbody>';
			foreach ($formSetupBuildzip->items as $item)
			{
				//$out .= $formSetupBuildzip->generateLineOutput($item, $editMode);
			}

			$trClass = 'oddeven';
						//if ($item->getType() == 'title') {
			//	$trClass = 'liste_titre';
			//}
			//if (!empty($item->fieldParams['trClass'])) {
			//	$trClass .= ' '.$item->fieldParams['trClass'];
			//}

			//$this->setupNotEmpty++;

			$out .= '<tr class="'.$trClass.'">';

			$out .= '<td class="col-setup-title">';
			//$out .= '<span id="helplink'.$item->confKey.'" class="spanforparamtooltip">';
			//$out .= $this->form->textwithpicto($item->getNameText(), $item->getHelpText(), 1, 'info', '', 0, 3, empty($item->fieldParams['helpText']) ? 'tootips'.$item->confKey : ($item->fieldParams['helpText'] != 'noclick' ? $item->fieldParams['helpText'] : ''));
			//$out .= '</span>';
			$out .= '</td>';

			$out .= '<td>';

			if ($editMode)
			{
				//$out .= $item->generateInputField();
			} else {
				//$out .= $item->generateOutputField();
			}

			//if (!empty($item->errors)) {
				// TODO : move set event message in a methode to be called by cards not by this class
			//	setEventMessages(null, $item->errors, 'errors');
			//}

			$out .= '</td>';
			$out .= '</tr>';



			$out .= '</tbody>';

		$out .= '</table>';
	$out .= '</div>';
	*/

		$out .= '<div class="form-setup-button-container center">';
		// Todo : remove .center by adding style to form-setup-button-container css class in all themes

		$out .= '<input class="button button-save reposition" type="submit" value="' . $formSetupBuildzip->langs->trans($formSetupBuildzip->htmlButtonLabel ? : "buildzip") . '" name="buildzip">';
		// Todo fix dolibarr style for <button and use <button instead of input
		$out .= '</div>';


	$out .= '</form>';


	$out .= $formSetupBuildzip->htmlAfterOutputForm;



	print $out;





	print '<br>';
}

if (empty($setupnotempty))
{
	print '<br>'.$langs->trans("NothingToSetup");
}

// Page end
print dol_get_fiche_end();

llxFooter();
$db->close();
