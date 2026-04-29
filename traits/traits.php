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

<h1>Unnamed TTRPG Traits Page</h2>

<div class="gridDisplay">
	<h1>Combat</h1>
	<h2>Offense</h2>
	<h3>Ranged</h3>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">+1 to Hit<input type="checkbox"><span class="standardBackground">Add one to the ranged to hit.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Attack in melee<input type="checkbox"><span class="standardBackground">Can perform ranged attack while in melee.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Ignore Cover<input type="checkbox"><span class="standardBackground">Ignore one layer of cover.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Extra attack<input type="checkbox"><span class="standardBackground">Gain Extra Ranged Attack.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Magical Cantrip<input type="checkbox"><span class="standardBackground">Gain Ranged Magical Cantrip Attack.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Cone Attack Spell<input type="checkbox"><span class="standardBackground">Gain a magical spell that affects a 45 degree, 3 inch long cone.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">1.5" Ranged Splash Damage Spell<input type="checkbox"><span class="standardBackground">Ranged magic spell that has a 1.5" area of effect, targets arbitrary point.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsRanged description">Reroll Attacks<input type="checkbox"><span class="standardBackground">Can reroll attack.</span></label>
	</div>
	<h3>Melee</h3>
	<div class="gridDisplayRow">
		<label class="traitsMelee description">Reroll Attacks<input type="checkbox"><span class="standardBackground">Can reroll attack.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsMelee description">+1 to AP<input type="checkbox"><span class="standardBackground">+1 AP to all melee attacks.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsMelee description">+1 to Hit<input type="checkbox"><span class="standardBackground">Add one to the melee to hit.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsMelee description">+1 Damage<input type="checkbox"><span class="standardBackground">One additional damage to all melee attacks.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsMelee description">+2" to Charge<input type="checkbox"><span class="standardBackground">+2" to making a charge attack.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsMelee description">Extra Attack<input type="checkbox"><span class="standardBackground">Gain Extra Melee attack.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsMelee description">Block +2 Armor<input type="checkbox"><span class="standardBackground">Block instead of attacking for +2 armor until your next turn.</span></label>
	</div>
	<h3>Speed</h3>
	<div class="gridDisplayRow">
		<label class="traitsSpeed description">+2" movement<input type="checkbox"><span class="standardBackground">Always have +2" of movement</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSpeed description">Dash<input type="checkbox"><span class="standardBackground">Run Instead of attacking for double movement this turn</span></label>
	</div>
	<h3>Magic</h3>
	<div class="gridDisplayRow">
		<label class="traitsMagic description">+2 Magic Points<input type="checkbox"><span class="standardBackground">Two more magic points</span></label>
	</div>
	<h2>Defense</h2>
	<div class="gridDisplayRow">
		<label class="traitsDefense description">+2 Wounds<input type="checkbox"><span class="standardBackground">Two more wounds</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsDefense description">Agility Save<input type="checkbox"><span class="standardBackground">Make an agaility save instead of an armor save</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsDefense description">Teleport<input type="checkbox"><span class="standardBackground">Teleport a distance of 2X however magic points you wish to spend</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsDefense description">+1 to Armor<input type="checkbox"><span class="standardBackground">Always have +1 Armor</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsDefense description">Reroll Saves<input type="checkbox"><span class="standardBackground">Reroll 1 save per round</span></label>
	</div>
	<h2>Support</h2>
	<h3>Medical</h3>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Heal<input type="checkbox"><span class="standardBackground">Heal instead of attacking, heals one wound</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Magical Ranged Heal<input type="checkbox"><span class="standardBackground">Magical Ranged Heal instead of attacking, heals one wound per magic point</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Magical Melee Heal<input type="checkbox"><span class="standardBackground">Magical Heal instead of attacking, heals two wounds per magic point</span></label>
	</div>
	<h3>Blocking</h3>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Wide Area<input type="checkbox"><span class="standardBackground">For purposes of determining cover, your model's base is 3 times as wide</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Double Cover<input type="checkbox"><span class="standardBackground">Instead of one layer of cover, your model is two</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Magical Shield<input type="checkbox"><span class="standardBackground">Instead of attacking, use magic points to make your model wider or more layers of cover, for the purposes of cover. 1 Magic Point is one layer of cover, or one model base width. Any combination can be used. Lasts until your next turn.</span></label>
	</div>
	<h3>Intercession</h3>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Damage on move past<input type="checkbox"><span class="standardBackground">Gain a free melee attack on something moving through, or into, your engagement zone.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Slow the enemy<input type="checkbox"><span class="standardBackground">Half all movement past your model, when an enemy moves through your engagement zone.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Cancel Spell<input type="checkbox"><span class="standardBackground">Instead of attacking, use magic points to cancel the spell of an attacker within range. 1 magic point per inch for this effect, 1 magic point for each spell canceled. The enemy must start thier attack within this effects range.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Reactive Charge<input type="checkbox"><span class="standardBackground">Gain a free charge attack if an enemy finishes it's move within 4 inches of your model.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Magical Target<input type="checkbox"><span class="standardBackground">Instead of attacking, use magic points to make a sphere around yourself that forces enemy magical attacks to hit you instead, one magic point per inch of distance from your models base.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Always in Front<input type="checkbox"><span class="standardBackground">For the purposes of determining cover, your model is always in front of friendly models.</span></label>
	</div>
	<h3>Conjuring</h3>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Animate Dead<input type="checkbox"><span class="standardBackground">What is dead is now alive, with one wound per magic point. It attacks with your stats, -1 to everything. It must be a corpse from this current battle round. The animation persists after battle. In 3 days becomes a human skeleton, somehow.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsSupport description">Summon<input type="checkbox"><span class="standardBackground">Summon something, one wound per magic point.</span></label>
	</div>
	<h1>Non Combat</h1>
	<h2>Creativity</h2>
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
	<h2>Problem Solving</h2>
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">Lock Picking<input type="checkbox"><span class="standardBackground">You can pick locks.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">History<input type="checkbox"><span class="standardBackground">You certainly know alot about the context of whatever is going on.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">Machinery<input type="checkbox"><span class="standardBackground">You can figure out contraptions, and get a bonus for checking for traps.</span></label>
	</div>
	<div class="gridDisplayRow">
		<label class="traitsProblemSolving description">Paperwork<input type="checkbox"><span class="standardBackground">You can figure out paperwork really well, and forge documents and signatures</span></label>
	</div>
	<h2>Society</h2>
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
</div>

</body>
</html>