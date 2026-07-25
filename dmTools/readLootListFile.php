<?php
session_start();
include '../DIMMSConfig.php';
$lootListDir = $DIMMSLocation.'/lootLists';
$searchedList = $_REQUEST['lootList'];
//scan through all the directories

function scanLootListDirForLootList($dir,$name)
{	
	global $searchedList;

	if ($dh = opendir($dir)){
    while (($file = readdir($dh)) !== false){
		if($file === '.' || $file === '..')
		{
			continue;
		}
		if(is_dir($dir.'/'.$file))
		{
			scanLootListDirForLootList($dir.'/'.$file,$file);
		}
		else
		{
			$lootListJson = json_decode(file_get_contents($dir.'/'.$file));	

			foreach($lootListJson  as $lootList){
				if($lootList->name === $searchedList)
				{
					echo json_encode($lootList);
					closedir($dh);
					die();
				}
			}
		}
		
  }
  closedir($dh);

}
}

if (is_dir($lootListDir)){
	scanLootListDirForLootList($lootListDir,'Loot Lists');
}
else
{
	echo 'LOOT LIST DIRECTORY NOT A DIRECTORY';
}

echo 'LOOT LIST NOT FOUND';


?>