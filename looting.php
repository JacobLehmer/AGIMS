<?php
#This screen shows containers
session_start();
include "standardHeader.php";
#read the inventories file, show links to all inventories that are visible to current user
#do not show the current current user

$inventories =  json_decode(file_get_contents($_SESSION['defaultCampaignDirectory']."/inventories.json"));
?>

	<div class="gridDisplayRow">
		<form action="/character.php">
		<input type="submit" value="Back To Inventory"></input>
		<input type="hidden" name="name" value="<?php echo $_SESSION['currentCharacter']->name ?>"></input>
		</form>
	</div>

<h2>Available Lootable Containers</h2>

<div class="gridDisplay">



	<div class="gridDisplayRow mainSection">
	
	<?php

	foreach($inventories  as $inventory){
		if($inventory->visibility == "all")
		{
			#perhaps the inventory should be a session variable instead of a part of the request document
		?>
		<form action = "/inventorySwap.php" method="get">
		<input class="gridDisplayRowItem" type="hidden" name="lootedInventory" value="<?php echo $inventory->name?>"></input>
		<input class="gridDisplayRowItem" type="submit" value="<?php echo $inventory->displayName ?>"></input>
		</form>	
	<?php
		}
	}

	?>

	
	</div>
</div>
<script>


</script>