<?php

$lootListDir = $DIMMSLocation.'/lootLists';

function scanLootListDir($dir,$name)
{
	?>
	<li><span class="listCaret directory" onclick="toggleCaret(this);"><?php echo $name ?></span>
	<ul class="nestedList">
	<?php
	if ($dh = opendir($dir)){
    while (($file = readdir($dh)) !== false){
		if($file === '.' || $file === '..')
		{
			continue;
		}
		if(is_dir($dir.'/'.$file))
		{
			scanLootListDir($dir.'/'.$file,$file);
		}
		else
		{
			$lootListJson = json_decode(file_get_contents($dir.'/'.$file));
			?>
		
		<div class="standardBackground" data-unrefreshedFilename='<?php echo $dir.'/'.$file?>' >
		<li><span class="refreshSpan" onclick="refreshJavascriptObject(this);"></span> <input class="filenameInput" type='text' value='<?php echo $file?>' ></input></li>
		
		<?php
		foreach($lootListJson  as $lootList){
		?>
		<li><span class="listCaret objectName " onclick="toggleCaret(this);"><?php if(property_exists($lootList, 'name')){echo $lootList->name;} else {echo $lootList->template;} ?></span>
		<ul class="nestedList lootListContainer">
			<?php
			foreach ($lootList as $key => $value) {
				if($key!=='items')
				{
				?>
				<li class="standardBackground listContainerProperty"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text"   value='<?php echo $key ?>'/><span class="spacer" ></span> 
				<input class="inputvalue" type="text" <?php if($key === 'name'){ ?> onchange="updateSpanName(this)" <?php } ?>  value='<?php echo $value ?>' ></input>
				</li>
				<?php
				}
				else
				{
					?>
					<li class="lootListItemContainer listContainerProperty"><span class="listCaret objectName " onclick="toggleCaret(this);"><?php echo $key ?></span>
					<ul class="nestedList ">
					<?php
					foreach ($value as $itemProperties) {
						?><li><span class="removeClickable" onclick="deleteItem(this);" ></span><span class="listCaret objectName" onclick="toggleCaret(this);"> 
						<?php
						if(property_exists($itemProperties, 'name')){echo $itemProperties->name;} 
						else if (property_exists($itemProperties, 'template')) {echo $itemProperties->template;}
						else {echo $itemProperties->lootList;}
						?> </span>
						<ul class="nestedList lootListItem"><?php
						foreach ($itemProperties as $keyinner => $valueinner) {
						
						?>
						<li class="standardBackground listItemContent"><span class="removeClickable" onclick="deleteItem(this);" ></span><input class="inputkey" type="text" value='<?php echo $keyinner ?>'/><span class="spacer" ></span> 
						<input class="inputvalue" type="text"  value='<?php echo $valueinner ?>' ></input>
						</li>
				
						<?php
						}
							
						?><li class="standardBackground"><span class="addtemplateField" onclick="addTemplateField(this);"> Add</span></li>
						</ul>
						<br><?php
					}
					?>
					<li class="standardBackground"><span class="addtemplateField" onclick="addTemplateJsonObject(this);"> Add Item</span></li>
					</ul>
					<?php
				}
			}
			?>
			<li class="standardBackground"><span class="addtemplateField" onclick="addTemplateField(this);"> Add Loot List Property</span></li>
			
			
		</ul></li>
		
		<?php
			}
			?>
		<li class="standardBackground"><span class="addtemplateField" onclick="addBlankLootList(this);"> Add Loot List</span></li>
			
			</div><?php
		}	
    }
	?>
	<li class="standardBackground"><span class="addtemplateField" onclick="addNewFile(this);" data-directory=<?php echo $dir ?>> Add File</span></li>
	<li class="standardBackground"><span class="addtemplateField" onclick="addNewDirectory(this);" data-directory=<?php echo $dir ?>> Add Directory</span></li>

	<?php
    closedir($dh);
  }
  ?></ul></li><?php
}

if (is_dir($lootListDir)){
	?><ul class="listTop"><?php
	scanLootListDir($lootListDir,'Loot Lists');
	?></ul><?php
}
else
{
	?>
	<label class="alert"> No Loot Lists Found at <?php echo  $lootListDir ?> </label>
	<?php
}

?>

<script>

function addBlankLootList(element)
{
	let lootList = document.importNode(lootListTemplate.content,true);
	populateInventory(structuredClone(rawInventory),lootList.firstChild.nextSibling.firstChild.nextSibling.nextSibling);
	//The below line kinda feels like a hack, I am not too pleased. Awe well dont have time to redo everything
	lootList.querySelector('.addTemplateJsonObjectTemplate').parentElement.removeChild(lootList.querySelector('.addTemplateJsonObjectTemplate'));
	let parentList = element.parentElement.parentElement;
	parentList.removeChild(element.parentElement);
	parentList.append(lootList);
	parentList.append(element.parentElement);
}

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

function updateSpanName(element)
{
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
	parentList.append(fileWidgets);
	parentList.append(clickable);
	mainDiv.setAttribute("data-unrefreshedFilename",element.getAttribute("data-directory")+"/NOFILENAME.json");
	addBlankLootList(mainDiv.getElementsByClassName('addtemplateField')[0]);
	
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

function refreshJavascriptObject(element)
{
	var fileContainer = element.parentElement.parentElement;
	var oldFilename = fileContainer.getAttribute('data-unrefreshedFilename');
	var newFilename = fileContainer.getElementsByClassName("filenameInput")[0].value;
	var modifiedJsonObject = [];
	var htmlJsonObjectContainer = fileContainer.getElementsByClassName("lootListContainer");
	
	for(const container of htmlJsonObjectContainer)
	{
		
		let listContainerProperties = container.getElementsByClassName("listContainerProperty");
		let jsonObj = {}; 
		for(const containerProperty of listContainerProperties)
		{
			if(containerProperty.querySelector('.objectName') !== null)//   containerProperty.getElementsByClassName("lootListItem").length != 0 )
			{
				let itemArray = [];
				let itemProperties = containerProperty.getElementsByClassName("lootListItem");
				for(const itemPropertyNestedList of itemProperties)
				{
					let jsonObjItem = {}; 
					for(const itemProperty of itemPropertyNestedList.getElementsByClassName("listItemContent"))
					{
						jsonObjItem[itemProperty.getElementsByClassName("inputkey")[0].value] = itemProperty.getElementsByClassName("inputvalue")[0].value;
					}
					itemArray.push(jsonObjItem);
				}
				jsonObj["items"] = itemArray;
			}
			else
			{
				jsonObj[containerProperty.getElementsByClassName("inputkey")[0].value] = containerProperty.getElementsByClassName("inputvalue")[0].value;
			}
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
	ajaxRequest.open("POST","dmTools/GenerateJson.php");
	ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	
	ajaxRequest.send("jsonContent="+JSON.stringify(json)+"&oldFilePath="+oldFilePath+"&newFileName="+newFileName);
	
}


</script>
<?php
?>

