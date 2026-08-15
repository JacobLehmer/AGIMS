<?php
include 'DIMMSConfig.php';

session_start();

?>

<html>
<head>
  <title>Dungeons and Dragons Inventory Management System</title>
  <link rel="icon" type="image/x-icon" href="/DDIMSIcon.ico">
</head>
<body>

<?php

$campaigns = json_decode(file_get_contents($DIMMSLocation."/campaigns/campaigns.json"));

foreach($campaigns as $campaign){
	if( $campaign->visible == "default")
	{
		$_SESSION['defaultCampaignName']= $campaign->name;
		$_SESSION['defaultCampaignDirectory'] = $DIMMSLocation."/campaigns/".$campaign->directory;
		break;
	}
}

if(is_dir($_SESSION['defaultCampaignDirectory']))
{
	header("Location: CharacterSelection.php");
	exit();
}
else
{
	?><button onclick="document.location='dmScreen.php'">Game Master Screen</button><?php
	echo "No campaign for today please have the DM default a campaign";
}

?>

</body>