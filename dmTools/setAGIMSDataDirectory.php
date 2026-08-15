<?php


$campaignBlank = array(array('name'=>'newCampaign','visible'=>'none','directory'=>'newCampaign'));
$inventoriesBlank = array();
$charactersBlank = array();

include $_SERVER['DOCUMENT_ROOT']."/DIMMSConfig.php";

$agimsDirectory = $_REQUEST['AGIMSDirectory'];
$process = $_REQUEST['process'];

file_put_contents($_SERVER['DOCUMENT_ROOT']."/DIMMSConfig.php",'<?php $DIMMSLocation = "'.$agimsDirectory.'"; ?>');

if($process=="createAndSet")
{
	//Make the nice system to create a blank location
	//need to create the three directories with the new campeign name
	mkdir($agimsDirectory);
	mkdir($agimsDirectory."/campaigns");
	mkdir($agimsDirectory."/campaigns/newCampaign");
	file_put_contents($agimsDirectory."/campaigns/campaigns.json",json_encode($campaignBlank,JSON_PRETTY_PRINT));
	file_put_contents($agimsDirectory."/campaigns/newCampaign/inventories.json",json_encode($inventoriesBlank, JSON_PRETTY_PRINT));
	file_put_contents($agimsDirectory."/campaigns/newCampaign/characters.json",json_encode($charactersBlank,JSON_PRETTY_PRINT));
	mkdir($agimsDirectory."/itemTemplates");
	mkdir($agimsDirectory."/lootLists");
}

echo "OK";
?>