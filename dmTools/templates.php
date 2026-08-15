<template id="jsonAddTemplate">
			<li class="standardBackground"><span class="addtemplateField" onclick="addTemplateField(this);"> Add</span></li>
</template>

<template id="campaignConfigDisplayTemplate">
	<div class="standardBackground" data-campaignIndex="0">
		<div class=" gridDisplayRow">
			<label>Campaign Name</label>
			<input type="text" class="campaignNameDisplay usefulWidth" onchange="campaignNameChange(this)"></input>
		</div>
		<div class="gridDisplayRow">
			<label>Visible</label>
			<input type="checkbox" class="visibleDisplay usefulWidth" onchange="campaignVisibleChange(this)"></input>
		</div>
		<div class="gridDisplayRow">
			<label>Directory</label>
			<input type="text" class="directoryDisplay usefulWidth" onchange="campaignDirectoryChange(this)"></input>
		</div>
		<h3>Characters In Campaign</h3>
		<div class="gridDisplay characterArea">
		</div>
		<button onclick="addNewCharacter(this)">Add New Character</button>
	</div>
	<hr>
</template>

<template id="campaignConfigCharacterDisplayTemplate">
	<div class="standardBackground" data-characterIndex="0">
		<div class=" gridDisplayRow">
			<label>Character Name</label>
			<input type="text" class="characterNameDisplay usefulWidth" onchange="characterNameChange(this)"></input>
		</div>
		<div class="gridDisplayRow">
			<label>Inventory Path</label>
			<input type="text" class="inventoryPathDisplay usefulWidth" onchange="inventoryPathChange(this)"></input>
		</div>
		<div class="gridDisplayRow">
			<label>Inventory Name</label>
			<input type="text" class="inventoryNameDisplay usefulWidth" onchange="inventoryNameChange(this)"></input>
		</div>
	</div>
</template>

<template id="jsonAddNewItemTemplate">
		<li class="standardBackground"><span class="addtemplateField" onclick="addTemplateJsonObject(this);"> Add</span></li>
</template>

<template id="lootListTemplate">
	<li  ><span class="listCaret objectName" onclick="toggleCaret(this);">Change Name</span>
		<ul class="nestedList lootListContainer">
		</ul>
	</li>
</template>

<template id="blankJsonAddFieldListItem">
	<li class="standardBackground listItemContent"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text" value=''></input><span class="spacer" ></span> 
	<input class="inputvalue" type="text" value=''></input>
	</li>
</template>

<template id="populatedJsonObjectItem">
	<li><span class="listCaret objectName" onclick="toggleCaret(this);">Change Name</span>
		<ul class="nestedList lootListItem">
		</ul>
	</li>
</template>

<template id="generalCollapsableParent">
	<li><span class="listCaret objectName" onclick="toggleCaret(this);">Change Name</span>
		<ul class="nestedList contentArea">
		</ul>
	</li>
</template>

<template id="generalCollapsableChild">
	<li><span class="listCaret objectName" onclick="toggleCaret(this);">Change Name</span>
		<div class="nestedList contentArea">
		</div>
	</li>
</template>

<template id="blankJsonObjectItem">
	<li><span class="removeClickable" onclick="deleteItem(this);" ></span><span class="listCaret objectName" onclick="toggleCaret(this);">Change Name</span>
		<ul class="nestedList lootListItem">
		<li class="standardBackground listItemContent"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text" value='name'></input><span class="spacer" ></span> 
		<input class="inputvalue nameField" type="text" value='Change Name' onchange="updateSpanName(this)"></input>
		</li>
		<li class="standardBackground listItemContent"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text" value='weight'></input><span class="spacer" ></span> 
		<input class="inputvalue weightField" type="text" value='.01' ></input>
		</li>
		<li class="standardBackground listItemContent"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text" value='description'></input><span class="spacer" ></span> 
		<input class="inputvalue descriptionField" type="text" value='' ></input>
		</li>
		<li class="standardBackground"><span class="addtemplateField" onclick="addTemplateField(this);"> Add</span></li>
		</ul>
	</li>
</template>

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
		<input class="inputvalue nameField" type="text" value='Change Name' onchange="updateSpanName(this)"></input></li>
		<li class="standardBackground listItemContent"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text" value='count'></input><span class="spacer" ></span> 
		<input class="inputvalue countField" type="text" value='1' ></input></li>
		<li class="standardBackground"><button  onclick="performLootListRequest(this);"> Request Loot List</button></li>
		</ul>
	</li>
</template>


<template id="blankJsonFile">
	<div class="standardBackground" data-unrefreshedFilename='CHANGENOW' >
	<li><span class="refreshSpan" onclick="refreshJavascriptObject(this);"></span> <input class="filenameInput" type='text' value='PleaseNameFile' ></input></li>
	<li class="standardBackground"><span class="addtemplateField" onclick="addBlankLootList(this);"> Add Loot List</span></li>
	</div>
</template>

<template id="blankJsonFileItem">
	<div class="standardBackground" data-unrefreshedFilename='CHANGENOW' >
	<li><span class="refreshSpan" onclick="refreshJavascriptObjectItem(this);"></span> <input class="filenameInput" type='text' value='PleaseNameFile' ></input></li>
	</div>
</template>

<template id="newDirectory">
	<input type="text" value='NewDirectory' data-directory="NA" onchange="sendNewDir(this)"></input>
</template>


<template id="newArrayListing">
	<li class="lootListItemContainer listContainerProperty"><span class="listCaret objectName" onclick="toggleCaret(this);">items</span>
		<ul class="nestedList">
			<button class="addTemplateJsonObjectTemplate" onclick="addTemplateJsonObjectTemplate(this);"> Add Template Item</button>
		</ul>
	</li>
</template>


<script>

let rawInventory = 
{
	name: "SimpleInventory",
	type: "basicObject",
    capacity: 10,
    "items": [
    ]
};

function addNewDirectory(element)
{
	let clickable = element.parentElement;
	let parentList = clickable.parentElement;
	parentList.removeChild(clickable);

	let input = document.importNode(newDirectory.content,true).firstChild.nextSibling;
	input.setAttribute("data-directory",element.getAttribute('data-directory'));
	parentList.append(input);
	parentList.append(clickable);
}

function deleteItem(element)
{
	let listItem = element.parentElement;
	let list = listItem.parentElement;
	list.removeChild(listItem);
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

function performTemplateRequest(element)
{		
	let templateName = element.parentElement.parentElement.getElementsByClassName('nameField')[0].value;
	
	let ajaxRequest = new XMLHttpRequest();
	ajaxRequest.open("POST","dmTools/findTemplate.php");
	ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	ajaxRequest.onloadend = addTemplateData;
	ajaxRequest.send("template="+templateName);
}

function updateSpanName(element)
{
	console.log("asdsad");
	var spanName = element.parentElement.parentElement.parentElement.getElementsByClassName('objectName')[0];
	spanName.textContent = element.value;
}

function toggleCaret(element)
{
	element.parentElement.querySelector(".nestedList").classList.toggle("active");
    element.classList.toggle("listCaret-down");
}

function addNewFile(element)
{
	let clickable = element.parentElement;
	let parentList = clickable.parentElement;
	parentList.removeChild(clickable);
	let fileWidgets = document.importNode(blankJsonFile.content,true);
	let mainDiv = fileWidgets.firstChild.nextSibling;
	mainDiv.setAttribute("data-unrefreshedFilename",element.getAttribute("data-directory")+"/NOFILENAME.json");
	mainDiv.append(document.importNode(blankJsonObjectItem.content,true));
	parentList.append(fileWidgets);
	parentList.append(clickable);
	
}

function addNewFileTemplate(element)
{
	let clickable = element.parentElement;
	let parentList = clickable.parentElement;
	parentList.removeChild(clickable);
	let fileWidgets = document.importNode(blankJsonFileItem.content,true);
	let mainDiv = fileWidgets.firstChild.nextSibling;
	mainDiv.setAttribute("data-unrefreshedFilename",element.getAttribute("data-directory")+"/NOFILENAME.json");
	mainDiv.append(document.importNode(blankJsonObjectItem.content,true));
	parentList.append(fileWidgets);
	parentList.append(clickable);
	
}

function addTemplateJsonObject(element)
{
	let clickable = element.parentElement;
	let parentList = clickable.parentElement;
	
	parentList.removeChild(clickable);
	parentList.append(document.importNode(blankJsonObjectItem.content,true));
	parentList.append(clickable);
}



function addTemplateField(element)
{
	let clickable = element.parentElement;
	let parentList = clickable.parentElement;
	parentList.removeChild(clickable);
	parentList.append(document.importNode(blankJsonAddFieldListItem.content,true));
	parentList.append(clickable);
}

function refreshJavascriptObjectItem(element)
{
	
	var fileContainer = element.parentElement.parentElement;
	var oldFilename = fileContainer.getAttribute('data-unrefreshedFilename');
	var newFilename = fileContainer.getElementsByClassName("filenameInput")[0].value;
	var modifiedJsonObject = [];
	var htmlJsonObjects = fileContainer.getElementsByClassName("nestedList");
	
	for(const nestedList of htmlJsonObjects)
	{
		let listItems = nestedList.getElementsByClassName("listItemContent");
		let jsonObj = {};
		for(const listItem of listItems)
		{
			jsonObj[listItem.getElementsByClassName("inputkey")[0].value] = listItem.getElementsByClassName("inputvalue")[0].value;
		}
		modifiedJsonObject.push(jsonObj);
	}

	updateJsonAjax(modifiedJsonObject,oldFilename,newFilename);
	fileContainer.setAttribute("data-unrefreshedFilename",oldFilename.substring(0, oldFilename.lastIndexOf('/')) + '/'+ newFilename);
}

function refresh()
{
	window.location.reload();
}

function populateInventory(inventory,htmlElement)
{
	for(property in inventory)
	{
		if(!Array.isArray(inventory[property]))
		{
			
			htmlElement.append(document.importNode(blankJsonAddFieldListItem.content,true));
			htmlElement.lastElementChild.getElementsByClassName("inputkey")[0].value = property;
			let inputValue = htmlElement.lastElementChild.getElementsByClassName("inputvalue")[0];
			inputValue.value = inventory[property];
			htmlElement.lastElementChild.classList.add("listContainerProperty");
			
			if(property === "name")	
			{
				inputValue.onchange = ()=>{updateSpanName(inputValue)};
			}
		}
		else
		{
			htmlElement.append(document.importNode(newArrayListing.content,true));
			var inventoryList = htmlElement.lastElementChild.getElementsByClassName("nestedList")[0];
			var itemList;
			var itemListNest;
			var itemContainingDiv = document.importNode(populatedJsonObjectItem.content,true);
			for(item of inventory[property])
			{
				for(itemProperty in item)
				{
					if(itemProperty == 'name')
					{
						inventoryList.append(document.importNode(populatedJsonObjectItem.content,true));
						itemList = inventoryList.lastElementChild;
						itemList.getElementsByClassName("objectName")[0].textContent = item[itemProperty];
						itemListNest = itemList.getElementsByClassName("nestedList")[0];
						
					}
					itemListNest.append(document.importNode(blankJsonAddFieldListItem.content,true));
					itemListNest.lastElementChild.getElementsByClassName("inputkey")[0].value = itemProperty;
					itemListNest.lastElementChild.getElementsByClassName("inputvalue")[0].value = item[itemProperty];
				}
				itemListNest.append(document.importNode(jsonAddTemplate.content,true));
			}
			inventoryList.append(document.importNode(jsonAddNewItemTemplate.content,true));
		}
	}
	htmlElement.append(document.importNode(jsonAddTemplate.content,true));

}


function sendNewDir(element)
{
	const ajaxRequest = new XMLHttpRequest();
	ajaxRequest.open("POST","dmTools/makeDirectory.php");
	ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	ajaxRequest.onloadend = refresh;
	ajaxRequest.send("directoryFilePath="+element.getAttribute('data-directory')+"/"+element.value);
	
}

function handleAjaxReturn()
{

}

function updateJsonAjax(json,oldFilePath,newFileName)
{
	const ajaxRequest = new XMLHttpRequest();
	ajaxRequest.open("POST","/dmTools/GenerateJson.php");
	ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	
	ajaxRequest.send("jsonContent="+JSON.stringify(json)+"&oldFilePath="+oldFilePath+"&newFileName="+newFileName);
	
}

function updateJsonAjaxRefreshPage(json,oldFilePath,newFileName)
{
	const ajaxRequest = new XMLHttpRequest();
	ajaxRequest.open("POST","/dmTools/GenerateJson.php");
	ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	ajaxRequest.onloadend = refresh;

	ajaxRequest.send("jsonContent="+JSON.stringify(json)+"&oldFilePath="+oldFilePath+"&newFileName="+newFileName);
	
}

function incrementItem(item,newObject)
{
	if(item.hasOwnProperty("count"))
	{
		if(newObject.hasOwnProperty("count"))
		{
			item.count = parseInt(item.count) + parseInt(newObject.count);
		}
		else
		{
			item.count ++;
			
		}
	}
	else
	{
		if(newObject.hasOwnProperty("count"))
		{
			item.count = parseInt(newObject.count) + 1;
		}
		else
		{
			item.count =  2;
		}
	}
}

function areItemsSame(item1,item2)
{
	return item1.name == item2.name && item1.weight == item2.weight && item1.description == item2.description;
}

function addObjectToItems(items,newObject)
{
	for(item of items)
	{
		if(areItemsSame(item,newObject))
		{
			incrementItem(item,newObject)
			return;
		}
	}
	items.push(structuredClone(newObject));
}



</script>