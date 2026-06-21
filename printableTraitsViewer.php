<!DOCTYPE html>
<html>
<head>
  <link href='https://fonts.googleapis.com/css?family=MedievalSharp' rel='stylesheet'>
  <link rel="stylesheet" href="../styles/medevalNotebook_Responsive.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">

</head>
<body>
<input type="file" id="file-input" />
<h1>Traits</h1>
<div id="contentArea">
</div>

</body>
<script>
const fileInput = document.getElementById("file-input");
const fileContentDisplay = document.getElementById("file-content");
const messageDisplay = document.getElementById("message");

fileInput.addEventListener("change", handleFileSelection);

function handleFileSelection(event) {
  const file = event.target.files[0];

  if (!file) {
    console.log("No file selected. Please choose a file.");
    return;
  }

  if (!file.type.startsWith("application/json")) {
    console.log("Unsupported file type. Please select a Json traits file.");
    return;
  }

  const reader = new FileReader();
  reader.onload = () => {
    BuildTree(JSON.parse(reader.result));
  };
  reader.onerror = () => {
    console.log("Error reading the file. Please try again.");
  };
  reader.readAsText(file);
}

function recurseList(htmlElementParent,jsonObject,recursionLevel)
{
	
	let thisListElement = document.createElement("li");
	htmlElementParent.appendChild(thisListElement);
	
	if("TraitName" in jsonObject)
	{
		let traitDiv = document.createElement("div");
		thisListElement.appendChild(traitDiv);
		let header4 = document.createElement("h4");
		header4.textContent = jsonObject.TraitName;
		traitDiv.append(header4);
		let descriptiontag = document.createElement("p");
		descriptiontag.textContent = jsonObject.Description;
		traitDiv.append(descriptiontag);
		if("Requirements" in jsonObject)
		{
			let RequirementTag = document.createElement("b");
			RequirementTag.classList.add("requirementsPrinting");
			traitDiv.append(RequirementTag);
			for(Requirement of jsonObject.Requirements)
			{
				let RequirementText = document.createElement("p");
				RequirementText.textContent = "Requires: " + Requirement;
				RequirementTag.append(RequirementText);
			}
		}
		
		
		if("traitListing" in jsonObject)
		{
			let newListLevel = document.createElement("ul");
			traitDiv.appendChild(newListLevel);
			for(trait of jsonObject.traitListing)
			{
				recurseList(newListLevel,trait,recursionLevel);
			}
		}
	}
	else
	{		
		for(key in jsonObject)
		{	
			if("traitListing" === key)
			{
				for(trait of jsonObject[key])
				{
					recurseList(thisListElement,trait,recursionLevel);
				}
			}
			else
			{
				let newListLevel = document.createElement("ul");
				let header =document.createElement("h"+recursionLevel);
				header.textContent = key;
				
				thisListElement.appendChild(header);
				thisListElement.appendChild(newListLevel);
				
					
				recurseList(newListLevel,jsonObject[key],recursionLevel+1);
			}
		}
	}
	
}

function applyToContentArea(bigList)
{
	let overallList = document.createElement("ul");
	contentArea.appendChild(overallList);
	recurseList(overallList,bigList,1);
	
}

function BuildTree(traits)
{
	let bigList = {};
	for(trait of traits)
	{
		recurseTrait(trait,bigList);
		
	}
	applyToContentArea(bigList);
}

function recurseTrait(trait,bigList)
{
	if(trait.category !== "")
	{
		if(trait.category in bigList)
		{
				if(trait.subcategory !== "")
				{
					if(trait.subcategory in bigList[trait.category])
					{
						if(trait.subsubcategory !== "")
						{
							if(trait.subsubcategory in bigList[trait.category][trait.subcategory])
							{
								addTraitHere(trait,bigList[trait.category][trait.subcategory][trait.subsubcategory]);
							}
							else
							{
								bigList[trait.category][trait.subcategory][trait.subsubcategory] = {};
								recurseTrait(trait,bigList);
							}
						}
						else
						{
							addTraitHere(trait,bigList[trait.category][trait.subcategory]);
						}
					}
					else
					{
						bigList[trait.category][trait.subcategory] = {};
						recurseTrait(trait,bigList);
					}			
				}
				else
				{
					addTraitHere(trait,bigList[trait.category]);
				}
		}
		else
		{
			bigList[trait.category] = {};
			recurseTrait(trait,bigList);
		}
	}
	else
	{
		addTraitHere(trait,bitList);
	}
}

function requirementInBranches(requirement,checked)
{
	if(checked.TraitName === requirement)
	{
		return checked;
	}
	else
	{
		if("traitListing" in checked)
		{		
			for(traitStored of checked["traitListing"])
			{
				let retval = requirementInBranches(requirement,traitStored);
				if( retval !== null) return retval;
			}
		}
	}
	
	return null;
}

function addTraitHere(trait,location)
{
	if(!("traitListing" in location))
	{
		location["traitListing"] = [];
	}
	
	for(traitStored of location["traitListing"])
	{
		for(traitRequirement of trait.Requirements)
		{
			let checked = requirementInBranches(traitRequirement,traitStored);
			if(checked !== null)
			{
				if(!("traitListing" in checked))
				{
					checked.traitListing = [];
				}
				checked.traitListing.push(trait);
				return;
			}
		}
	}
	
	location["traitListing"].push(trait);
}


</script>
</html>