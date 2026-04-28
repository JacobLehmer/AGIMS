<?php
session_start();

include '../DIMMSConfig.php';
$inventoryName = $_REQUEST['inventory'];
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

$anythingHappen = false;

foreach ($currentInventories as $index => $currentInventory) {
	if($currentInventory->name == $inventoryName)
	{
		unlink($inventoriesDir.'/'.$currentInventory->path);
		array_splice($currentInventories,$index,1);
		$anythingHappen = true;
	}		
}

if($anythingHappen)
{
	file_put_contents($inventoriesFile, json_encode($currentInventories,JSON_PRETTY_PRINT));
}
?>