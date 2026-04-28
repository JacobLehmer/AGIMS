<?php
session_start();

$inventories =  json_decode(file_get_contents($_SESSION['defaultCampaignDirectory']."/inventories.json"));

foreach($inventories  as $inventory){
	if($inventory->name == $_REQUEST['inventory'])
	{
		if($inventory->visibility == 'all')
		{
			$inventory->visibility = 'none';
		}
		else if($inventory->visibility == 'none')
		{
			$inventory->visibility = 'all';
		}
	}
}

file_put_contents($_SESSION['defaultCampaignDirectory']."/inventories.json", json_encode($inventories,JSON_PRETTY_PRINT));

?>