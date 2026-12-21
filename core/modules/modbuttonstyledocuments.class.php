<?php
/* Copyright (C) 2003	  Rodolphe Quiedeville <rodolphe@quiedeville.org>
 * Copyright (C) 2004-2012 Laurent Destailleur  <eldy@users.sourceforge.net>
 * Copyright (C) 2005-2012 Regis Houssin		<regis.houssin@capnetworks.com>
 * Copyright (C) 2016-2019 Garcia MICHEL <garcia@soamichel.fr>
 * Copyright (C) 2026 Michael Struller <micha@struller.de> changes for Category_Product
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <http://www.gnu.org/licenses/>.
 */

/**
 * 	\defgroup   buttonstyledocuments	 Module buttonstyledocuments
 *  \brief	  Example of a module descriptor.
 *				Such a file must be copied into htdocs/buttonstyledocuments/core/modules directory.
 *  \file	   htdocs/buttonstyledocuments/core/modules/modbuttonstyledocuments.class.php
 *  \ingroup	buttonstyledocuments
 *  \brief	  Description and activation file for module buttonstyledocuments
 */
include_once DOL_DOCUMENT_ROOT .'/core/modules/DolibarrModules.class.php';

/**
 *  Description and activation class for module buttonstyledocuments
 */
class modbuttonstyledocuments extends DolibarrModules
{
	/**
	 *   Constructor. Define names, constants, directories, boxes, permissions
	 *
	 *   @param	  DoliDB		$db	  Database handler
	 */
	public function __construct($db)
	{
		global $langs,$conf;

		$this->db = $db;

		// Id for module (must be unique).
		// Use here a free id (See in Home -> System information -> Dolibarr for list of used modules id).
		//ID 194383 - 197979 : Michael Struller
		//ID 210141 - 210145 : Michael Struller
		//ID 197979 = expandedpaymentterms
		//ID 197980 = erdcskonto
		//ID 197981 = expandeddocbuilder
		//ID 197982 = moduleproperties
		//ID 197983 = buttonstyledocuments
		//ID 210141 = bulkprices
		//ID 210142 = kitbompricemanager
		//ID 210143 = textblocks
		//ID 210144 = jsonschematest
		//ID 210145 = 
		$this->numero = "197983";
		
		
		// Key text used to identify module (for permissions, menus, etc...)
		$this->rights_class = 'buttonstyledocuments';

		// Family can be 'crm','financial','hr','projects','products','ecm','technic','other'
		// It is used to group modules in module setup page
		// Module label (no space allowed), used if translation string 'ModuleXXXName' not found (where XXX is value of numeric property 'numero' of module)
		$this->name = preg_replace('/^mod/i','',get_class($this));
		$this->version = "1.0.1";
		$this->description = "Module520260830Desc";
		$this->descriptionlong = "Module520260830Desc";
		$this->editor_name = "Michael Struller";
// Family can be 'base' (core modules),'crm','financial','hr','projects','products','ecm','technic' (transverse modules),'interface' (link with external tools),'other','...'
		// It is used to group modules by family in module setup page
		$this->family = "KuM";

		// Module position in the family on 2 digits ('01', '10', '20', ...)
		$this->module_position = '90';

		$this->picto = 'code';

		$this->editor_url = "";
		//$this->editor_web = ""; //deprecated
		// Module description, used if translation string 'ModuleXXXDesc' not found (where XXX is value of numeric property 'numero' of module)
		// Possible values for version are: 'development', 'experimental', 'dolibarr' or version
		// Key used in llx_const table to save module status enabled/disabled (where MYMODULE is value of property name of module in uppercase)
		$this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);
		// Where to store the module in setup page (0=common,1=interface,2=others,3=very specific)
	// $this->special = 0; //deprecated
		// Name of image file used for this module.
		// If file is in theme/yourtheme/img directory under name object_pictovalue.png, use this->picto='pictovalue'
		// If file is in module/img directory under name object_pictovalue.png, use this->picto='pictovalue@module'
		
		// Defined all module parts (triggers, login, substitutions, menus, css, etc...)
		// for default path (eg: /buttonstyledocuments/core/xxxxx) (0=disable, 1=enable)
		// for specific path of parts (eg: /buttonstyledocuments/core/modules/barcode)
		// for specific css file (eg: /buttonstyledocuments/css/buttonstyledocuments.css.php)
		//$this->module_parts = array(
		//							'triggers' => 0,								 	// Set this to 1 if module has its own trigger directory (core/triggers)
		//							'login' => 0,										// Set this to 1 if module has its own login method directory (core/login)
		//							'substitutions' => 0,								// Set this to 1 if module has its own substitution function file (core/substitutions)
		//							'menus' => 0,										// Set this to 1 if module has its own menus handler directory (core/menus)
		//							'theme' => 0,										// Set this to 1 if module has its own theme directory (theme)
		//							'tpl' => 0,									  	// Set this to 1 if module overwrite template dir (core/tpl)
		//							'barcode' => 0,								  	// Set this to 1 if module has its own barcode directory (core/modules/barcode)
		//							'models' => 0,								   	// Set this to 1 if module has its own models directory (core/modules/xxx)
		//							'css' => array('/buttonstyledocuments/css/buttonstyledocuments.css.php'),	// Set this to relative path of css file if module has its own css file
		//							'js' => array('/buttonstyledocuments/js/buttonstyledocuments.js'),		  // Set this to relative path of js file if module must load a js on all pages
		//							'hooks' => array('hookcontext1','hookcontext2')  	// Set here all hooks context managed by module
		//							'dir' => array('output' => 'othermodulename'),	  // To force the default directories names
		//							'workflow' => array('WORKFLOW_MODULE1_YOURACTIONTYPE_MODULE2'=>array('enabled'=>'! empty($conf->module1->enabled) && ! empty($conf->module2->enabled)', 'picto'=>'yourpicto@buttonstyledocuments')) // Set here all workflow context managed by module
		//						);
		$this->module_parts = array(
			'triggers' => 0,
			//'globalcard', 
			'hooks' => array('globalcard'),
			// Set this to relative path of css file if module has its own css file
			'css' => array('/buttonstyledocuments/css/buttonstyledocuments.css.php')
		);
		//$hookmanager->initHooks(array('productpricecard', 'globalcard'));
		// Data directories to create when module is enabled.
		// Example: this->dirs = array("/buttonstyledocuments/temp");
		$this->dirs = array();

		// Config pages. Put here list of php page, stored into buttonstyledocuments/admin directory, to use to setup module.
		$this->config_page_url = array("setup.php@buttonstyledocuments");

		// Dependencies
		$this->hidden = false;			// A condition to hide module
		$this->depends = array();		// List of modules id that must be enabled if this module is enabled
		$this->requiredby = array();	// List of modules id to disable if this one is disabled
		$this->conflictwith = array();	// List of modules id this module is in conflict with
		$this->phpmin = array(5,0);					// Minimum version of PHP required by module
		$this->need_dolibarr_version = array(6,0);	// Minimum version of Dolibarr required by module
		$this->langfiles = array("buttonstyledocuments@buttonstyledocuments");

		// Constants
		// List of particular constants to add when module is enabled (key, 'chaine', value, desc, visible, 'current' or 'allentities', deleteonunactive)
		// Example: $this->const=array(0=>array('MYMODULE_MYNEWCONST1','chaine','myvalue','This is a constant to add',1),
		//							 1=>array('MYMODULE_MYNEWCONST2','chaine','myvalue','This is another constant to add',0, 'current', 1)
		// );
		$this->const = array();

		// Dictionaries
		if (! isset($conf->buttonstyledocuments->enabled)) {
			$conf->buttonstyledocuments=new stdClass();
			$conf->buttonstyledocuments->enabled=0;
		}
		$this->dictionaries=array();
		// Boxes
		// Add here list of php file(s) stored in core/boxes that contains class to show a box.
		$this->boxes = array();			// List of boxes
		// Permissions
		// Permissions provided by this module
        	$this->rights = array();
		// Main menu entries
		$this->menu = array();			// List of menus to add
		$r=0;
	}

	/**
	 *		Function called when module is enabled.
	 *		The init function add constants, boxes, permissions and menus (defined in constructor) into Dolibarr database.
	 *		It also creates data directories
	 *
   *	  @param	  string	$options	Options when enabling module ('', 'noboxes')
	 *	  @return	 int			 	1 if OK, 0 if KO
	 */
	public function init($options='')
	{

		global $conf, $langs;

		$result=$this->_load_tables('/buttonstyledocuments/sql/');
		if ($result < 0) 
		{
			return -1; // Do not activate module if error 'not allowed' returned when loading module SQL queries (the _load_table run sql with run_sql with the error allowed parameter set to 'default')
		}
		
		$sql = array(
		);

		return $this->_init($sql, $options);
	}

	/**
	 *		Function called when module is disabled.
	 *	  Remove from database constants, boxes and permissions from Dolibarr database.
	 *		Data directories are not deleted
	 *
   *	  @param	  string	$options	Options when enabling module ('', 'noboxes')
	 *	  @return	 int			 	1 if OK, 0 if KO
	 */
	public function remove($options='')
	{
		$sql = array();

		return $this->_remove($sql, $options);
	}
}