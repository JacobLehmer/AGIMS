<?php
#need to retrieve all inventories
#need all inventories to have a little hide button
#clicking on inventory opens it up
session_start();

include 'DIMMSConfig.php';
include 'standardHeader.php';
include 'dmTools/templates.php';

$campaigns = json_decode(file_get_contents($DIMMSLocation."/campaigns/campaigns.json"));

foreach($campaigns as $campaign){
	if( $campaign->visible == "default")
	{
		$_SESSION['defaultCampaignName']= $campaign->name;
		$_SESSION['defaultCampaignDirectory'] = $DIMMSLocation."/campaigns/".$campaign->directory;
		break;
	}
}

$inventories =  json_decode(file_get_contents($_SESSION['defaultCampaignDirectory']."/inventories.json"));


?>
<div class="topJustify gridDisplayRow ">
<button onclick="document.location='dmTools/campaignConfiguration.php'">Campaign Setup</button>
<button onclick="document.location='/onBoardReference.php'">On Board Reference</button>
</div>

<div class="topJustify gridDisplayRow ">

<div class="mainSection ">
<h2>Current Inventories</h2>
<?php

foreach($inventories  as $inventory){
	
		#perhaps the inventory should be a session variable instead of a part of the request document
	?>
	<div class="dmInventoryOption">
		<h3><?php echo $inventory->name ?></h3>
		<p>Visibility:<?php echo $inventory->visibility ?></p>
		<button onclick='toggleInventoryVisibility("<?php echo $inventory->name?>")'>Hide/Show</button>
		
		<form action = "./dmTools/editInventory.php" method="post">
			<input type="hidden" name="inventory" value="<?php echo $inventory->name?>">
			<input type="submit" value="Edit">
		</form>
		<?php
		if($inventory->type != 'character')
		{
			?>
			<button onclick='deleteInventory("<?php echo $inventory->name?>")'>Delete</button>
			<?php
		}
		?>
	</div>
	<?php
}
?>
</div>

<div class="mainSection ">
<h2>Add Inventories</h2>
Create an inventory, from items or loot lists and add it to available inventories
<?php include './dmTools/createInventory.php' ?>
</div>

<div class="mainSection ">
<h2>Manage Loot Lists</h2>
Modifies loot lists
<?php include './dmTools/provideLootListListing.php'?>

</div>

<div class="mainSection ">
<h2>Manage Item Templates</h2>
Modifies item templates
<?php include './dmTools/provideItemTemplateListing.php'?>
</div>

</div>
<script>

function deleteInventory(inventoryName)
{
	const ajaxRequest = new XMLHttpRequest();
	ajaxRequest.open("POST","/dmTools/deleteInventory.php");
	ajaxRequest.onloadend = handleAjaxReturn;
	ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	
	ajaxRequest.send("inventory="+inventoryName);
}

function handleAjaxReturn()
{
	location.reload();
}

function toggleInventoryVisibility(inventoryName)
{
	const ajaxRequest = new XMLHttpRequest();
	ajaxRequest.open("POST","/dmTools/toggleInventoryVisibile.php");
	ajaxRequest.onloadend = handleAjaxReturn;
	ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	
	ajaxRequest.send("inventory="+inventoryName);
}

</script>

