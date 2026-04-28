<?php
session_start();

include '../DIMMSConfig.php';
$newInventory = json_decode($_REQUEST['newInventory']);
$campaigns = json_decode(file_get_contents($DIMMSLocation.'/campaigns/campaigns.json'));
foreach($campaigns as $campaign)
{
	if($campaign->visible == 'default')
	{
		$inventoriesDir = $DIMMSLocation.'/campaigns/'.$campaign->directory;
		break;
	}
}



$inventoriesFile = $inventoriesDir.'/inventories.json';
$currentInventories = json_decode(file_get_contents($inventoriesFile));
$startingName = $newInventory->name;
$numberOfAttempts = 0;
$nameValidity = false;

while(!$nameValidity)
{
	$nameValidity = true;
	foreach ($currentInventories as $currentInventory) {
		if($currentInventory->name == $newInventory->name)
		{
			$nameValidity = false;
			break;
		}		
	}

	if(!$nameValidity)
	{
		$newInventory->name = $startingName.$numberOfAttempts;
		$numberOfAttempts +=1;
	}
}

$inventoryEntry = new stdClass();
$inventoryEntry->type = $newInventory->type;
$inventoryEntry->name = $newInventory->name;
$inventoryEntry->displayName = $startingName;
$inventoryEntry->path = $inventoryEntry->name.'.json';
$inventoryEntry->visibility = 'all';

array_push($currentInventories,$inventoryEntry);
file_put_contents($inventoriesDir.'/'.$inventoryEntry->path, json_encode($newInventory,JSON_PRETTY_PRINT));
file_put_contents($inventoriesFile, json_encode($currentInventories,JSON_PRETTY_PRINT));

?>