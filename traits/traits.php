<!DOCTYPE html>
<html>
<head>
  <link href='https://fonts.googleapis.com/css?family=MedievalSharp' rel='stylesheet'>
  <link rel="stylesheet" href="../styles/medevalNotebook_Responsive.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">

</head>
<body>
<?php
session_start();
if(isset($_SESSION['currentCharacter']))
{
	?>
	<div class="gridDisplayRow">
		<form action="/character.php">
		<input type="submit" value="Back To Inventory"></input>
		<input type="hidden" name="name" value="<?php echo $_SESSION['currentCharacter']->name ?>"></input>
		</form>
	</div>
	<?php
}
?>

<template id="traitSeparator">
	<div class="triangleRight"></div>
</template>

<template id="contentAreaTemplate">
	<label class=" description "><p class="clickableTrait traitName"></p><input type="checkbox"><span class="standardBackground traitDescription">
	<div class="requirementsArea"> 
	</div>
	<p class="descriptionArea"></p>
	</span></label>
</template>

<template id="requirements">
	<b class="ContentArea"></b>
	<br>
</template>

<template id="displayRowTemplate">
	<div class="gridDisplayRow">
		
	</div>
</template>

<h1>Unnamed TTRPG Traits Page</h2>

<div id="mainDisplay" class="gridDisplay">

</div>

<script>
	var traitsString = `<?php echo file_get_contents("jakesTTRPG.traits.json"); ?>`;
	var traitsReferenceJSONObject = JSON.parse(traitsString);
	var byNameDict = {};
	var byCategoryDict = {};
	
	let categoryToCssDict = {
		"Apocalypse":"traitsApocalypse",
		"Combat":{
			"Offense":{
				"Ranged":"traitsRanged",
				"Melee":"traitsMelee",
				"Speed":"traitsSpeed",
				"Magic":"traitsMagic"
				},
			"Defense":"traitsDefense",
			"Support":"traitsSupport",
			},
		"Non Combat":{
			"Creativity":"traitsCreativity",
			"Logistics":"traitsLogistics",
			"Problem Solving":"traitsProblemSolving",
			"Society":"traitsSociety",
		}
	}
	
	
	function getCssClass(trait)
	{
		let currentSearched = trait.category;
		let foundClass = "";
		let currentDict = categoryToCssDict;
		let levels = 0;
		while(true)
		{
			levels += 1;
			let currentElement = currentDict[currentSearched];
			if(typeof currentElement === "string")
			{
				return currentElement;
			}
			
			if(currentElement === undefined)
			{
				return "traitsSupport";
			}
			
			currentDict = currentElement;

			switch(levels)
			{
				case 0: currentSearched = trait.category; break;
				case 1: currentSearched = trait.subcategory; break;
				case 2: currentSearched = trait.subsubcategory; break;
				case 3: currentSearched = trait.threesubcategory; break;
				case 4: currentSearched = trait.foursubcategory; break;
				case 5: currentSearched = trait.fivesubcategory; break;
			}
		}
	}
	
	function applyCorrectCSS(trait,element)
	{
		let cssClass = getCssClass(trait);
		element.querySelector(".description").classList.add(cssClass);
	}
	
	function populateRow(row)
	{
		let gridDisplayRow = document.importNode(displayRowTemplate.content,true);
		let first = true;
		for(traitName of row)
		{
			let trait = byNameDict[traitName];
			let traitContentArea = document.importNode(contentAreaTemplate.content,true);
			applyCorrectCSS(trait,traitContentArea);
			traitContentArea.querySelector('.traitName').textContent = trait.TraitName;
			for(requirementIndex in trait.Requirements)
			{
				let requirememt = trait.Requirements[requirementIndex];
				let reqSpace = document.importNode(requirements.content,true);
				reqSpace.querySelector('.ContentArea').textContent = "Requires: " + requirememt;
				traitContentArea.querySelector('.requirementsArea').append(reqSpace);
			}
			traitContentArea.querySelector('.descriptionArea').textContent = trait.Description;
			
			if(!first)gridDisplayRow.querySelector(".gridDisplayRow").append(document.importNode(traitSeparator.content,true));
			
			gridDisplayRow.querySelector(".gridDisplayRow").append(traitContentArea);
			first = false;

		}
		mainDisplay.append(gridDisplayRow);
	}
	
	function populateCategory(dict,recursionHeader)
	{
		for(rowindex in dict.traits)
		{
			let row = dict.traits[rowindex];
			populateRow(row);
		}
		for(category in dict)
		{
			if(category == "") continue;
			if(category == "traits") continue;
			let header = document.createElement("h"+recursionHeader);
			header.textContent = category;
			mainDisplay.append(header);
			populateCategory(dict[category],recursionHeader + 1);
		}
	}
	
	function populateDisplayArea()
	{	
		populateCategory(byCategoryDict,2);
	}
	
	function addInCorrectOrder(row, element)
	{
		let rawElementRow = [];
		
		for(index in row)
		{
			let traitName = row[index];
			rawElementRow.push(byNameDict[traitName]);
		}
		
		let currentindex = 0;
		let foundIndex = -1;
		for(internalElement of rawElementRow)
		{
			for(requirementIndex in element.Requirements)
			{
				let reqName = element.Requirements[requirementIndex];
				if(reqName === internalElement.TraitName)
				{
					row.splice(currentindex + 1,0,element.TraitName);
					return
				}
			}
			if(foundIndex !== -1) break;
			currentindex ++;
		}
		row.push(element.TraitName);
		
	}
	
	function expandCategory(dictionary,element,regressionLevel)
	{
		let searchedCategory = "";
		switch(regressionLevel)
		{
			case 0: searchedCategory = element.category; break;
			case 1: searchedCategory = element.subcategory; break;
			case 2: searchedCategory = element.subsubcategory; break;
			case 3: searchedCategory = element.threesubcategory; break;
			case 4: searchedCategory = element.foursubcategory; break;
			case 5: searchedCategory = element.fivesubcategory; break;
		}
		
		if(searchedCategory === undefined || searchedCategory === "")
		{
			if(element.row === undefined)
			{
				console.log("FROM TRAIT JSON ORGANIZE: Element: \""+element.TraitName + "\" has no row identifier");
				return;
			}
			if(dictionary["traits"] === undefined)
			{
				dictionary["traits"] = [];
			}
			
			if(dictionary["traits"][element.row] === undefined)
			{
				dictionary["traits"][element.row] = [];
			}
			
			addInCorrectOrder(dictionary["traits"][element.row],element);
			
		}
		else
		{
			if(dictionary[searchedCategory] === undefined)
			{
				dictionary[searchedCategory] = {};
			}
			expandCategory(dictionary[searchedCategory],element,regressionLevel +1);
		}
	}
	
	function populateTraitsPage()
	{
		for(element of traitsReferenceJSONObject)
		{
			if(byNameDict[element.TraitName] === undefined)
			{
				byNameDict[element.TraitName] = element;
				expandCategory(byCategoryDict,element,0);
			}
			else
			{
				console.log("FROM TRAIT JSON ORGANIZE: Element: \""+ element.TraitName+"\" Already Exists");
			}
		}
		
		populateDisplayArea();
	}
	
	
	populateTraitsPage();
</script>
</body>