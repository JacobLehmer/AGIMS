<?php
include 'DIMMSConfig.php';

session_start();
#need to not do this if these varaibles are already set, but that is a future problem

$campaigns = json_decode(file_get_contents($DIMMSLocation."/campaigns/campaigns.json"));

if(!isset($_SESSION['currentCharacter']))
{
	foreach($campaigns as $campaign){
		if( $campaign->name == $_REQUEST['campaign'])
		{
			$_SESSION['defaultCampaignName']= $campaign->name;
			$_SESSION['defaultCampaignDirectory'] = $DIMMSLocation."/campaigns/".$campaign->directory;
			$characters = json_decode(file_get_contents($_SESSION['defaultCampaignDirectory']."/characters.json"));

			foreach($characters  as $character){
				if($character->name == $_REQUEST['name'])
				{
					$_SESSION['currentCharacter'] = $character;
					$_SESSION['currentCharacterInventoryFile'] = $_SESSION['defaultCampaignDirectory']."/".$character->inventory;
					break;
				}
				
			}
			break;
		}
	}
}

?>