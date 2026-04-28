<?php


?>

<div class="standardBackground">
	<span><label> From Loot List</label><input type="text"></input><input type="button" value="Create" onclick="createNewFromLootList(this.previousSibling)"></input><input type="button" value="Add" onclick="addElementsFromLootList(this.previousSibling.previousSibling)"></span>

	<br>
	<span><label> Create New</label><input type="button" value="Create" onclick="createNewInventory()"></input></span>
</div>

<div  class="standardBackground">
	<ul id="InventoryDisplay" >
	</ul>
	
	<input type="button" value="Add Inventory" onclick="addInventory(this)"></input>
	<input type="button" value="Clear" onclick="clearInventory()"></input>
</div>



<script>

let ajaxRequestsTemplates = [];
let ajaxRequestsLootLists = [];
let templates = [];
let recursiveLinkedLootLists = [];
let lootList;
let newInventory;

function clearInventory()
{
	let length =InventoryDisplay.children.length; 
	for (let i = length-1; i >= 0 ; i--) {
		InventoryDisplay.removeChild(InventoryDisplay.children[i]);
	}
}

function createNewInventory()
{
	clearInventory();
	populateInventory(structuredClone(rawInventory),InventoryDisplay);
}

function populateLootList()
{
	//create basic inventory from template
	//populate with different params
	if(newInventory.name == undefined)
	{
		newInventory.name = lootList.name;
		newInventory.type = lootList.type;
		newInventory.capacity = lootList.capacity;
		newInventory.items = [];
	}
	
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
	populateInventory(newInventory,InventoryDisplay);
}

function addItemToInventoryData(template)
{
	let currentInventory = constructDataInventory();
	addObjectToItems(currentInventory.items,template);
	clearInventory();
	populateInventory(currentInventory,InventoryDisplay);
}

function addTemplateData()
{
	let template = JSON.parse(this.responseText);
	let templateRequestingSpan = document.getElementsByClassName('templateRequestingSpan')[0];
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
		addItemToInventoryData(template)
	}
	else
	{
		template.count = amountGenerated;
		addItemToInventoryData(template);
	}
	
	templateRequestingSpan.parentElement.removeChild(templateRequestingSpan);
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

function addTemplate()
{
	let template = JSON.parse(this.responseText);
	if(!checkTemplates(template))
	{
		templates.push(template);
	}
	if(checkRequests())
	{
		populateLootList();
	}
}

function getAllTemplates()
{
	for(const item of lootList.items)
	{
		if(item.hasOwnProperty('template'))
		{
			let ajaxRequest = new XMLHttpRequest();
			ajaxRequest.open("POST","dmTools/findTemplate.php");
			ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
			ajaxRequest.onloadend = addTemplate;
			ajaxRequest.send("template="+item.template);
			ajaxRequestsTemplates.push(ajaxRequest);
		}
		else if(item.hasOwnProperty('lootList') && !recursiveLinkedLootLists.includes(item.lootList))
		{
			recursiveLinkedLootLists.push(item.lootList);
			let ajaxRequest = new XMLHttpRequest();
			ajaxRequest.open("POST","dmTools/readLootListFile.php");
			ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
			ajaxRequest.onloadend = applyInfoRecursive;
			ajaxRequest.send("lootList="+item.lootList);
			ajaxRequestsLootLists.push(ajaxRequest);
		}
	}
	if(checkRequests())
	{
		populateLootList();
	}
}

function getAllTemplatesAddAllItems(lootListIn)
{
	for(const item of lootListIn.items)
	{
		if(item.hasOwnProperty('template'))
		{
			let ajaxRequest = new XMLHttpRequest();
			ajaxRequest.open("POST","dmTools/findTemplate.php");
			ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
			ajaxRequest.onloadend = addTemplate;
			ajaxRequest.send("template="+item.template);
			ajaxRequestsTemplates.push(ajaxRequest);
			
		}
		else if(item.hasOwnProperty('lootList') && !recursiveLinkedLootLists.includes(item.lootList))
		{
			recursiveLinkedLootLists.push(item.lootList);
			let ajaxRequest = new XMLHttpRequest();
			ajaxRequest.open("POST","dmTools/readLootListFile.php");
			ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
			ajaxRequest.onloadend = applyInfoRecursive;
			ajaxRequest.send("lootList="+item.lootList);
			ajaxRequestsLootLists.push(ajaxRequest);
		}
		
		lootList.items.push(item);
		
	}
	if(checkRequests())
	{
		populateLootList();
	}
}

function addElementsFromLootList(element)
{
	clearInventory();
	const ajaxRequest = new XMLHttpRequest();
	ajaxRequest.open("POST","dmTools/readLootListFile.php");
	ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	ajaxRequest.onloadend = applyInfo;
	ajaxRequest.send("lootList="+element.value);
}

function createNewFromLootList(element)
{
	newInventory = {};
	addElementsFromLootList(element);
}

function applyInfoRecursive()
{
	let newLootList = JSON.parse(this.responseText);
	getAllTemplatesAddAllItems(newLootList);
}

function applyInfo()
{
	ajaxRequestsLootLists = [];
	ajaxRequestsTemplates = [];
	recursiveLinkedLootLists = [];
	lootList = JSON.parse(this.responseText);
	recursiveLinkedLootLists.push(lootList.name);
	getAllTemplates();
}

function sendInventory(inventory)
{
	const ajaxRequest = new XMLHttpRequest();
	ajaxRequest.open("POST","dmTools/addToCurrentInventories.php");
	ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	ajaxRequest.onloadend = refreshThis;
	ajaxRequest.send("newInventory="+JSON.stringify(inventory));
}

function refreshThis()
{
	location.reload();
}

function constructDataInventory()
{
	if(InventoryDisplay.children.length < 4)
	{
		return; 
	}
	
	var structureToPopulateFrom = InventoryDisplay;
	var newInventory = {};

	var htmlJsonObjects = structureToPopulateFrom.children;
	
	for(const listItem of htmlJsonObjects)
	{
		//if this element has a list as a child then it is not a property
		var childList = listItem.getElementsByTagName("ul");
		if(childList.length >0)
		{				
			var childElements = listItem.children;
			newInventory['items'] = [];
			var itemIndex = 0;
			for(const child of childElements)
			{
				if(child.tagName != 'UL' ) continue;	
				let itemListings = child.children;
				for(const itemElementListing of itemListings)
				{
					let itemProperties = itemElementListing.getElementsByTagName("li");
					if(itemProperties.length > 0)
					{
						newInventory['items'][itemIndex] = {};

						for(const itemProperty of itemProperties)
						{
							if(itemProperty.getElementsByClassName("inputkey").length >0)
							{
								let key = itemProperty.getElementsByClassName("inputkey")[0].value;
								let value = itemProperty.getElementsByClassName("inputvalue")[0].value;
								newInventory['items'][itemIndex][key] = value;
							}
						}
						itemIndex ++;
					}
				}
			}
		}
		else
		{		
			if(listItem.getElementsByClassName("inputkey").length >0)
			{
				let key = listItem.getElementsByClassName("inputkey")[0].value;
				let value = listItem.getElementsByClassName("inputvalue")[0].value;
				newInventory[key] = value;
			}
		}
		
	}
	return newInventory;
}

function addInventory(element)
{
	let inventory = constructDataInventory();
	
	sendInventory(inventory);
}

</script>
<?php
?>