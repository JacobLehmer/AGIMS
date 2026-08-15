<?php
#need to retrieve all inventories
#need all inventories to have a little hide button
#clicking on inventory opens it up
include $_SERVER['DOCUMENT_ROOT'].'/DIMMSConfig.php';

session_start();

include $_SERVER['DOCUMENT_ROOT'].'/standardHeader.php';
include 'templates.php';

?>
<button onclick="document.location='/dmScreen.php'">Back to DM Screen</button>

<div id="ErrorSpace" class="errorSpace">
</div>

<h1>Campaign and Data Configuration</h1>
<div class="gridDisplay">
	<div class = "gridDisplayRow">
		<label for="DataDirectoryLocation">Data Directory</label>
		<input id="DataDirectoryLocation" class="usefulWidth" type="text" value="<?php echo $DIMMSLocation ?>"></input>
		<button onclick="createNewAtLocationAndSet()">Create New At Location and Set</button>
		<button onclick="set()">Set</button>
	</div>
</div>
<hr>
<h2>Campaigns</h2>
	<button onclick="updateCampaign()">Update</button>
	<button onclick="addNewCampaign()">Add New Campaign</button>
	<div id="CampaignDataLocation">
	</div>
	
<script>
 <?php if(isset($DIMMSLocation) && $DIMMSLocation != "") { ?>
	var campaignObject = <?php 
		if(!file_exists($DIMMSLocation.'/campaigns/campaigns.json'))
		{
			echo "[]";
		}
		else
		{	
			$mainCampaignFile = json_decode(file_get_contents($DIMMSLocation.'/campaigns/campaigns.json'));
			$index = 0;
			
			foreach($mainCampaignFile as $Campaign)
			{
				$mainCampaignFile[$index]->characters = json_decode(file_get_contents($DIMMSLocation.'/campaigns/'.$Campaign->directory.'/characters.json'));
				$index = $index + 1;
			}
			echo json_encode($mainCampaignFile); 
		}
	?>; 
	
	function refreshUnlessError()
	{
		if(this.responseText == "OK") refresh();
		else
		{
			ErrorSpace.innerHTML = this.responseText;
		}
	}
	
	function addNewCampaign()
	{
		let campaignDisplay = document.importNode(campaignConfigDisplayTemplate.content,true);
		campaignDisplay.querySelector(".standardBackground").dataset.campaignIndex = campaignObject.length-1;
		campaignDisplay.querySelector(".campaignNameDisplay").value = "New Campaign";
		campaignDisplay.querySelector(".visibleDisplay").checked = false;
		campaignDisplay.querySelector(".directoryDisplay").value = "NewCampaign";
		
		CampaignDataLocation.appendChild(campaignDisplay);
	}

	function updateCampaign()
	{
		const ajaxRequest = new XMLHttpRequest();
		ajaxRequest.open("POST","/dmTools/updateCampaignData.php");
		ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		ajaxRequest.onloadend = refreshUnlessError;

		ajaxRequest.send("campaignFile="+JSON.stringify(campaignObject));
	}
	
	function createNewAtLocationAndSet()
	{
		const ajaxRequest = new XMLHttpRequest();
		ajaxRequest.open("POST","/dmTools/setAGIMSDataDirectory.php");
		ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		ajaxRequest.onloadend = refreshUnlessError;

		ajaxRequest.send("AGIMSDirectory="+DataDirectoryLocation.value+"&process=createAndSet");
	}
	
	function set()
	{
		const ajaxRequest = new XMLHttpRequest();
		ajaxRequest.open("POST","/dmTools/setAGIMSDataDirectory.php");
		ajaxRequest.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		ajaxRequest.onloadend = refreshUnlessError;

		ajaxRequest.send("AGIMSDirectory="+DataDirectoryLocation.value+"&process=set");
	}

	function campaignNameChange(element)
	{
		let indexOfCampaign = element.parentElement.parentElement.dataset.campaignIndex;
		campaignObject[indexOfCampaign].name=element.value;
	}
	
	function campaignVisibleChange(element)
	{
		let indexOfCampaign = element.parentElement.parentElement.dataset.campaignIndex;
		campaignObject[indexOfCampaign].visible=element.checked?"default":"none";
	}
	
	function campaignDirectoryChange(element)
	{
		let indexOfCampaign = element.parentElement.parentElement.dataset.campaignIndex;
		campaignObject[indexOfCampaign].directory=element.value;
	}
	
	function characterNameChange(element)
	{
		let indexOfCampaign = element.parentElement.parentElement.parentElement.parentElement.dataset.campaignIndex;
		let characterIndex = element.parentElement.parentElement.dataset.characterIndex;
		campaignObject[indexOfCampaign].characters[characterIndex].name=element.value;
	}

	function inventoryPathChange(element)
	{
		let indexOfCampaign = element.parentElement.parentElement.parentElement.parentElement.dataset.campaignIndex;
		let characterIndex = element.parentElement.parentElement.dataset.characterIndex;
		campaignObject[indexOfCampaign].characters[characterIndex].inventory=element.value;
	}
	
	function inventoryNameChange(element)
	{
		let indexOfCampaign = element.parentElement.parentElement.parentElement.parentElement.dataset.campaignIndex;
		let characterIndex = element.parentElement.parentElement.dataset.characterIndex;
		campaignObject[indexOfCampaign].characters[characterIndex].inventoryName=element.value;
	}
	
	function addNewCharacter(element)
	{
		let indexOfCampaign = element.parentElement.dataset.campaignIndex;
		let character = {name:"New Character",inventory:"newCharacterInventory.json",inventoryName:"newCharacterInventory"}
		campaignObject[indexOfCampaign].characters.push(character);
		populatePage();
	}

	function populatePage()
	{
		CampaignDataLocation.innerHTML= "";
		for(campaign in campaignObject)
		{
			let currentCampaign = campaignObject[campaign];
			let campaignDisplay = document.importNode(campaignConfigDisplayTemplate.content,true);
			campaignDisplay.querySelector(".standardBackground").dataset.campaignIndex = campaign;
			campaignDisplay.querySelector(".campaignNameDisplay").value = currentCampaign.name;
			campaignDisplay.querySelector(".visibleDisplay").checked = currentCampaign.visible == "default";
			campaignDisplay.querySelector(".directoryDisplay").value = currentCampaign.directory;
			for(characterIndex in currentCampaign.characters)
			{
				let character = currentCampaign.characters[characterIndex];
				let characterDisplay = document.importNode(campaignConfigCharacterDisplayTemplate.content,true);
				characterDisplay.querySelector(".standardBackground").dataset.characterIndex = characterIndex;
				characterDisplay.querySelector(".characterNameDisplay").value = character.name;
				characterDisplay.querySelector(".inventoryPathDisplay").value = character.inventory ;
				characterDisplay.querySelector(".inventoryNameDisplay").value = character.inventoryName;
				
				campaignDisplay.querySelector(".characterArea").appendChild(characterDisplay);
			}
			CampaignDataLocation.appendChild(campaignDisplay);
		}
	}
	
populatePage();	

<?php } ?>
</script>
<?php

?>