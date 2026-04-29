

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


<h1>MAGIC CALCULATOR</h2>
<label for='effectSelect'>Effect</label>
<select id='effectSelect' >
	<option default value='wound'>Wound</option>
	<option value='heal'>Heal</option>
	<option value='animate'>Animate</option>
	<option value='cast'>Cast Spell</option>
	<option value='buff'>Buff</option>
	<option value='timeTravel'>Time Travel</option>
	<option value='transmute'>Transmute</option>
	<option value='counterSpell'>Counter Spell</option>
	<option value='telekinesis'>Telekinesis</option>
</select>
<br>
<label for='targeting'>Independant Effect Locations</label>
<input type='number' id='targeting' value='1'></input>
<br>
<label for='intensity'>Intensity</label>
<input type='number' id='intensity' value='1'></input>
<br>
<label for='distance'>Distance</label>
<input type='number' id='distance' value='0'>Inches</input>
<br>
<label for='duration'>Duration</label>
<input type='number' id='duration' value='1'></input>
<br>
<fieldset>
<legend>Effect Size</legend>
<label for='effectSizeSelect'>Effect Size Type</label>
<select id='effectSizeSelect'>
	<option default value='point'>Point</option>
	<option value='blast'>Blast</option>
	<option value='line'>Line</option>
	<option value='cone'>Cone</option>
	<option value='uniformSquare'>Square</option>
	<option value='uniformCircle'>Circle</option>
	<option value='freeform'>Freeform</option>
</select>
<br>
<p>Primary Dimension is Radius, Line Length, Cone Length, Square Side Length, or Freeform Surface Area</p>
<label for='effectSizePrimary'>Primary Dimension</label>
<input type='numeric' id='effectSizePrimary'></input>
<p>Secondary Dimension is Cone Angle</p>
<label for='effectSizeSecondary'>Secondary Dimension</label>
<input type='numeric' id='effectSizeSecondary'></input>
</fieldset>
<label for='apReduction'>Armor Piercing</label>
<input type='numeric' id='apReduction' value=0></input>
<br>
<label for='saveSelection'>Save</label>
<select id='saveSelection'>
	<option default value='armor'>Armor</option>
	<option value='body'>Body</option>
	<option value='mind'>Mind</option>
	<option value='agility'>Agility</option>
</select>
<br>
<label for='armorSave'>Armor Save</label>
<input type='numeric' id='armorSave' value=2></input>
<br>
<button onclick='calculateWhats()'>Calculate</button>
<div id='resultsGoHere'>
</div>

<template id="blastEffectTable">
	<table>
	<tr>
		<th colspan="2">
			BLAST EFFECTS TABLE
		</th>
	</tr>
	<tr>
		<th>Distance From Center</th>
		<th>Effect Intensity</th>
	</tr>
	</table>
</template>

</body>
<script>
	let blastTable=[];

	var effectWhatMapping =
	{
		'wound':1,
		'heal':1,
		'animate':2,
		'cast':2,
		'buff':5,
		'timeTravel':1.21e9,
		'transmute':15,
		'counterSpell':1,
		'telekinesis':1
	}
	
	var saveModScalingTable =
	{
		'armor':1,
		'body':2,
		'mind':2,
		'agility':2,
	}
	
	function blastCalculate()
	{
		blastTable=[];

		
		//the cost is 4Xeffect intensity at .5
		//at maximum radius the .5 inch is 1 effect intensity
		let blastRadius = effectSizePrimary.value;
		let ringCount = blastRadius/.5;
		
		let currentLevel = blastRadius;
		let secondRadius = blastRadius - .5 >= 0.0 ? blastRadius - .5 : 0.0;
		let intensityVolume = blastRadius*blastRadius*Math.PI - secondRadius*secondRadius*Math.PI;
		for(let ringIndex = 0; ringIndex < ringCount; ringIndex ++)
		{
			currentRadius = (ringIndex+1)*.5;
			currentLevel = currentRadius*currentRadius*Math.PI;
			secondRadius = currentRadius - .5 >= 0.0 ? currentRadius - .5 : 0.0;
			secondLevel = secondRadius*secondRadius*Math.PI;
			let ringSA = currentLevel-secondLevel;
			blastTable.push(Math.round(intensityVolume/(ringSA)));
		}
		
		return blastTable[0]*4;
	}
	
	function getEffectSizeScaling()
	{
		switch(effectSizeSelect.value)
		{
			case 'point': return 1;
			case 'blast': return blastCalculate();
			case 'line': return effectSizePrimary.value;
			case 'cone': return Math.PI*(effectSizePrimary.value*effectSizePrimary.value)/(360.0/effectSizeSecondary.value);
			case 'uniformSquare': return effectSizePrimary.value*effectSizePrimary.value;
			case 'uniformCircle': return Math.PI*(effectSizePrimary.value*effectSizePrimary.value);
			case 'freeform': return effectSizePrimary.value*2;
		}
	}

	function calculateWhats()
	{
		let effectBase = effectWhatMapping[effectSelect.value];
		let EffectSizeScaling = getEffectSizeScaling();
		let saveModScaling = saveModScalingTable[saveSelection.value];
		let intensityScaling = effectSizeSelect.value == 'blast' ? 1 : intensity.value;
		let independantEffectLocationsScaling = targeting.value;
		let distanceScaling = Math.ceil(distance.value/6) + 1;
		let durationScaling = duration.value;
		let armorPenetration = parseInt(apReduction.value) + 1;
		let armorDevalue= parseInt(armorSave.value);
		armorDevalue = armorDevalue <= 1 ? armorDevalue = 0 : armorDevalue - 2;
	
		let armorReduction = 1 + armorDevalue*.25;
		
		let whatTotalCost = effectBase*EffectSizeScaling*saveModScaling*intensityScaling*independantEffectLocationsScaling*distanceScaling*durationScaling*armorPenetration*armorReduction;
		resultsGoHere.innerHTML = Math.floor(whatTotalCost) + " Whats";
		if(effectSizeSelect.value == 'blast')
		{
		
			resultsGoHere.appendChild(document.importNode(blastEffectTable.content,true));

			let blastTableHTML = resultsGoHere.lastElementChild;
			for(let blastRingIndex =0; blastRingIndex < blastTable.length;blastRingIndex++)
			{
				let row = document.createElement("tr");
				let range = document.createElement("td");
				let effect = document.createElement("td");
			
				range.innerHTML = (blastRingIndex+1)*.5;
				effect.innerHTML = (blastTable[blastRingIndex]);
		
				row.appendChild(range);
				row.appendChild(effect);
				blastTableHTML.appendChild(row);
			}
		}
	}

</script>
</html>