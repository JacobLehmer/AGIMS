<?php
include 'standardHeader.php';
include 'dmTools/templates.php';

?>

<!DOCTYPE html>
<html>
<head>
  <link href='https://fonts.googleapis.com/css?family=MedievalSharp' rel='stylesheet'>
  <link rel="stylesheet" href="../styles/medevalNotebook_Responsive.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">

</head>
<body>
<button onclick="document.location='/dmScreen.php'">Gm Screen</button>


<template id="entryLine">
	<input type="text" class="data" value=""></input>
</template>

<template id="entryTemplate">
<table class='obrEntry'>
<tr>
	<td>Tags</td>
	<td colspan=5 class="tdTags"></td>
</tr>
<tr>
	<th colspan=6  class="tdName"></th>
</tr>
<tr>
	<td>Wounds</td>
	<td class="tdWounds"></td>
	<td>Speed</td>
	<td class="tdSpeed "></td>
	<td>Whats</td>
	<td class="tdWhats"></td>
</tr>
<tr>
	<td class="obrHighlight">Melee Attack</td>
	<td class="obrHighlight tdMelee"></td>
	<td>Body</td>
	<td class="tdBody"></td>
	<td>Creativity</td>
	<td class="tdCreativity"></td>
</tr>
<tr>
	<td class="obrHighlight ">Ranged Attack</td>
	<td class="obrHighlight tdRangedAttack"></td>
	<td>Mind</td>
	<td  class="tdMind"></td>
	<td>Problem Solving</td>
	<td  class="tdProblemSolving"></td>
</tr>
<tr>
	<td>Magic</td>
	<td  class="tdMagic"></td>
	<td>Agility</td>
	<td  class="tdAgility"></td>
	<td>Social</td>
	<td class="tdSocial"></td>
</tr>
<tr>
	<td class="obrHighlight">Armor Save</td>
	<td class="obrHighlight tdArmorSave"></td>
	<td>Carry Capacity</td>
	<td class="tdCarryCapacity"></td>
</tr>
<tr>
	<th colspan=6>ADDITIONALS</th>
</tr>
<tr>
	<td colspan=6 class="tdAdditionals">
	</td>
</tr>
</table>
</template>

<dialog id="newEntryAdding">
  <h3>Add new entry</h3>
  <div class="dialogDataArea">
  </div>
  <button commandfor="newEntryAdding" command="close" onclick="addNewEntry()">Add</button>
  <button commandfor="newEntryAdding" command="close" >Cancel</button>
</dialog>

<h1>On Board Reference</h1>
<button command="show-modal" commandfor="newEntryAdding" onclick="populateDialog()">New Entry</button>
<hr>
<ul id="obrContentArea">
</ul>



</body>
<script>
	var onBoardReferenceString = `<?php echo file_get_contents("jakesTTRPG.obr.json"); ?>`;
	var onBoardReferenceJSONObject = JSON.parse(onBoardReferenceString);
	var byNameDict = {};
	var byTagDict = {};
	
	function populateDialog()
	{
		newEntryAdding.querySelector('.dialogDataArea').innerHTML = '';
		let OBRentry = document.importNode(entryTemplate.content,true);
		populateOBRentryDialog(OBRentry);
		newEntryAdding.querySelector('.dialogDataArea').append(OBRentry);
	}
	
	function addNewEntry()
	{
		let newEntry = {};
		let OBRDataLineEntry = newEntryAdding.querySelector(".dialogDataArea");
		
		newEntry["tags"] = OBRDataLineEntry.querySelector('.tdTags .data').value.split(',');
		newEntry["name"] = OBRDataLineEntry.querySelector('.tdName .data').value;
		newEntry["wounds"] = OBRDataLineEntry.querySelector('.tdWounds .data'         ).value;
		newEntry["speed"] = OBRDataLineEntry.querySelector('.tdSpeed .data'          ).value;
		newEntry["whats"] = OBRDataLineEntry.querySelector('.tdWhats .data'          ).value;
		newEntry["meleeAttack"] = OBRDataLineEntry.querySelector('.tdMelee .data'          ).value;
		newEntry["body"] = OBRDataLineEntry.querySelector('.tdBody .data'           ).value;
		newEntry["creativity"] = OBRDataLineEntry.querySelector('.tdCreativity .data'     ).value;
		newEntry["rangedAttack"] = OBRDataLineEntry.querySelector('.tdRangedAttack .data'   ).value;
		newEntry["mind"] = OBRDataLineEntry.querySelector('.tdMind .data'           ).value;
		newEntry["problemSolving"] = OBRDataLineEntry.querySelector('.tdProblemSolving .data' ).value;
		newEntry["magic"] = OBRDataLineEntry.querySelector('.tdMagic .data'          ).value;
		newEntry["agility"] = OBRDataLineEntry.querySelector('.tdAgility .data'        ).value;
		newEntry["social"] = OBRDataLineEntry.querySelector('.tdSocial .data'         ).value;
		newEntry["armorSave"] = OBRDataLineEntry.querySelector('.tdArmorSave .data'      ).value;
		newEntry["carryCapacity"] = OBRDataLineEntry.querySelector('.tdCarryCapacity .data'  ).value;
		newEntry["additionals"] = OBRDataLineEntry.querySelector('.tdAdditionals .fillSpace').value;
		
		
		onBoardReferenceJSONObject.push(newEntry);
		updateJsonAjaxRefreshPage(onBoardReferenceJSONObject,"../jakesTTRPG.obr.json","jakesTTRPG.obr.json");
	}
	
	function populateOBRentryDialog(htmlOBR)
	{
		let blankEntry = document.importNode(entryLine.content,true);
		htmlOBR.querySelector('.tdTags').append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="New";
		
		htmlOBR.querySelector('.tdName').append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="1";
		
		htmlOBR.querySelector('.tdWounds'         ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="6";
		htmlOBR.querySelector('.tdSpeed'          ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="0";
		htmlOBR.querySelector('.tdWhats'          ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="4";
		htmlOBR.querySelector('.tdMelee'          ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="4";
		htmlOBR.querySelector('.tdBody'           ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="4";
		htmlOBR.querySelector('.tdCreativity'     ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="4";
		htmlOBR.querySelector('.tdRangedAttack'   ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="4";
		htmlOBR.querySelector('.tdMind'           ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="4";
		htmlOBR.querySelector('.tdProblemSolving' ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="0";
		htmlOBR.querySelector('.tdMagic'          ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="4";
		htmlOBR.querySelector('.tdAgility'        ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="4";
		htmlOBR.querySelector('.tdSocial'         ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="2";
		htmlOBR.querySelector('.tdArmorSave'      ).append(blankEntry.cloneNode(true));
		blankEntry.querySelector('.data').value="80";
		htmlOBR.querySelector('.tdCarryCapacity'  ).append(blankEntry.cloneNode(true));
		
		
		let textArea = document.createElement("textArea");
		textArea.classList.add("fillSpace")
		htmlOBR.querySelector('.tdAdditionals').append(textArea);
		 
	}
	
	
	function populateOBRentry(htmlOBR,data)
	{
		htmlOBR.querySelector('.tdTags').textContent = data.tags;
		htmlOBR.querySelector('.tdName').textContent = data.name;

		htmlOBR.querySelector('.tdWounds'         ).textContent = data.wounds;
		htmlOBR.querySelector('.tdSpeed'          ).textContent = data.speed;
		htmlOBR.querySelector('.tdWhats'          ).textContent = data.whats;
		htmlOBR.querySelector('.tdMelee'          ).textContent = data.meleeAttack;
		htmlOBR.querySelector('.tdBody'           ).textContent = data.body;
		htmlOBR.querySelector('.tdCreativity'     ).textContent = data.creativity;
		htmlOBR.querySelector('.tdRangedAttack'   ).textContent = data.rangedAttack;
		htmlOBR.querySelector('.tdMind'           ).textContent = data.mind;
		htmlOBR.querySelector('.tdProblemSolving' ).textContent = data.problemSolving;
		htmlOBR.querySelector('.tdMagic'          ).textContent = data.magic;
		htmlOBR.querySelector('.tdAgility'        ).textContent = data.agility;
		htmlOBR.querySelector('.tdSocial'         ).textContent = data.social;
		htmlOBR.querySelector('.tdArmorSave'      ).textContent = data.armorSave;
		htmlOBR.querySelector('.tdCarryCapacity'  ).textContent = data.carryCapacity;
		
		if(data.additionals !== undefined)
		{
			htmlOBR.querySelector('.tdAdditionals'    ).textContent = data.additionals;
		}
	}
	
	function recursivelyPopulateCopyFroms(listCopiedFrom,elementToCopyInto)
	{
		for(copyFromIndex in elementToCopyInto.copyFrom)
		{
			let copyFromName = elementToCopyInto.copyFrom[copyFromIndex];
			if(listCopiedFrom.includes(copyFromName)) continue;
			listCopiedFrom.push(copyFromName);
			
			let copyFromObj = byNameDict[copyFromName];

			if(copyFromObj === undefined)
			{
				console.log("Name: \"" +copyFromName+"\" Does not exist");
				continue;
			}

			copyFromObj = recursivelyPopulateCopyFroms(listCopiedFrom,copyFromObj);
			
			elementToCopyInto = {...copyFromObj,...elementToCopyInto};
		}
		
		return elementToCopyInto;
	}
	
	function populateDisplayArea()
	{
		for(tag in byTagDict)
		{
			let tagCategory = document.importNode(generalCollapsableParent.content,true);
			tagCategory.querySelector('.objectName').textContent = tag;
			let tagAppendArea = tagCategory.querySelector('.contentArea');
			
			obrContentArea.append(tagCategory);
			
			for(entry of byTagDict[tag])
			{
				let entryUniqueData = structuredClone(byNameDict[entry]);
			
				let listCopiedFrom = [];
				
				entryUniqueData = recursivelyPopulateCopyFroms(listCopiedFrom,entryUniqueData);				
				
				let OBRColllapsible = document.importNode(generalCollapsableChild.content,true);
				
				OBRColllapsible.querySelector('.objectName').textContent = entryUniqueData.name;
				let entryAppendArea = OBRColllapsible.querySelector('.contentArea');

				let OBRentry = document.importNode(entryTemplate.content,true);
				populateOBRentry(OBRentry,entryUniqueData);
				entryAppendArea.append(OBRentry);
				tagAppendArea.append(OBRColllapsible);
			}
		}
	}
	
	function populateOnBoardReference()
	{
		for(element of onBoardReferenceJSONObject)
		{
			if(byNameDict[element.name] === undefined)
			{
				byNameDict[element.name] = element;
				for(tag of element.tags)
				{
					if(byTagDict[tag] === undefined)
					{
						byTagDict[tag]= [];
					}
					if(!byTagDict[tag].includes(element.name))
					{
						byTagDict[tag].push(element.name);
					}
				}
			}
			else
			{
				console.log("FROM OBR JSON ORGANIZE: Element: \""+ element.name+"\" Already Exists");
			}

		}
		
		populateDisplayArea();
	}
	
	populateOnBoardReference();
</script>

</html>