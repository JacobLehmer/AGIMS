<?php
include 'DIMMSDirectory.php';
include 'standardHeader.php';
include 'dmTools/templates.php';

$inventory = json_decode(file_get_contents($_SESSION['currentCharacterInventoryFile']));

?>

<span class='headerRow'>
<form action = "/" method="get">
<input type="submit" value="Log Out"/>
</form>
<form action = "magic.php" method="get">
	<input type="submit" value="Magic Calculator"/>
</form>

<form action = "rules.php" method="get">
	<input type="submit" value="Rules"/>
</form>

<form action = "traits/traits.php" method="get">
	<input type="submit" value="Traits"/>
</form>
</span>
<h1><?php echo $_REQUEST['name'] ?> </h2>

<form action = "/looting.php" method="get">
<input type="hidden" name="campaign" value="<?php echo $_SESSION['defaultCampaignName']	?>">
<input type="hidden" name="name" value="<?php echo $_REQUEST['name']?>">
<input type="submit" value="Looting!"/>
</form>

<h2>Inventory</h2>
<ul class="listTop">
<?php
$OverallWeight = 0;
foreach($inventory->items  as $item){
		$count = 1;
	if(property_exists($item,"count"))
	{
		$count = $item->count;
	}
	$OverallWeight += $item->weight*$count;
	?>
	<li><span class="listCaret objectName" onclick="toggleCaret(this);"><?php echo $item->name ?></span>
		<ul class="nestedList">
			<li class="standardBackground listItemContent someSpace"><span >Name: <?php echo $item->name ?></span></li>
			<li class="standardBackground listItemContent someSpace"><span>Weight: <?php echo $item->weight ?></span></li>
			<li class="standardBackground listItemContent someSpace"><span >Description:</span><p ><?php echo $item->description ?></p></li>
			<?php 
				if($count > 1)
				{?>
					<li  class="standardBackground listItemContent someSpace"><span>Count: <?php echo $count ?></span></li>
					<?php
				}
			?>
		</ul>
	</li>
	<?php
}
?>
</ol>
<h3><?php echo $OverallWeight." Of ".$inventory->capacity." Lbs" ?></h3>
