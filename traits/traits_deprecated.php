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
<button onclick="downloadJson()">Download</button>

<h1>Unnamed TTRPG Traits Page</h2>

<div id="mainDisplay" class="gridDisplay">
	<h1>Apocalypse</h1>
	<div class="gridDisplayRow">
		<label class="traitsApocalypse description">End the world<input type="checkbox"><span class="standardBackground ">
		<b>Requires Earthquake</b><br><b>Requires Shatter the Sky</b><br><b>Requires Witness the Unknowable</b><br><b>Requires Bend to my Will</b><br><b>Requires Perfect Being</b>
		<br><b>Requires Fabric of Reality</b><br>You have the choice to end the world
		</span></label>
	</div>
	<h1>Combat</h1>
	<h2>Offense</h2>
	<h3>Ranged</h3>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Improve Ranged Attack<input type="checkbox"><span class="standardBackground">Add one to Ranged Attack on character sheet.</span></label>
		<label class="traitsRanged description">More Improve Ranged Attack<input type="checkbox"><span class="standardBackground">Add one to Ranged Attack on character sheet.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Attack in melee<input type="checkbox"><span class="standardBackground">Can perform ranged attacks while in melee.</span></label>
		<label class="traitsRanged description">Disengage<input type="checkbox"><span class="standardBackground">Free disengage attack while in melee.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Ignore Cover<input type="checkbox"><span class="standardBackground">Ignore one layer of cover.</span></label>
		<label class="traitsRanged description">Negate Cover<input type="checkbox"><span class="standardBackground"><b>Requires 4 Ranged Attack</b>Ignore an additional layer of cover.</span></label>
		<label class="traitsRanged description">Chastise Cover<input type="checkbox"><span class="standardBackground"><b>Requires 5 Ranged Attack</b>Ignore one more additional layer of cover.</span></label>
		<label class="traitsRanged description">Violent Intution<input type="checkbox"><span class="standardBackground"><b>Requires 6 Ranged Attack</b>Able to target non-visible units, giving them 4 layers of cover</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Extra ranged attack<input type="checkbox"><span class="standardBackground">Gain Extra Ranged Attack.</span></label>
		<label class="traitsRanged description">Second Extra ranged attack<input type="checkbox"><span class="standardBackground"><b>Requires 4 Ranged Attack</b>Gain Another Ranged Attack.</span></label>
		<label class="traitsRanged description">Third Extra ranged attack<input type="checkbox"><span class="standardBackground"><b>Requires 5 Ranged Attack</b>Gain Yet Another Ranged Attack.</span></label>
		<label class="traitsRanged description">Mow them down<input type="checkbox"><span class="standardBackground"><b>Requires 6 Ranged Attack</b>Ranged attacks no limited by range, ignoring all cover.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Increased Damage<input type="checkbox"><span class="standardBackground">1 extra damage on ranged attacks</span></label>
		<label class="traitsRanged description">Weakpoints<input type="checkbox"><span class="standardBackground"><b>Requires 4 Ranged Attack</b>1 Extra Damage on ranged attacks and 1 Extra Ap</span></label>
		<label class="traitsRanged description">Staggering Draw<input type="checkbox"><span class="standardBackground"><b>Requires 5 Ranged Attack</b>2 Extra Damage and 2 Extra AP on ranged attacks</span></label>
		<label class="traitsRanged description">Incredible Ammunition<input type="checkbox"><span class="standardBackground"><b>Requires 6 Ranged Attack</b>5 Extra Damage and 5 Extra AP on ranged attacks</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Bullseye<input type="checkbox"><span class="standardBackground">Can reroll action attack and extra attacks.</span></label>
		<label class="traitsRanged description">Hit the apple<input type="checkbox"><span class="standardBackground"><b>Requires 4 Ranged Attack</b>Can reroll action attack and extra attacks again.</span></label>
		<label class="traitsRanged description">Split the card<input type="checkbox"><span class="standardBackground"><b>Requires 5 Ranged Attack</b>Can reroll action attack and extra attacks a third time.</span></label>
		<label class="traitsRanged description">Aiming is unecessary<input type="checkbox"><span class="standardBackground"><b>Requires 6 Ranged Attack</b>Ranged attacks do not miss.</span></label>
	</div>
		<div class="gridDisplayRow">
		<label class="traitsRanged description">Blot out the sun<input type="checkbox"><span class="standardBackground">
		<b>Requires Violent Intuition</b><br><b>Requires Mow them Down</b><br><b>Requires Incredible Ammunition</b><br><b>Requires Aiming is unecessary</b><br>
		Gain a special ranged attack, Blot out the Sun, Gain a free ranged attack against all models in a 6 inch radius from a point you choose up to 24 inches away from you. 
		</span></label>
		<label class="traitsRanged description">The only shot that mattered<input type="checkbox"><span class="standardBackground">Instantly kill a target that has less than 50 wounds, no save allowed</span></label>
		<label class="traitsRanged description">Roofs will not save you<input type="checkbox"><span class="standardBackground">Blot out the sun destroys any terrain hit</span></label>
		<label class="traitsRanged description">Shatter the Sky<input type="checkbox"><span class="standardBackground">Can target a nearby celestial body, causing pieces to fall</span></label>
	</div>
	<h3>Melee</h3>
			<div class="gridDisplayRow">
				<label class="traitsMelee description">Reroll Attacks<input type="checkbox"><span class="standardBackground">Can reroll action and extra attacks.</span></label>
				<label class="traitsMelee description">Seriously Reroll Attacks<input type="checkbox"><span class="standardBackground"><b>Requires 4 Melee Attack</b>Can reroll action and extra attacks again</span></label>
				<label class="traitsMelee description">Stupendiously Reroll Attacks<input type="checkbox"><span class="standardBackground"><b>Requires 5 Melee Attack</b>Can reroll action and extra attacks a third time</span></label>
				<label class="traitsMelee description">Perfectly reliable accuracy<input type="checkbox"><span class="standardBackground"><b>Requires 6 Melee Attack</b>Melee attacks do not miss</span></label>
			</div>
			<div class="gridDisplayRow">
				<label class="traitsMelee description">+1 to AP<input type="checkbox"><span class="standardBackground">+1 AP to all melee attacks.</span></label>
				<label class="traitsMelee description">More +2 to AP<input type="checkbox"><span class="standardBackground"><b>Requires 4 Melee Attack</b> Additional +2 AP to all melee attacks.</span></label>
				<label class="traitsMelee description">Even more +4 to AP<input type="checkbox"><span class="standardBackground"><b>Requires 5 Melee Attack</b>Even more additional +4 AP to all melee attacks.</span></label>
				<label class="traitsMelee description">Devestating Charge<input type="checkbox"><span class="standardBackground"><b>Requires 6 Melee Attack</b>A charge attack provides an additional 8 AP and 4 damage.</span></label>
			</div>
			<div class="gridDisplayRow">
				<label class="traitsMelee description">Improve Melee Attack<input type="checkbox"><span class="standardBackground">Add one to melee attack on character sheet.</span></label>
				<label class="traitsMelee description">More Improve Melee Attack<input type="checkbox"><span class="standardBackground">Add one to melee attack on character sheet.</span></label>
			</div>
			<div class="gridDisplayRow">
				<label class="traitsMelee description">+1 Damage<input type="checkbox"><span class="standardBackground">One additional damage to all melee attacks.</span></label>
				<label class="traitsMelee description">More Damage<input type="checkbox"><span class="standardBackground"><b>Requires 4 Melee Attack</b>Two more additional damage to all melee attacks.</span></label>
				<label class="traitsMelee description">Incredible Damage<input type="checkbox"><span class="standardBackground"><b>Requires 5 Melee Attack</b>Four more additional damage to all melee attacks.</span></label>
				<label class="traitsMelee description">Cataclysmic Cleave<input type="checkbox"><span class="standardBackground"><b>Requires 6 Melee Attack</b>Cleave Does 8 additional damage, 4 additional ap and knocks all enemies affected 4 inches.</span></label>
			</div>
			<div class="gridDisplayRow">
				<label class="traitsMelee description">Merciless Juggernaut<input type="checkbox"><span class="standardBackground">
				<b>Requires Devestating Charge</b><br><b>Requires Cataclysmic Cleave</b><br><b>Requires Perfectly Reliable Accuracy</b><br><b>Requires Flurry Of Blows</b><br>Move through enemy models, moving through causes anything with a 1 inch base to be knocked back 6 inches, 2 inch base to be knocked back 3 inches, 4 inch base knocked back 1 inch, and anything larger to be knocked prone, triggers flurry of blows.
				</span></label>
				<label class="traitsMelee description">Execution<input type="checkbox"><span class="standardBackground">
				Gain a new special melee attack, Execution, 20 additional damage, 20 additional ap, attack through a model and end up on the other side. 
				</span></label>
				<label class="traitsMelee description">Living Engine of Destruction<input type="checkbox"><span class="standardBackground">
				Walk through terrain, destroying it in the process if so desired.
				</span></label>
				<label class="traitsMelee description">Earthquake<input type="checkbox"><span class="standardBackground">
				Drive your weapon into the very earth, causing an earthquake and fissure to open.
				</span></label>
			</div>
			<div class="gridDisplayRow">
				<label class="traitsMelee description">+2" to Charge<input type="checkbox"><span class="standardBackground">+2" to making a charge attack.</span></label>
				<label class="traitsMelee description">Greater Charge<input type="checkbox"><span class="standardBackground"><b>Requires 4 Melee Attack</b>additonal 4" to making a charge attack.</span></label>
				<label class="traitsMelee description">Greatest Charge<input type="checkbox"><span class="standardBackground"><b>Requires 5 Melee Attack</b>additional 8" to making a charge attack.</span></label>
				<label class="traitsMelee description">Delerious Disengage<input type="checkbox"><span class="standardBackground"><b>Requires 6 Melee Attack</b>Disengage has ap, and knocks everything in engagement back 4 inches and you can move back 8</span></label>
			</div>
			<div class="gridDisplayRow">
				<label class="traitsMelee description">Extra melee Attack<input type="checkbox"><span class="standardBackground">Gain Extra Melee attack.</span></label>
				<label class="traitsMelee description">Second Extra melee Attack<input type="checkbox"><span class="standardBackground"><b>Requires 4 Melee Attack</b> Gain Another Extra Melee attack.</span></label>
				<label class="traitsMelee description">Third Extra melee Attack<input type="checkbox"><span class="standardBackground"><b>Requires 5 Melee Attack</b> Gain Yet Another Extra Melee attack.</span></label>
				<label class="traitsMelee description">Flurry of Blows<input type="checkbox"><span class="standardBackground"><b>Requires 6 Melee Attack</b> Make a free standing attack against anything in your engagment zone at the start of your turn, end of your turn, start and end of any enemy unit's turn if they are in your engagement zone.</span></label>
			</div>
			<div class="gridDisplayRow">
				<label class="traitsMelee description">Block +2 Armor<input type="checkbox"><span class="standardBackground">Block instead of actioning for +2 armor until your next turn.</span></label>
				<label class="traitsMelee description">Additonal +4 Armor<input type="checkbox"><span class="standardBackground">Block gives an additional +4 armor until your next turn.</span></label>
			</div>
	<h3>Speed</h3>
	<div class="gridDisplayRow">
		<label class="traitsSpeed description">Improve Agility<input type="checkbox"><span class="standardBackground">Add one to Agility on character sheet</span></label>
		<label class="traitsSpeed description">More Improve Agility<input type="checkbox"><span class="standardBackground">Add one to Agility on character sheet</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSpeed description">+2" movement<input type="checkbox"><span class="standardBackground">Always have +2" of movement</span></label>
		<label class="traitsSpeed description">Fantastic speed<input type="checkbox"><span class="standardBackground"><b>Requires 4 Agility</b>have an Additional +4" of movement</span></label>
		<label class="traitsSpeed description">Impossible speed<input type="checkbox"><span class="standardBackground"><b>Requires 5 Agility</b>have an Additional +8" of movement</span></label>
		<label class="traitsSpeed description">Incorporeal Movement<input type="checkbox"><span class="standardBackground"><b>Requires 6 Agility</b>Able to move through terrain, does not trigger any engagement zone effects</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSpeed description">Dash<input type="checkbox"><span class="standardBackground">Run Instead of actioning for double movement this turn</span></label>
		<label class="traitsSpeed description">Impossible Dash<input type="checkbox"><span class="standardBackground"><b>Requires 5 Agility</b>Dash gives quadruple movement instead of double</span></label>
	</div>
	<h3>Magic</h3>
	<div class="gridDisplayRow">
		<label class="traitsMagic description">Improve Magic<input type="checkbox"><span class="standardBackground">Add one to magic on character sheed</span></label>
		<label class="traitsMagic description">Improve Magic Again<input type="checkbox"><span class="standardBackground">Add one to magic on character sheed</span></label>
	</div>
	
	<div class="gridDisplayRow">
		<label class="traitsMagic description">Almost Double What<input type="checkbox"><span class="standardBackground">Whats is increased by one and a half</span></label>
		<label class="traitsMagic description">Triple What<input type="checkbox"><span class="standardBackground"><b>Requires 4 Magic</b>Triple Number of whats again</span></label>
		<label class="traitsMagic description">Five times the whats<input type="checkbox"><span class="standardBackground"><b>Requires 5 Magic</b>Five times the current number of whats</span></label>
		<label class="traitsMagic description">Whats from the what<input type="checkbox"><span class="standardBackground"><b>Requires 6 Magic</b>Always start combat with full whats, gain 100 whats at the start of your turn only in combat</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsMagic description">Destruction<input type="checkbox"><span class="standardBackground">What cost of wound halved</span></label>
		<label class="traitsMagic description">Obliteration<input type="checkbox"><span class="standardBackground"><b>Requires 4 Magic</b>For wound effects a point effect is always a blast of 2 inches at no cost. Blast effects are always 2 inches larger for free.</span></label>
		<label class="traitsMagic description">Desolation<input type="checkbox"><span class="standardBackground"><b>Requires 5 Magic</b>For wound effects a point effect is an additional 4 inches at no cost. Blast effects are an additional 4 inches larger for free. </span></label>
		<label class="traitsMagic description">Annihilation<input type="checkbox"><span class="standardBackground"><b>Requires 6 Magic</b>For wound effects there is 4 additional effect locations for free.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsMagic description">Armor Affinity <input type="checkbox"><span class="standardBackground">One less armor save for purposes of what calculation</span></label>
		<label class="traitsMagic description">Second Skin <input type="checkbox"><span class="standardBackground"><b>Requires 5 Body</b>Armor does not reduce magic at all</span></label>
	</div>
	
	<div class="gridDisplayRow">
		<label class="traitsMagic description">Teleport<input type="checkbox"><span class="standardBackground">What cost of teleport halved</span></label>
		<label class="traitsMagic description">Long Range Teleport<input type="checkbox"><span class="standardBackground"><b>Requires 4 Magic</b>What cost of teleport is divided by 10 </span></label>
		<label class="traitsMagic description">Cross Country Teleport<input type="checkbox"><span class="standardBackground"><b>Requires 5 Magic</b>What cost of teleport divided by 1000</span></label>
		<label class="traitsMagic description">Inter Continental Ballistic Teleport<input type="checkbox"><span class="standardBackground"><b>Requires 6 Magic</b>What cost of teleport divided by 5000</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsMagic description">Animate Dead<input type="checkbox"><span class="standardBackground">What cost of animate quartered when used on corpse</span></label>
		<label class="traitsMagic description">See through their eyes, Hear through their ears<input type="checkbox"><span class="standardBackground"><b>Requires 4 Magic</b>Can see what animated corpses see, can hear what animated corpses hear</span></label>
		<label class="traitsMagic description">Cruel vestige of life<input type="checkbox"><span class="standardBackground"><b>Requires 5 Magic</b>Able to bestow an amount of thinking to animated corpses</span></label>
		<label class="traitsMagic description">Undead Legions<input type="checkbox"><span class="standardBackground"><b>Requires 6 Magic</b>Able to lend magical power to animated corpses and animated corpses can lead armies and have complex agendas</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsMagic description">Summon<input type="checkbox"><span class="standardBackground">What cost of summoning halved</span></label>
		<label class="traitsMagic description">Sustained Allies<input type="checkbox"><span class="standardBackground"><b>Requires 4 Magic</b>Every duration is 5 times longer</span></label>
		<label class="traitsMagic description">Ally of Deamons<input type="checkbox"><span class="standardBackground"><b>Requires 5 Magic</b>An intensity of 20 will summon a powerful creature, if available</span></label>
		<label class="traitsMagic description">Friends Forever<input type="checkbox"><span class="standardBackground"><b>Requires 6 Magic</b>Summons are permanent until killed</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsMagic description">See through time<input type="checkbox"><span class="standardBackground">
		<b>Requires Whats from the what</b><br><b>Requires Inter Continental Ballistic Teleport</b><br><b>Requires Undead Legions or Freinds Forever</b><br><b>Requires Annihilation</b><br>
		Time travel costs 100 Whats to activate and 1 what per hour travelled
		</span></label>
		<label class="traitsMagic description">We go together<input type="checkbox"><span class="standardBackground">
		Time travel can affect up to 20 willing targets for free
		</span></label>
		<label class="traitsMagic description">Gateways to imagination<input type="checkbox"><span class="standardBackground">
		Teleport works to and from other dimensions, even those never witnessed
		</span></label>
		<label class="traitsMagic description">Witness the unknowable<input type="checkbox"><span class="standardBackground">
		Questions can be asked, and answers will be given
		</span></label>
	</div>
	<h2>Defense</h2>
	<div class="gridDisplayRow">
		<label class="traitsDefense description">Improve Body<input type="checkbox"><span class="standardBackground">Add one to Body on character sheet</span></label>
		<label class="traitsDefense description">Improve Body More<input type="checkbox"><span class="standardBackground">Add one to Body on character sheet</span></label>
	</div>
		<div class="gridDisplayRow">
			<label class="traitsDefense description">Legendary Constitution<input type="checkbox"><span class="standardBackground">
			<b>Requires Magnanamous</b><br><b>Requires Indestructible</b><br><b>Requires Simply Massive</b><br><b>Requires Incorporeal Movement</b><br>
				Additional 32 Wounds
			</span></label>
			<label class="traitsDefense description">Invulnerable<input type="checkbox"><span class="standardBackground">
				Have +16 Armor
			</span></label>
			<label class="traitsDefense description">Unmovable<input type="checkbox"><span class="standardBackground">
				Completely unaffected by any movemnet effects.
			</span></label>
			<label class="traitsDefense description">Perfect Being<input type="checkbox"><span class="standardBackground">
				Automatically heal 25 wounds at the start of your turn. No damage can kill you unless on one wound. 
			</span></label>
		</div>
	
	<div class="gridDisplayRow">
		<label class="traitsDefense description">Stocky<input type="checkbox"><span class="standardBackground">Two more wounds</span></label>
		<label class="traitsDefense description">Healthy<input type="checkbox"><span class="standardBackground"><b>Requires 4 Body</b>Four more wounds</span></label>
		<label class="traitsDefense description">Robust<input type="checkbox"><span class="standardBackground"><b>Requires 5 Body</b>Eight more wounds</span></label>
		<label class="traitsDefense description">Magnanamous<input type="checkbox"><span class="standardBackground"><b>Requires 6 Body</b>Sixteen more wounds</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsDefense description">Agility Save<input type="checkbox"><span class="standardBackground">Make an agility save instead of an armor save</span></label>
		<label class="traitsDefense description">Incredibly Nimble<input type="checkbox"><span class="standardBackground">Agility saves can be rerolled 3 times</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsDefense description">+1 to Armor<input type="checkbox"><span class="standardBackground">Always have +1 Additional Armor</span></label>
		<label class="traitsDefense description">Tough<input type="checkbox"><span class="standardBackground"><b>Requires 4 Body</b>Have +2 Additional Armor</span></label>
		<label class="traitsDefense description">Armored<input type="checkbox"><span class="standardBackground"><b>Requires 5 Body</b>Have +4 Additional Armor</span></label>
		<label class="traitsDefense description">Indestructible<input type="checkbox"><span class="standardBackground"><b>Requires 6 Body</b>Have +8 Additional Armor</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsDefense description">Reroll Saves<input type="checkbox"><span class="standardBackground">Reroll 1 save per round</span></label>
	</div>
	<h2>Support</h2>
		<div class="gridDisplayRow">
			<label class="traitsSupport description">Improve Mind<input type="checkbox"><span class="standardBackground">Add one to Mind on character sheet</span></label>
			<label class="traitsSupport description">Improve Mind More<input type="checkbox"><span class="standardBackground">Add one to Mind on character sheet</span></label>
		</div>

		<div class="gridDisplayRow">
			<label class="traitsSupport description">And the world loves me<input type="checkbox"><span class="standardBackground">
			<b>Requires Together we stand</b><br><b>Requires Incredible Barrier</b><br><b>Requires Blank Their Minds</b><br><b>Requires You have no power here</b><br>
			Non violent, to you, sapient creatures will always take up arms and follow you to the end
			</span></label>
			<label class="traitsSupport description">But the world hates itself<input type="checkbox"><span class="standardBackground">
			Violent, to you, enemys must pass a mind save or go beserk when trait holder is visible
			</span></label>
			<label class="traitsSupport description">Material concerns<input type="checkbox"><span class="standardBackground">
			Transmute spell effect costs divided by 1000
			</span></label>
			<label class="traitsSupport description">Bend to my will<input type="checkbox"><span class="standardBackground">
			Telekinesis is free, and affects any piece of terrain
			</span></label>
		</div>
		
	<h3>Medical</h3>
	
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Heal<input type="checkbox"><span class="standardBackground">What cost of heal and restore effect halved</span></label>
		<label class="traitsSupport description">Ressurection<input type="checkbox"><span class="standardBackground"><b>Requires 4 Mind</b>What cost of heal and restore effect halved again, ressurect effect cost halved</span></label>
		<label class="traitsSupport description">Recall<input type="checkbox"><span class="standardBackground"><b>Requires 5 Mind</b>Ressurect no longer requires a corpse, the memory of a lost sapient being is all that is required</span></label>
		<label class="traitsSupport description">Together we stand<input type="checkbox"><span class="standardBackground"><b>Requires 6 Mind</b>Friendly models within 6 inches of the caster share a single health pool, comprised of the sum of all individuals times the number of models. No one falls until pool reaches zero</span></label>
	</div>
	<h3>Blocking</h3>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Wide Area<input type="checkbox"><span class="standardBackground">For purposes of determining cover, your model's base is 3 times as wide</span></label>
		<label class="traitsSupport description">Engaugment<input type="checkbox"><span class="standardBackground"><b>Requires 4 Body</b>For purposes of determining engagement, your model's base is 3 times as wide</span></label>
		<label class="traitsSupport description">Reactions<input type="checkbox"><span class="standardBackground"><b>Requires 5 Body</b>Instead of one reaction per turn, you have 6</span></label>
		<label class="traitsSupport description">Simply massive<input type="checkbox"><span class="standardBackground"><b>Requires 6 Body</b>For purposes of determining cover or engagement, your model's base is 6 times as wide</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Double Cover<input type="checkbox"><span class="standardBackground">Instead of one layer of cover, your model is two</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Magical Shield<input type="checkbox"><span class="standardBackground">What cost of magical shield is halved</span></label>
		<label class="traitsSupport description">Semi opaque<input type="checkbox"><span class="standardBackground"><b>Requires 4 Mind</b>Only friendly models can see through magical shield</span></label>
		<label class="traitsSupport description">Unnoticed<input type="checkbox"><span class="standardBackground"><b>Requires 5 Mind</b>Magical shield is invisible and selectively makes things invisible on one side</span></label>
		<label class="traitsSupport description">Incredible Barrier<input type="checkbox"><span class="standardBackground"><b>Requires 6 Mind</b>Magical Shield cannot be passed through by enemy models and is immune to instant terrain destruction effects</span></label>
	</div>
	<h3>Intercession</h3>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Damage on move past<input type="checkbox"><span class="standardBackground">Gain a free melee attack on any model moving through, or into, your engagement zone.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Slow the enemy<input type="checkbox"><span class="standardBackground">Half all movement past your model, when an enemy moves through your engagement zone.</span></label>
		<label class="traitsSupport description">HALT<input type="checkbox"><span class="standardBackground">End movement past your model, when an enemy moves through your engagement zone.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Counter Spell<input type="checkbox"><span class="standardBackground">Spells using nullify magic effect can be cast as a reaction, and are not affected by armor</span></label>
		<label class="traitsSupport description">Antimagical<input type="checkbox"><span class="standardBackground"><b>Requires 4 Mind</b>What cost of nullify magic quartered</span></label>
		<label class="traitsSupport description">Begone Foul Creature<input type="checkbox"><span class="standardBackground"><b>Requires 5 Mind</b>Nullify magic forces mind saves on summoned and animated creatures at 4ap, banishing them on failure</span></label>
		<label class="traitsSupport description">Blank Their Minds<input type="checkbox"><span class="standardBackground"><b>Requires 6 Mind</b> Nullify magic forces mind save on any and all chosen targets over 25 whats, at 6ap. Paralyzing the target on failure</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Reactive Charge<input type="checkbox"><span class="standardBackground">Gain a reactive charge attack if an enemy finishes it's move within 4 inches of your model.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Magical Target<input type="checkbox"><span class="standardBackground">What cost of magical targed halved</span></label>
		<label class="traitsSupport description">+2 Armor<input type="checkbox"><span class="standardBackground"><b>Requires 4 Mind</b>+2 to armor save when Magical target is cast</span></label>
		<label class="traitsSupport description">Incredible Durability<input type="checkbox"><span class="standardBackground"><b>Requires 5 Mind</b>When magical target is cast, you will always have one wound remaining at the start of your turn</span></label>
		<label class="traitsSupport description">You have no power here<input type="checkbox"><span class="standardBackground"><b>Requires 6 Mind</b>When magical target is cast, you gain a free ranged attack at any range, or a free teleport and free melee standing attack at any range against anything that wounds you.</span></label>
	</div>
	

	
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Always in Front<input type="checkbox"><span class="standardBackground">For the purposes of determining cover, your model is always in front of friendly models.</span></label>
	</div>
	
	<h1>Non Combat</h1>
	<div class="gridDisplayRow">
		<label class="traitsCreativity description">Economic Incentives<input type="checkbox"><span class="standardBackground">
		<b>Requires Quadruple Production</b><br><b>Requires Lets not go that way</b><br><b>Cant lie to me</b><br>
			Any currency is useful currency. People will always take a bribe.
		</span></label>
		<label class="traitsCreativity description">Incredible Lineage<input type="checkbox"><span class="standardBackground">
			Wherever, whenever, and however, you have a claim to the throne, can be put on the official ballot, and have a dry place to stay for free.
		</span></label>
		<label class="traitsCreativity description">Men oxen and goats<input type="checkbox"><span class="standardBackground">
			Pack animals will no longer be endangered when left unprotected. And pack animals do not consume nutrition.
		</span></label>
		<label class="traitsCreativity description">Fabric of Reality<input type="checkbox"><span class="standardBackground">
			You see the strings that control the system, careful hemming can have glorious outcomes.
		</span></label>
	</div>
	
	<h2>Creativity</h2>
	
	<div class="gridDisplayRow">
		<label class="traitsCreativity description">Improve Creativity<input type="checkbox"><span class="standardBackground">Add one to Creativity on character sheet</span></label>
		<label class="traitsCreativity description">Improve Creativity More<input type="checkbox"><span class="standardBackground">Add one to Creativity on character sheet</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsCreativity description">Half Time<input type="checkbox"><span class="standardBackground">Moving fast, can now complete things twice as quickly</span></label>
		<label class="traitsCreativity description">Half Material<input type="checkbox"><span class="standardBackground"><b>Requires 4 Creativity</b>You can make soft things, like armor, blankets, clothes, bags, soft furniture, thatching(etc)</span></label>
		<label class="traitsCreativity description">Incredible Quality<input type="checkbox"><span class="standardBackground"><b>Requires 5 Creativity</b>You can make soft things, like armor, blankets, clothes, bags, soft furniture, thatching(etc)</span></label>
		<label class="traitsCreativity description">Quadruple Production<input type="checkbox"><span class="standardBackground"><b>Requires 6 Creativity</b>You can make soft things, like armor, blankets, clothes, bags, soft furniture, thatching(etc)</span></label>
	</div>
	
	<div class="gridDisplayRow">
		<label class="traitsCreativity description">Softgoods<input type="checkbox"><span class="standardBackground">You can make soft things, like armor, blankets, clothes, bags, soft furniture, thatching(etc)</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsCreativity description">Hardgoods<input type="checkbox"><span class="standardBackground">You can make hard things like weapons, hard furniture, stonecutting (etc)</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsCreativity description">Consumables<input type="checkbox"><span class="standardBackground">You can make things to be consumed like arrows, bombs, potions, food (etc)</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsCreativity description">Spellcrafting<input type="checkbox"><span class="standardBackground">You can make all kinds of spells</span></label>
	</div>
		<div class="gridDisplayRow">
		<label class="traitsCreativity description">Enchanting<input type="checkbox"><span class="standardBackground">You can give mundane items magical effects</span></label>
	</div>
	<h2>Logistics</h2>
	<div class="gridDisplayRow">
		<label class="traitsLogistics description">Strong Back<input type="checkbox"><span class="standardBackground">+50% carry weight</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsLogistics description">Quick Sleeper<input type="checkbox"><span class="standardBackground">Long rests take half the time</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsLogistics description">Light Sleeper<input type="checkbox"><span class="standardBackground">You cannot be snuck up on in the night</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsLogistics description">Improved Foraging<input type="checkbox"><span class="standardBackground">Double Foraging Yields</span></label>
	</div>
	<h2>Problem Solving</h2>
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">Improve Problem Solving<input type="checkbox"><span class="standardBackground">Add one to Problem Solving on character sheet</span></label>
		<label class="traitsProblemSolving description">Improve Problem Solving More<input type="checkbox"><span class="standardBackground">Add one to Problem Solving on character sheet</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">Eureka<input type="checkbox"><span class="standardBackground">Free Hint During Puzzles</span></label>
		<label class="traitsProblemSolving description">Hidden Compartment<input type="checkbox"><span class="standardBackground"><b>Requires 4 Problem Solving</b>Extra Reward from Puzzles and Reward Areas</span></label>
		<label class="traitsProblemSolving description">I see what is happening<input type="checkbox"><span class="standardBackground"><b>Requires 5 Problem Solving</b>2 More Free Hints</span></label>
		<label class="traitsProblemSolving description">Lets not go that way<input type="checkbox"><span class="standardBackground"><b>Requires 6 Problem Solving</b>Can identify traps from a distance, and automatically</span></label>
	</div>	
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">Lock Picking<input type="checkbox"><span class="standardBackground">You can pick locks.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">History<input type="checkbox"><span class="standardBackground">You certainly know alot about the context of whatever is going on.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">Machinery<input type="checkbox"><span class="standardBackground">You can figure out contraptions, and get a bonus for checking for traps, able to disarm traps.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">Paperwork<input type="checkbox"><span class="standardBackground">You can figure out paperwork really well, and forge documents and signatures</span></label>
	</div>
	<h2>Society</h2>
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">Improve Society<input type="checkbox"><span class="standardBackground">Add one to Society on character sheet</span></label>
		<label class="traitsProblemSolving description">Improve Society More<input type="checkbox"><span class="standardBackground">Add one to Society on character sheet</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">Motivating presents<input type="checkbox"><span class="standardBackground">Can tell what someone wants</span></label>
		<label class="traitsProblemSolving description">Master Negotiator<input type="checkbox"><span class="standardBackground"><b>Requires 4 Problem Solving</b>Favorable Negotiations</span></label>
		<label class="traitsProblemSolving description">You have more, dont you<input type="checkbox"><span class="standardBackground"><b>Requires 5 Problem Solving</b>Better Quest Rewards</span></label>
		<label class="traitsProblemSolving description">Cant lie to me<input type="checkbox"><span class="standardBackground"><b>Requires 6 Problem Solving</b>Can tell when someone is lying</span></label>
	</div>
	
	<div class="gridDisplayRow">
		<label class="traitsSociety description">Intimidation<input type="checkbox"><span class="standardBackground">You are very good at getting someone to fear you.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSociety description">Charm<input type="checkbox"><span class="standardBackground">You are very good at getting someone to like you.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSociety description">Deception<input type="checkbox"><span class="standardBackground">You are very good at lying to people.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSociety description">Pick Pocketing<input type="checkbox"><span class="standardBackground">You can pick pocket people</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSociety description">Animal Handling<input type="checkbox"><span class="standardBackground">You are very good at getting animals to like you</span></label>
		<label class="traitsSociety description">Animal Speaking<input type="checkbox"><span class="standardBackground">Can always meaningfully communicate with non-hostile animals</span></label>
	</div>
</div>

</body>

<script>
function downloadJson()
{
	var jsonRepresentaion = makeJson();
	//console.log(jsonRepresentaion);
	const blob = new Blob([JSON.stringify(jsonRepresentaion,null,'\t')], { type: 'text/json' });
    
    const url = URL.createObjectURL(blob);
    
    const a = document.createElement('a');
    
    a.href = url;
    a.download = 'traits.json';
   
    a.click();
	location.reload();
}

function makeJson()
{
	let jsontraits = [];
	let category = "";
	let subcategory = "";
	let subsubcategory = "";
	var childStructure = mainDisplay.children;
	for(currentElement of childStructure)
	{
		//for every h1 a nested category is created
		//var currentElement = childStructure[element];

		if(currentElement.tagName === "H1")
		{
			category = currentElement.textContent;
			subcategory = "";
			subsubcategory = "";
		}
		if(currentElement.tagName === "H2")
		{
			subcategory = currentElement.textContent;
			subsubcategory = "";
		}
		if(currentElement.tagName === "H3")
		{
			subsubcategory = currentElement.textContent;
		}
		if(currentElement.tagName === "DIV")
		{
			addRequirementsChainToTraits(category,subcategory,subsubcategory,currentElement,jsontraits);
		}
		
	}
	
	
	return jsontraits;
}

function addRequirementsChainToTraits(category,subcategory,subsubcategory,element,traits)
{
	let lastElement = {};
	for(element of currentElement.children)
	{
		let currentElement = {};
		if(element.tagName === "LABEL")
		{
			currentElement.TraitName = element.innerText;
			currentElement.Description = "";
			currentElement.Requirements = [];
			
			if(lastElement.TraitName !== undefined)
			{
				currentElement.Requirements.push(lastElement.TraitName);
			}
			for(LabelElements of element.children)
			{	
				if(LabelElements.tagName === "SPAN")
				{
					for(bold of LabelElements.children)
					{
						if(bold.tagName === "B")
						{
							currentElement.Requirements.push(bold.textContent.replace("Requires ",""));
							LabelElements.removeChild(bold);
						}
						if(bold.tagName === "BR")
						{
							LabelElements.removeChild(bold);
						}
					}
					currentElement.Description = LabelElements.textContent.replaceAll("\t","").replaceAll("\n","");
				}
			}
			currentElement.category = category;
			currentElement.subcategory = subcategory;
			currentElement.subsubcategory = subsubcategory;
			lastElement = currentElement;
			traits.push(currentElement);
		}
	}
}

</script>

</html>