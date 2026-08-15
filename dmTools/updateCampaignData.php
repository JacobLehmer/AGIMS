<?php

include $_SERVER['DOCUMENT_ROOT']."/DIMMSConfig.php";

$campaignJson = $_REQUEST['campaignFile'];
$campaignObjectComplete = json_decode($campaignJson);
$campaignObjectReduced = json_decode($campaignJson);

#this needs to take the DDIMSDirectory and then create the structure that is listed

foreach($campaignObjectReduced as $Campaign)
{
	unset($Campaign->characters);
}

file_put_contents($DIMMSLocation.'/campaigns/campaigns.json', json_encode($campaignObjectReduced,JSON_PRETTY_PRINT));

foreach($campaignObjectComplete as $Campaign)
{
	file_put_contents($DIMMSLocation.'/campaigns/'.$Campaign->directory.'/characters.json', json_encode($Campaign->characters,JSON_PRETTY_PRINT));
	foreach($Campaign->characters as $character )
	{
		$filePath = $DIMMSLocation.'/campaigns/'.$Campaign->directory."/".$character->inventory;
		if(!file_exists($filePath))
		{
			$parentDirectory = dirname($filePath);
			if(!is_dir($parentDirectory))
			{
				mkdir($parentDirectory,0777,true);
			}
			
			$characterLiteral = array(
				"name"=> $character->name." Inventory",
				"type"=> "character",
				"capacity"=> 100,
				"items"=>array (
				)
			);
			file_put_contents($filePath, json_encode($characterLiteral,JSON_PRETTY_PRINT));
			
			$inventoryEntryLiteral = array("type"=>"character", "name"=>$character->inventoryName,"path"=>$character->inventory,"visibility"=>"character");
			
			$inventoriesFile = json_decode(file_get_contents($DIMMSLocation.'/campaigns/'.$Campaign->directory."/inventories.json"));
			array_push($inventoriesFile,$inventoryEntryLiteral);
			file_put_contents($DIMMSLocation.'/campaigns/'.$Campaign->directory."/inventories.json", json_encode($inventoriesFile,JSON_PRETTY_PRINT));	
		}
	}
}

echo "OK";

?>