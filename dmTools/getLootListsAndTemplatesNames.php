<?php
	
include '../DIMMSConfig.php';
$lootListDir = $DIMMSLocation.'/lootLists';
$templateDir = $DIMMSLocation.'/itemTemplates';

	
function returnNames($dir,$name)
{
	echo '<p style="font-weight: bold;">'.$dir.'</p>';

	if ($dh = opendir($dir)){
    while (($file = readdir($dh)) !== false){
		if($file === '.' || $file === '..')
		{
			continue;
		}

		if(is_dir($dir.'/'.$file))
		{
			returnNames($dir.'/'.$file,$file);
		}
		else
		{
			echo'<p style="font-style: italic;">'.$file.'</p>';

			$lootListJson = json_decode(file_get_contents($dir.'/'.$file));	

			foreach($lootListJson  as $lootList){
				echo '<p>'.$lootList->name.'</p>';
			}
		}
		
	  }
	  closedir($dh);

	}
}
	
function getLootListsNames()
{
	echo '<h3>Loot Lists</h3>';
	global $lootListDir;
	if (is_dir($lootListDir)){
		
		returnNames($lootListDir,'Loot Lists');
	}
	else
	{
		echo 'LOOT LIST DIRECTORY NOT A DIRECTORY';
	}

}

function getTemplateNames()
{
	echo '<h3>Templates</h3>';
		global $templateDir;

	if (is_dir($templateDir)){
		returnNames($templateDir,'');
	}
	else
	{
		echo 'TEMPLATE DIRECTORY NOT A DIRECTORY';
	}
}

	
?>