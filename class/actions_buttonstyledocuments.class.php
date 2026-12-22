<?php
/* Copyright (C) 2016-2019 Garcia MICHEL <garcia@soamichel.fr>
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
require_once DOL_DOCUMENT_ROOT.'/core/class/commonhookactions.class.php';

class Actionsbuttonstyledocuments  extends CommonHookActions
{
	//protected $db;

	/**
	 * @var DoliDB Database handler.
	 */
	public $db;

	public function __construct($db)
	{
		$this->db = $db;
	}

	public function formBuilddocOptions($parameters, &$object, &$action, $hookmanager)
	{
		global $langs, $conf;
		$context = $parameters['currentcontext'];
		/*
		this button view false
		<input 
		class="button buttongen reposition nomargintop nomarginbottom" 
		id="builddoc_generatebutton" name="builddoc_generatebutton" type="submit" value="Erzeugen Erweitert" style="background-color: rgb(255, 127, 0); color: rgb(255, 255, 255);">
		
		this too
		<input type="submit" 
		class="reposition button buttongen marginbottomonly button-save" 
		id="savelinebutton marginbottomonly" name="save" value="Speichern">
		
		this is ok
		<input type="submit" 
		class="button reposition" v
		alue="Hinzufügen" name="addline" id="addline">
		
		
		
		
		*/
		
		
		
		?>
		<!-- script buttonstyledocuments change button css -->		
		<script>
			jQuery(document).ready(function() 
			{
				jQuery(":input.button").removeClass("buttongen marginbottomonly nomargintop nomarginbottom");
				jQuery(":input.button").addClass("small");
			});					
		</script>
		<?php
	}
	
}


