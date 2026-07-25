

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
<select id='effectSelect' onchange='updateFromEffectSelect()'>
	<option default value='wound' data-whatCost=1>Wound</option>
	<option value='empower' data-whatCost=1>Empower Attack</option>
	<option value='heal' data-whatCost=1>Heal</option>
	<option value='restore' data-whatCost=10>Restore</option>
	<option value='ressurect' data-whatCost=100>Ressurect</option>
	<option value='animate' data-whatCost=2>Animate</option>
	<option value='modify' data-whatCost=2>Modify Prepared Spell</option>
	<option value='buff' data-whatCost=5>Buff</option>
	<option value='timeTravel' data-whatCost=1.21e9>Time Travel</option>
	<option value='transmute' data-whatCost=2>Transmute</option>
	<option value='nullifyMagic' data-whatCost=1>Nullify Magic</option>
	<option value='telekinesis' data-whatCost=1>Telekinesis</option>
	<option value='comprehend' data-whatCost=1>Comprehend</option>
	<option value='charm' data-whatCost=5>Charm</option>
	<option value='beserk' data-whatCost=10>Beserk</option>
	<option value='grantSpeech' data-whatCost=5>Grant Speech</option>
	<option value='magicalTarget' data-whatCost=1>Magical Target</option>
	<option value='magicalShield' data-whatCost=1>Magical Shield</option>
	<option value='teleport' data-whatCost=100>Teleport</option>
	<option value='summon' data-whatCost=10>Summon</option>
</select>
<br>
<p id='effectDescription'></p>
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
<input type='numeric' id='apReduction' value=0 min=0></input>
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
<button onclick='resetCalculator()'>Reset Calculator</button>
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

	var saveModScalingTable =
	{
		'armor':1,
		'body':2,
		'mind':2,
		'agility':2,
	}
	
	var descriptionPack = 
	{
		'wound':"This spell will do direct damage. The exact nature of the damage is left up to the caster. Fire,Frost, and Forcewill all be a wound.",
		'empower':"This spell will empower a ranged or melee attack, the effects of the spell are in addition to all other effects from the attack",
		'heal':"This spell will heal wounds based on intensity. Some enemies may recieve the opposite effect. This does not heal status conditions",
		'restore':"This spell will fix a single status condition per intensity, a missing limb is 5 status conditions",
		'ressurect':"This spell will cleanly ressurect a dead sapient creature from it's corpse, intensity is days since death. If the dead creature does not wish to return to the living a husk will be created instead",
		'animate':"This spell will allow the puppeting of an inanimate object. Some objects, like a rock, may not be able to move on their own. Some objects, like chests or doors, could fly open. When used on a corpse a skeleton is raised with limited programability.",
		'modify':"This spell allows the modification of a prepared spell. A prepared spell is a locked in spell effect created from spell crafting. For instance if a spell was created for a direct damage firebolt then this effect can be used to have that spell target multiple enemies. The cost of this is the sum from these calculations and the cost of the original spell.",
		'buff':"This spell allow the temporary increase in the base stats of the target.",
		'timeTravel':"This spell allows travelling through time, every additonal thousand years forward or backwards costs and additional .01 Gigawhat",
		'transmute': "This spell allows transforming one material into another, intensity is based on one hundredth of a unit of encumbrance.",
		'nullifyMagic':"This spell prevents other spells and magical effects from being cast and/or having an effect. For instance a field of magical fire can be extingushed with a blast of nullifying energy. Intensity of nullify magic is subtracted from intensity of spell being nullified.",
		'telekinesis':"This spell allows moving objects at range. Intensity represents the multiplicative product of how much encumbrance something is and the distance in inches it will be moved.",
		'comprehend':"This spell allows the target to understand any spoken, written, signed, or any other form of intentional communication from a sapient being that was not previously understood.",
		'charm':"This spell forces the target to be more amienable to the caster. The exact effect is dependant on the target's inital feelings towards the caster. For instance, a pressganged bandit is much easier to make non-violent towards you than a spite filled deamon. Similarly, it would be easier to convice a beggar to give the shirt off their back than convince a banker to sign over their wealth. Intensity affects the probability of sucess.",
		'beserk':"This spell forces targets to become hostile to everything.",
		'grantSpeech':"This spell bestows creative sapience onto an object or creature previously incapable of it. The effect may become permanent under certain circumstances. The caster will always understand the target, but others may not. ",
		'magicalTarget':"Causes intensity temporary hitpoits to the caster, all range attacks in the spell effect must target the caster, even if moving through the effect",
		'magicalShield':"Creates a 6 inch tall piece of semi-transparent magical terrain, of intensity wounds, this terrain can be moved through and provides 1 level of cover",
		'teleport':"Teleports willing creatures within the spell effect an intensity*10inch distance of the casters choosing",
		'summon':"Summons intensity wounds of friendly models"
		}
	
	function updateFromEffectSelect()
	{
		effectDescription.innerHTML = descriptionPack[effectSelect.value];
	}
	
	function resetCalculator()
	{
		location.reload();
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
		let effectBase = Math.abs(parseInt(effectSelect.selectedOptions[0].dataset.whatcost));
		let EffectSizeScaling = getEffectSizeScaling();
		let saveModScaling = saveModScalingTable[saveSelection.value];
		let intensityScaling = effectSizeSelect.value == 'blast' ? 1 : Math.abs(intensity.value);
		let independantEffectLocationsScaling = Math.abs(targeting.value);
		let distanceScaling = Math.abs( Math.ceil(distance.value/6) + 1);
		let durationScaling = Math.abs(duration.value);
		let armorPenetration = Math.abs(parseInt(apReduction.value));
		armorPenetration += 1;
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

	updateFromEffectSelect();

</script>
</html>