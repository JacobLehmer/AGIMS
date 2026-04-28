<?php
#This will show two containers
	# containers will be verified as to their location (reference to campeign)
	# Swapping will be performed via a list of items sent via ajax
	# Both the js frontend will verify that the list can be formed and the PHP will verify that the list is good
	# Ajax will return sucess or return the list of items that cannot be swapped only after saving both inventory files
	
session_start();
include "standardHeader.php";


#need to make an auto reject if this page is reached through means other than the buttons

$inventories =  json_decode(file_get_contents($_SESSION['defaultCampaignDirectory']."/inventories.json"));
$inventoryDisplayName = "";
$inventoryName = "";
foreach($inventories  as $inventory){
	if($inventory->name == $_REQUEST['lootedInventory'])
	{
		if($inventory->visibility == 'none') break;
		$inventoryDisplayName = $inventory->displayName;
		$inventoryName = $inventory->name;
		$foundInventory = json_decode(file_get_contents($_SESSION['defaultCampaignDirectory']."/".$inventory->path));
		break;
	}
}

if(!isset($foundInventory))
{
	?>
	<script>
	alert("The lootable inventory cannot be found, or is not visible to you");
	</script>
	<?php
	header("Location: looting.php");
}

$startedInventory = json_decode(file_get_contents($_SESSION['defaultCampaignDirectory']."/".$_SESSION['currentCharacter']->inventory));

#loop through all the elements in the inventory
#assign onclick for each list
#onlick will load it over to the other list if it has weight it will add to transfer element list
#add submit button that will send an ajax request to the actual component that updates the list, with the lists and containers via post
?>

<form action = "/looting.php" method="get">
	<input type="hidden" name="campaign" value="<?php echo $_SESSION['defaultCampaignName']	?>">
	<input type="hidden" name="name" value="<?php echo $_SESSION['currentCharacter']->name?>">
	<input type="submit" value="Back To Looting"/>
</form>

<h2 ><?php echo $_SESSION['currentCharacter']->name ?></h2>
<ul id="leftInventory">
<?php
$leftWeight = 0;
foreach($startedInventory->items  as $item){
	
	$count = 1;
	if(property_exists($item,"count"))
	{
		$count = $item->count;
	}
	$leftWeight += $item->weight*$count;
	?>
	<li onclick="swapLeftToRight(this)" >
		<ul class="itemListingHtml standardBackground someSpace">
			<li class=" listItemContent someSpace"><Span class="standardBackground someSpace">Name</Span><span class="name standardBackground someSpace"><?php echo $item->name ?></span></li>
			<li class=" listItemContent someSpace"><Span class="standardBackground someSpace">Weight</Span><span class="weight standardBackground someSpace"><?php echo $item->weight ?></span></li>
			<li class=" listItemContent someSpace"><Span class="standardBackground someSpace">Description</Span><span class="description standardBackground someSpace"><?php echo $item->description ?></span></li>
			<?php 
				if($count > 1)
				{?>
					<li class="popup listItemContent someSpace"><Span class="standardBackground someSpace">Count</Span><span class="count standardBackground someSpace"><?php echo $count ?></span>
					<span class="popuptext">
						<input type="number" class="countSelector" min="1" max="<?php echo $count ?>" value="0"></input>
						<input type="submit" class="confirmationButton" onclick="confirmAmount(this)" value="Confirm"></input>
						<input type="submit" onclick="cancelMultiTransfer(this)" value="Cancel"></input>
					</span>
					</li>
					<?php
				}
			?>
		</ul>
	</li>
	<?php
}
?>
</ul>
<h3 id="leftInventoryWeight"><?php echo $leftWeight." Of ".$startedInventory->capacity." Lbs" ?></h3>

<br>
<br>

<h2><?php echo $inventoryDisplayName ?></h2>
<ul id="rightInventory">
<?php
$rightWeight = 0;
foreach($foundInventory->items  as $item){
		$count = 1;
	if(property_exists($item,"count"))
	{
		$count = $item->count;
	}
	$rightWeight += $item->weight*$count;
	?>
	<li onclick="swapRightToLeft(this)">
		<ul class="itemListingHtml standardBackground someSpace">
			<li class=" listItemContent someSpace"><Span class="standardBackground someSpace">Name</Span><span class="name standardBackground someSpace"><?php echo $item->name ?></span></li>
			<li class=" listItemContent someSpace"><Span class="standardBackground someSpace">Weight</Span><span class="weight standardBackground someSpace"><?php echo $item->weight ?></span></li>
			<li class=" listItemContent someSpace"><Span class="standardBackground someSpace">Description</Span><span class="description standardBackground someSpace"><?php echo $item->description ?></span></li>
			<?php 
			if($count > 1)
			{?>
				<li class="popup  listItemContent someSpace" ><Span class="standardBackground someSpace">Count</Span><span class="count  standardBackground someSpace"><?php echo $count ?></span>
					<span class="popuptext">
						<input type="number" class="countSelector" min="1" max="<?php echo $count ?>" value="0"></input>
						<input type="submit" class="confirmationButton" onclick="confirmAmount(this)" value="Confirm"></input>
						<input type="submit" onclick="cancelMultiTransfer(this)" value="Cancel"></input>
					</span>
				</li>
				<?php
			}
			?>
		</ul>
	</li>
	<?php
}
?>
</ul>
<h3 id="rightInventoryWeight"><?php echo $rightWeight." Of ".$foundInventory->capacity." Lbs" ?></h3>

<button onclick="submitInventoryList()">Confirm</button>

<template id="countSpanTemplate">
	<li class="popup"><Span>Count</Span><span class="count">NaN</span>
					<span class="popuptext">
						<input type="number" class="countSelector" min="1" max="" value="0"></input>
						<input type="submit" class="confirmationButton" onclick="confirmAmount(this)" value="Confirm"></input>
						<input type="submit" onclick="cancelMultiTransfer(this)" value="Cancel"></input>
					</span>
				</li>
</template>

<!--
<div class="popup" onclick="myFunction()">jellp

	<span id="amountTransferPopup" class="popuptext">Here is popup text</span>

</div>
-->

<script>

var leftInventoryName = "<?php echo $_SESSION['currentCharacter']->inventoryName ?>";
var leftInventoryWeight = { weight:<?php echo $leftWeight ?>};
var leftInventoryCapacity ={ weight: <?php echo $startedInventory->capacity ?>};
var transferLeftToRight = [];
var transferRightToLeft = [];


var rightInventoryName = "<?php echo $inventoryName ?>";
var rightInventoryWeight = {weight: <?php echo $rightWeight ?>};
var rightInventoryCapacity = {weight:<?php echo $foundInventory->capacity ?>};


function updateWeights()
{
	document.getElementById("rightInventoryWeight").textContent = rightInventoryWeight.weight+ " Of " + rightInventoryCapacity.weight + " Lbs";
	document.getElementById("leftInventoryWeight").textContent = leftInventoryWeight.weight+ " Of " + leftInventoryCapacity.weight + " Lbs";

}

function confirmAmount(buttonElement)
{
	var dataInput = buttonElement.parentElement.getElementsByClassName('countSelector')[0];
	if(Number.parseInt(dataInput.value) < Number.parseInt(dataInput.min)) dataInput.value = dataInput.min;
	if(Number.parseInt(dataInput.value) > Number.parseInt(dataInput.max))
	{
		dataInput.value = dataInput.max;
	}
	
	buttonElement.setAttribute('data-confirm','true');
	cancelMultiTransfer(buttonElement);
}

function cancelMultiTransfer(buttonElement)
{
	buttonElement.parentElement.classList.remove("show");
}

function performMultiObjects(listItem)
{
	if(listItem.querySelector('.count') == null) return true;		
	let popupText = listItem.getElementsByClassName('popuptext')[0];
	let dataInput = listItem.getElementsByClassName('countSelector')[0];
	if(!(popupText.classList.contains("show")) && dataInput.value == 0)
	{
		listItem.getElementsByClassName('popuptext')[0].classList.add("show");
		dataInput.max = Number.parseInt(listItem.querySelector('.count').textContent);
		dataInput.value = dataInput.min;
	}
	else if(dataInput.value > 0 && !(popupText.classList.contains("show")))
	{
		dataInput.value = 0;
	}
	return false;
}

function swapLeftToRight(listItem)
{
	let confirmationButton = listItem.getElementsByClassName('confirmationButton')[0];
	if(confirmationButton ==null || confirmationButton.getAttribute('data-confirm') == 'true' || performMultiObjects(listItem))
	{	
		let amountToSwap = 1;
		
		if(confirmationButton != null)
		{
			confirmationButton.setAttribute('data-confirm','false');
			amountToSwap = listItem.getElementsByClassName('countSelector')[0].value;
			listItem.querySelector('.countSelector').value = 0;
		}
		
		swapGeneral("add",listItem,rightInventoryWeight,rightInventoryCapacity,leftInventoryWeight,leftInventoryCapacity,transferLeftToRight,
		document.getElementById("leftInventory"),document.getElementById("rightInventory"),amountToSwap);
	}
}

function swapRightToLeft(listItem)
{
	let confirmationButton = listItem.getElementsByClassName('confirmationButton')[0];
	if(confirmationButton ==null || confirmationButton.getAttribute('data-confirm') == 'true' || performMultiObjects(listItem))
	{	
		let amountToSwap = 1;
		
		if(confirmationButton != null)
		{
			confirmationButton.setAttribute('data-confirm','false');
			amountToSwap = listItem.getElementsByClassName('countSelector')[0].value;
			listItem.querySelector('.countSelector').value = 0;
		}
		
		swapGeneral("add",listItem,leftInventoryWeight,leftInventoryCapacity,rightInventoryWeight,rightInventoryCapacity,transferRightToLeft,
		document.getElementById("rightInventory"),document.getElementById("leftInventory"),amountToSwap);
	}
}

function swapGeneralCountCheck(addToList,listItem,InventoryToWeight,InventoryToCapacity, InventoryFromWeight, InventoryFromCapacity, transferList,fromInventoryHTML,toInventoryHTML)
{
	let confirmationButton = listItem.getElementsByClassName('confirmationButton')[0];
	if(confirmationButton ==null || confirmationButton.getAttribute('data-confirm') == 'true' || performMultiObjects(listItem))
	{	
		let amountToSwap = 1;
		
		if(confirmationButton != null)
		{
			confirmationButton.setAttribute('data-confirm','false');
			amountToSwap = listItem.getElementsByClassName('countSelector')[0].value;
			listItem.querySelector('.countSelector').value = 0;
		}
		
		swapGeneral(addToList,listItem,InventoryToWeight,InventoryToCapacity,InventoryFromWeight,InventoryFromCapacity,transferList,
		fromInventoryHTML,toInventoryHTML,amountToSwap);
	}
}

function swapGeneral(addToList,listItem,InventoryToWeight,InventoryToCapacity, InventoryFromWeight, InventoryFromCapacity, transferList,fromInventoryHTML,toInventoryHTML,countToTransfer)
{

	let transferObject = {
		name: listItem.querySelector('.name').textContent,
		weight: listItem.querySelector('.weight').textContent,
		description: listItem.querySelector('.description').textContent,
		count : countToTransfer
	}

	if((Number.parseFloat(InventoryToWeight.weight) + Number.parseFloat(transferObject.weight)*Number.parseFloat(transferObject.count)) > Number.parseFloat(InventoryToCapacity.weight))
	{
		//needs to be something other than alert, but eventually
		alert("Inventory Full");
		return;
	}

	if(addToList == "add")
	{
		transferList.push(transferObject);
	}
	else
	{
		const index = findItem(transferList,transferObject);
		if(index > -1)
		{
			transferList.splice(index,1);
		}
	}
	if(listItem.querySelector('.count') == null ||listItem.querySelector('.count').textContent == '1')
	{
		fromInventoryHTML.removeChild(listItem);
	}
	else
	{
		let currentItemCount = Number.parseInt(listItem.querySelector('.count').textContent)-countToTransfer;
		let newlistItem = listItem.cloneNode(true);
		if(currentItemCount == 1)
		{
			let listItemContainingSpan = listItem.querySelector('.count').parentElement;
			//console.log(listItemContainingSpan);
			listItemContainingSpan.parentElement.removeChild(listItemContainingSpan);
		}
		else if(currentItemCount <= 0)
		{
			fromInventoryHTML.removeChild(listItem);
		}
		else
		{
			listItem.querySelector('.count').textContent = currentItemCount;
			
		}
		
		if(countToTransfer > 1)
		{
			newlistItem.querySelector('.count').textContent = countToTransfer;
			newlistItem.querySelector('.countSelector').value = 0;
		}
		else
		{
			let listItemContainingSpan = newlistItem.querySelector('.count').parentElement;
			listItemContainingSpan.parentElement.removeChild(listItemContainingSpan);
		}
		//if(listItem.querySelector('.count').textContent == '0')
		//{
		//	fromInventoryHTML.removeChild(listItem);
		//}
		
		listItem = newlistItem;
	}

	if(addToList == "add")
	{
		listItem.onclick = function(){swapGeneralCountCheck("remove",listItem,InventoryFromWeight,InventoryFromCapacity,InventoryToWeight,InventoryToCapacity,transferList,toInventoryHTML,fromInventoryHTML);};
		listItem.classList.add("transferring");
	}
	else 
	{
		listItem.onclick = function(){swapGeneralCountCheck("add",listItem,InventoryFromWeight,InventoryFromCapacity,InventoryToWeight,InventoryToCapacity,transferList,toInventoryHTML,fromInventoryHTML);};
		listItem.classList.remove("transferring");
	}

	//this needs to handle differing amounts
	InventoryToWeight.weight += Number.parseFloat(transferObject.weight)*transferObject.count;
	InventoryFromWeight.weight -= Number.parseFloat(transferObject.weight)*transferObject.count;


	addItemToHtml(toInventoryHTML,listItem, countToTransfer);
	//only adds if an element does not already exist
	//increments count of existing element if does
	
	updateWeights();
}

function addItemToHtml(toAddToHTML, itemToAdd, countToAdd)
{
	let listItems = toAddToHTML.children;
	for(const listItem of listItems)
	{
		if(findItemInHTML(listItem,itemToAdd))
		{	
			if(listItem.querySelector('.count') == null)
			{
				
				listItem.getElementsByClassName("itemListingHtml ")[0].append(document.importNode(countSpanTemplate.content,true));
				listItem.querySelector('.count').textContent = 1+Number.parseInt(countToAdd);
				listItem.querySelector('.countSelector').max = 1+Number.parseInt(countToAdd);
				listItem.querySelector('.countSelector').value = 0;
			}
			else
			{
				listItem.querySelector('.count').textContent = Number.parseInt(listItem.querySelector('.count').textContent)+ Number.parseInt(countToAdd);
			}
			return;
		}
	}
	toAddToHTML.append(itemToAdd);
}

function findItemInHTML(listItems,searchedItem)
{
	let searchedItemName = searchedItem.getElementsByClassName("name")[0].textContent;
	let searchedItemDescription = searchedItem.getElementsByClassName("description")[0].textContent;
	let searchedItemWeight = searchedItem.getElementsByClassName("weight")[0].textContent;

	
	let itemName =  listItems.getElementsByClassName("name")[0].textContent;
	let itemDescription = listItems.getElementsByClassName("description")[0].textContent;
	let itemWeight = listItems.getElementsByClassName("weight")[0].textContent;
	
	
	
	if(itemName == searchedItemName && itemDescription == searchedItemDescription && itemWeight == searchedItemWeight)
	{
		if(searchedItem.classList.contains("transferring") && listItems.classList.contains("transferring"))
		{
			return true;
		}
		if(!searchedItem.classList.contains("transferring") && !listItems.classList.contains("transferring"))
		{
			return true;
		}
	}
	return false;
}

function findItem(array,item)
{
	for(let i =0;i< array.length;i++)
	{
		if(array[i].name == item.name)
		{
			if(array[i].weight == item.weight)
			{
				if(array[i].description == item.description)
				{
					return i;
				}
			}
		}
	}
}

function handleAjaxReturn()
{
	location.reload();
}

function submitInventoryList()
{
	const ajaxRequest = new XMLHttpRequest();
	ajaxRequest.open("POST","/itemTransferBackend.php");
	ajaxRequest.onloadend = handleAjaxReturn;
	ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	
	ajaxRequest.send("leftToRightList="+JSON.stringify(transferLeftToRight)+"&rightToLeftList="+JSON.stringify(transferRightToLeft)+"&leftContainer="+leftInventoryName + "&rightContainer=" + rightInventoryName );//JSON.stringify(transferRightToLeft));
}


</script>

