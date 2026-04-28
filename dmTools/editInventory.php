<?php

session_start();
include "../standardHeader.php";
include "templates.php";
include "getLootListsAndTemplatesNames.php";
//include "/styles/medevalNotebook_Responsive.php";

$inventories =  json_decode(file_get_contents($_SESSION['defaultCampaignDirectory']."/inventories.json"));
$currentInventory;
$currentInventoryPath;
foreach($inventories  as $inventory){
	if($inventory->name == $_REQUEST['inventory'])
	{
		$currentInventoryPath = $_SESSION['defaultCampaignDirectory']."/".$inventory->path;
		$currentInventory = json_decode(file_get_contents($_SESSION['defaultCampaignDirectory']."/".$inventory->path));
	}
}


?>
<form action = "/dmScreen.php" method="get">
<input type="submit" value="Back to DM Screen"/>
</form>

<div class='lootListsAndTemplatesDisplay'>
	<div class='lootListsDisplay'>
	<?php
		getLootListsNames();
	?>
	</div>
	<div class='templateDisplay'>
	<?php
		getTemplateNames();
	?>
	</div>
</div>

<h2><?php echo $_REQUEST['inventory'] ?></h2>
<ul class="listTop">
<?php
//need to iterate across all items and create a list
$OverallWeight = 0;
foreach($currentInventory->items  as $item){
	$count = 1;
	if(property_exists($item,"count"))
	{
		$count = $item->count;
	}
	$OverallWeight += $item->weight*$count;
	?>
		<li><span class="removeClickable" onclick="deleteItem(this);" ></span><span class="listCaret objectName" onclick="toggleCaret(this);"><?php echo $item->name ?></span>
			<ul class="nestedList">
			<?php
				foreach ($item as $keyinner => $valueinner) {
				
				?>
				<li class="standardBackground listItemContent"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text" value='<?php echo $keyinner ?>'/><span class="spacer" ></span> 
				<input class="inputvalue" type="text"  value='<?php echo $valueinner ?>' ></input>
				</li>
				
				<?php
				}
				?><li class="standardBackground"><span class="addtemplateField" onclick="addTemplateField(this);"> Add Item Property</span></li><?php

				?><br><?php
			
			?>
			</ul>
	<?php
}
?>
<li id="itemAdditionButtons" class="standardBackground "><button  onclick="addTemplateJsonObject(this);"> Add Item</button>
<button  onclick="addTemplateJsonObjectTemplate(this);"> Add Template Item</button>
<button  onclick="addTemplateJsonObjectLootList(this);"> Add Loot List Items</button>
</li>


</ul>
<h3><?php echo $OverallWeight." Of "?><input id="capacityField" class="inputvalue" type="text"  value=<?php echo $currentInventory->capacity ?> </input></h3>

<button onclick=updateInventory()>update</button>
<button onclick=clearInventory()>clear</button>

<template id="requestTemplateTemplate">
	<li class="templateRequestingSpan"><span class="removeClickable" onclick="deleteItem(this);" ></span><span class="listCaret objectName" onclick="toggleCaret(this);">REQUESTING TEMPLATE ITEM</span>
		<ul>
		<li class="standardBackground listItemContent"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text" value='template'></input><span class="spacer" ></span> 
		<input class="inputvalue nameField" type="text" value='Change Name' ></input>
		</li>
		<li class="standardBackground listItemContent"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text" value='generateAmount'></input><span class="spacer" ></span> 
		<input class="inputvalue genAmountField" type="text" value='1' ></input>
		</li>
		<li class="standardBackground listItemContent"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text" value='chance'></input><span class="spacer" ></span> 
		<input class="inputvalue chanceField" type="text" value='100' ></input>
		</li>
		<li class="standardBackground"><button onclick="performTemplateRequest(this);"> Request Template Item</button></li>
		</ul>
	</li>
</template>

<template id="requestLootListTemplate">
	<li class='lootListRequestingSpan'><span class="removeClickable" onclick="deleteItem(this);" ></span><span class="listCaret objectName" onclick="toggleCaret(this);">REQUESTING LOOT LIST</span>
		<ul >
		<li class="standardBackground listItemContent"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text" value='lootList'></input><span class="spacer" ></span> 
		<input class="inputvalue nameField" type="text" value='Change Name' onchange="updateSpanName(this)"></input>
		<li class="standardBackground"><button  onclick="performLootListRequest(this);"> Request Loot List</button></li>
		</ul>
	</li>
</template>

<script>
	
	let ajaxRequestsTemplates = [];
	let ajaxRequestsLootLists = [];
	let templates = [];
	let recursiveLinkedLootLists = [];
	let lootList = {};
	
	var currentInventoryRawString = '<?php echo json_encode($currentInventory); ?>';
	var currentInventoryObject = JSON.parse(currentInventoryRawString );
	
	
	
	function updateInventory()
	{
		var oldFilename =  "<?php echo $currentInventoryPath?>";
		var itemsListing = [];
		var htmlJsonObjects = document.getElementsByClassName("nestedList");
		
		for(const nestedList of htmlJsonObjects)
		{
			let listItems = nestedList.getElementsByClassName("listItemContent");
			let jsonObj = {};
			for(const listItem of listItems)
			{
				jsonObj[listItem.getElementsByClassName("inputkey")[0].value] = listItem.getElementsByClassName("inputvalue")[0].value;
			}
			itemsListing.push(jsonObj);
		}

		currentInventoryObject.items = itemsListing;
		currentInventoryObject.capacity = parseInt(capacityField.value);
		updateJsonAjaxRefreshPage(currentInventoryObject,oldFilename,"<?php echo $_REQUEST['inventory'] ?>"+".json");
	}
	
	function addTemplateJsonObjectTemplate(element)
	{
		console.log(element);
		let clickable = element.parentElement;
		let parentList = clickable.parentElement;

		parentList.removeChild(clickable);
		parentList.append(document.importNode(requestTemplateTemplate.content,true));
		parentList.append(clickable);
	}


	function addTemplateJsonObjectLootList(element)
	{
		let clickable = element.parentElement;
		let parentList = clickable.parentElement;
		
		parentList.removeChild(clickable);
		parentList.append(document.importNode(requestLootListTemplate.content,true));
		parentList.append(clickable);
	}
	
	function addItemToList(item)
	{
		
		var htmlJsonObjects = document.getElementsByClassName("listTop")[0];

		let itemAdditonLocals = itemAdditionButtons;
		htmlJsonObjects.removeChild(itemAdditonLocals);
		
		htmlJsonObjects.append(document.importNode(blankJsonObjectItem.content,true));
		let blankItem = htmlJsonObjects.lastChild.previousElementSibling;
		blankItem.getElementsByClassName('objectName')[0].innerHTML = item.name;
		blankItem.getElementsByClassName('nameField')[0].value = item.name;
		blankItem.getElementsByClassName('weightField')[0].value = item.weight;
		blankItem.getElementsByClassName('descriptionField')[0].value = item.description;
		
		if(item.count !== undefined)
		{			
			blankItem.getElementsByClassName('descriptionField')[0].after(document.importNode(blankJsonAddFieldListItem.content,true));
			let element = blankItem.getElementsByClassName('descriptionField')[0].nextSibling.nextSibling;
			
			element.getElementsByClassName('inputKey')[0].value = 'count';
			element.getElementsByClassName('inputValue')[0].value = item.count;
		}
		
		//add count if appropriate
		
		htmlJsonObjects.append(itemAdditonLocals);
	}
	
	function findItemInInventoryIncreaseIf(item)
	{		
		var htmlJsonObjects = document.getElementsByClassName("nestedList");
		
		for(const nestedList of htmlJsonObjects)
		{
			let listItems = nestedList.getElementsByClassName("listItemContent");
			let jsonObj = {};
			var listItemCount = undefined;
			
			for(const listItem of listItems)
			{
				jsonObj[listItem.getElementsByClassName("inputkey")[0].value] = listItem.getElementsByClassName("inputvalue")[0].value;
				if(listItem.getElementsByClassName("inputkey")[0].value == 'count')
				{
					listItemCount = listItem.getElementsByClassName("inputvalue")[0];
				}
			}
			
			if(areItemsSame(jsonObj,item))
			{
				incrementItem(jsonObj,item);
				if(listItemCount === undefined)
				{
					let lastItem = listItems[listItems.length-1];
					
					lastItem.after(document.importNode(blankJsonAddFieldListItem.content,true));
					let element = lastItem.nextSibling.nextSibling;
					element.getElementsByClassName('inputKey')[0].value = 'count';
					element.getElementsByClassName('inputValue')[0].value = jsonObj.count;
					
				}
				else
				{
					listItemCount.value = jsonObj.count;
				}
				return true;
			}
		}
		return false;
	}
	
	function addItemToInventory(item)
	{
		if(!findItemInInventoryIncreaseIf(item))
		{
			addItemToList(item);
		}
	}
	
	function addTemplateSmall()
	{
		let template = JSON.parse(this.responseText);
		let listTop = document.getElementsByClassName('listTop')[0];
		let templateRequestingSpan = listTop.getElementsByClassName('templateRequestingSpan')[0];
		let generateAmount = templateRequestingSpan.getElementsByClassName('genAmountField')[0].value;
		let chance = templateRequestingSpan.getElementsByClassName('chanceField')[0].value;
		
		let amountGenerated = 0;
		for(let i =0;i< generateAmount;i++)
		{
			let roll = (Math.random())*100.0;
			if(roll < chance)
			{
				amountGenerated ++;
			}
		}
		if(amountGenerated ==0) ;
		else if(amountGenerated == 1)
		{
			addItemToInventory(template)
		}
		else
		{
			template.count = amountGenerated;
			addItemToInventory(template);
		}
		
		listTop.removeChild(templateRequestingSpan);
	}
	
	function performTemplateRequest(element)
	{		
		let templateName = element.parentElement.parentElement.getElementsByClassName('nameField')[0].value;
		
		let ajaxRequest = new XMLHttpRequest();
		ajaxRequest.open("POST","findTemplate.php");
		ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		ajaxRequest.onloadend = addTemplateSmall;
		ajaxRequest.send("template="+templateName);
	}
	
	function addAllItemsToCurrent(newInventory)
	{
		for(const item of newInventory.items)
		{
			addItemToInventory(item);
		}
	}
	
	function getTemplate(templateName)
	{
		for(const template of templates)
		{
			if(template.name == templateName)
			{
				return template;
			}
		}
		return null;
	}
	
	function populateLootListEditInventory()
	{
		newInventory = {};
		//create basic inventory from template
		//populate with different params
		newInventory.name = lootList.name;
		newInventory.type = lootList.type;
		newInventory.capacity = lootList.capacity;
		newInventory.items = [];
		
		for(const lootListItem of lootList.items)
		{
			if(lootListItem.hasOwnProperty('lootList')) continue;
			if(lootListItem.hasOwnProperty('template'))
			{
				let chance = 100;
				let generateAmount = 1;
				if(lootListItem.hasOwnProperty('chance'))
				{
					chance = lootListItem.chance;
				}
				if(lootListItem.hasOwnProperty('generateAmount'))
				{
					generateAmount = lootListItem.generateAmount;
				}
				let currentTemplate = getTemplate(lootListItem.template);
				if(currentTemplate === null) continue;
				let amountGenerated = 0;
				for(let i =0;i< generateAmount;i++)
				{
					let roll = (Math.random())*100.0;
					if(roll < chance)
					{
						amountGenerated ++;
					}
				}
				if(amountGenerated ==0) continue;
				else if(amountGenerated == 1)
				{
					addObjectToItems(newInventory.items,currentTemplate)
				}
				else
				{
					let multiobject = {};
					multiObject = structuredClone(currentTemplate);
					multiObject.count = amountGenerated;
					addObjectToItems(newInventory.items,multiObject);
				}
			}
			else
			{
				addObjectToItems(newInventory.items,lootListItem)
			}
		}
		addAllItemsToCurrent(newInventory);
	}
	
	function checkTemplates(newTemplate)
	{
		for(const template of templates)
		{
			if(areItemsSame(template,newTemplate))
			{
				return true;
			}
		}
		return false;
	}
	
	function addTemplateEditInventory()
	{
		let template = JSON.parse(this.responseText);
		if(!checkTemplates(template))
		{
			templates.push(template);
		}
		if(checkRequests())
		{
			populateLootListEditInventory();
		}
	}
	
	function checkRequests()
	{
		for(const request of ajaxRequestsTemplates)
		{
			if(request.status == 0) return false;
		}
		
		for(const request of ajaxRequestsLootLists)
		{
			if(request.status == 0) return false;
		}
		
		return true;
	}
	
	function applyInfoRecursiveEditInventory()
	{
		let newLootList = JSON.parse(this.responseText);
		getAllTemplatesAddAllItems(lootList,newLootList);
	}


	function getAllTemplatesAddAllItems(lootListAddTo,lootListIn)
	{
		for(const item of lootListIn.items)
		{
			if(item.hasOwnProperty('template'))
			{
				let ajaxRequest = new XMLHttpRequest();
				ajaxRequest.open("POST","findTemplate.php");
				ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
				ajaxRequest.onloadend = addTemplateEditInventory;
				ajaxRequest.send("template="+item.template);
				ajaxRequestsTemplates.push(ajaxRequest);
				
			}
			else if(item.hasOwnProperty('lootList') && !recursiveLinkedLootLists.includes(item.lootList))
			{
				recursiveLinkedLootLists.push(item.lootList);
				let ajaxRequest = new XMLHttpRequest();
				ajaxRequest.open("POST","readLootListFile.php");
				ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
				ajaxRequest.onloadend = applyInfoRecursiveEditInventory;
				ajaxRequest.send("lootList="+item.lootList);
				ajaxRequestsLootLists.push(ajaxRequest);
			}
			
			if(lootListIn !== lootListAddTo)
			{
				lootListAddTo.items.push(item);
			}
			
		}
		if(checkRequests())
		{
			populateLootListEditInventory();
		}
	}
	
	function applyLootList()
	{
		let listTop = document.getElementsByClassName('listTop')[0];
		let lootListRequestingSpan = listTop.getElementsByClassName('lootListRequestingSpan')[0];
		
		ajaxRequestsLootLists = [];
		ajaxRequestsTemplates = [];
		recursiveLinkedLootLists = [];
		lootList = JSON.parse(this.response);
		recursiveLinkedLootLists.push(lootList.name);
		getAllTemplatesAddAllItems(lootList,lootList);
		
		listTop.removeChild(lootListRequestingSpan);
	}
	
	function performLootListRequest(element)
	{
		let lootListName = element.parentElement.parentElement.getElementsByClassName('nameField')[0].value;
		
		let ajaxRequest = new XMLHttpRequest();
		ajaxRequest.open("POST","readLootListFile.php");
		ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		ajaxRequest.onloadend = applyLootList;
		ajaxRequest.send("lootList="+lootListName);
		
	}
	
	
</script>
<?php

?>