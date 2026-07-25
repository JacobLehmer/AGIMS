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


<h1>Introduction</h1>
<p>
    This game is an attempt to speed up normal TTRPG combat, by making the turns simpler, and hopefully make the combat more fun. This is an asymmetric game wherein the players are facing Units composed of a minimum of a single model up to any number.
</p>
<h1>Dice Rolling</h1>
    <ul class="normalList">
        <li>Game is a d6 system </li>
        <li>d6 d3 and d2 are all normal six sided dice, a d3 is 1,2 on a d6 is 1, 3,4 is a 2 and 5,6 is 3. A d2 1,2,3 is 1 and 4,5,6 is 2</li>
        <li>Game uses roll under for determining checks, attacks, and saves. I.E. To succeed in a check of a 5 difficulty, you need to roll under a 5. These checks are based on your characters attributes.</li>
    </ul>
<h1>On Board</h1>
<p>On board refers to the times in the game when the models for all of the players are on the table with terrain. This is often combat, but does not have to be. A peaceful dungeon exploration could be entirely on board without ever fighting.</p>
	<h3> Imporant concepts</h3>
	<ul class="normalList">
        <li> The game requires models, each model has to have a base. The base represents how much area a model can block, or control. Not necessarily how much a model can squeeze into. 1 inch in real life represents 5 feet in the game.
        </li>
		<li><b>Units</b> A unit is a collection of models that will take its turn at once. This can be as few as one, or as many as desired. The GM decides how large any unit is.
			<br>A unit may compose of 5 goblins sometimes, or 100 goblins depending on the situation. All models in a unit will take their turn at once, but at the end of movement each model has to stay within 2 inches of one other model for the unit to remain cohesive. 
			If the unit loses cohesion, the smaller group must use all of it's movement to join the larger group. It is the Controller of the unit's choice which model is removed when a unit takes damage. Some abilities can change this.
			<br><b>A player character is a unit.</b> Most of the time units will be controlled by the GM, but often players will control an additonal unit for one reason or another, such as necromancers, druids, or a hired squad of soldiers. 
		</li>
		<li><b>Engagement</b> To perform melee, models have to be within engagment. 1 inch around the base is the engagement. Some creatures have larger than 1 inch, effects and abilities can change this engagement zone. Moving through engagement triggers effects.
		<b>A model touching the base of a freindly model, in the same unit or not, which is touching the base of an enemy model is considered in engagement, regardless of the size of the model touching the enemy base.</b>
        </li>
		<li> <b>Movement</b>  Everything has movement as specified on the stat block in inches. Models can only move up to their movement in any combinations of line segments as measured with tape measure.
		<br>Under normal circumstances models cannot move through other models. Moving through models is defined by the base of the model sliding across the ground and then touching the base of another model.
		<br>The most common extenuating circumstance is when a friendly models do not have room to move around eachother can move through eachother with a penalty, see terrain for more details. 
		<br>A jump can be perfomed of a quarter of movement distance, it still uses the normal movement.
        </li>
		<li> <b>Wounds</b>  Everything has health specified in wounds, any damage will remove one wound. Larger damage will remove more. The number of wounds is specified in the stat block. Under normal circumstances wounds will not spill over into a unit. For instance a single attack that will deal 2 wounds will only kill one model. Some traits, and two handed ranged weapons, can allow spillover.
        </li>
		<li> <b>Attacking</b>  An attack is performed by rolling a d6 and consulting the appropriate stat, if successful, this is a hit. Once a hit is made the target makes the appropriate save. AP reduces the save of the target. AP can completely negate a save if the save is brought too low. Once the save is failed the effect from the attack is applied. 
        </li>
		<li> <b>Restrictions</b>  Ranged attacks cannot be made while in hostile engagement. Some traits can change this. Ranged attacks can be made while allies are in engagement with you.
        </li>
		<li><b>Turn Order</b>  All units place a unique dice, or other token, into an opaque container, and the GM will draw one. It is that unit turn at that point.
		<br> Units controlled by the same controller may have the same token. For instance all 5 goblin units may have a red dice in the container. When the red dice is drawn it is the decision of the controller which unit moves. Each unit normally gets one turn, and the best way to keep track of this is to place that token next to the unit that just took the turn.
		<br>Some traits will allow for multiple dice in the bag per unit, for multiple turns a round or to have a higher probability to go sooner. 
        </li>
		<li> <b>Magic</b> Magical spells use <i>Whats</i>. The spell describes how many <i>Whats</i> it takes. Wearing anything beyond clothes causes spells to use more <i>Whats</i>. Armor levels are listed in the <a href="magic.php">Magical Calculator</a>.
		</li>
	</ul>
	 
<h2>Turn Order</h2>
<p>A turn is started when the token for that unit is drawn.</p>
<p>A unit can take any, all, or none of the following actions on thier turn</p>
<ol class="normalList">
	<li><b>Move</b> up to their movement taking into account any movement restrictions, choosing to intentionally take cover behind something uses 2 inches of your movement, and must be repeated every turn.</li>
	<li><b>Perform an action</b> actions are making an attack, casting a spell,interacting with an object in the world, looting something, activating a magical item, or using a trait.
	<br><b>A attack performed with the turn action can either be ranged OR melee. Enhancing the attack with magic can only be performed with the action attack</b>
	</li>
	<li><b>Make an extra attack</b> if the unit can.</li>
	<li><b>Perform a free behavior</b> like talking, or drinking a potion</li>
	
</ol>
<p><b>Reactions</b> Some units have reactions. A unit will perform its reaction when the criteria are met. Normally a unit has one reaction, triggered by one unit. For instance if a single unit of 5 goblin models attacks a single player character with the damage on move past intercession trait, then the player character gets an attack for every model that entered the engagement zone, but cannot use that trait again before their turn if a second unit of goblins attacked the player character.</p>
<p>What is listed in turn order is only the most basic form. Units can have many traits which can wildly change the turn order, such as having multiple actions.</p>


<h4>Cover</h4>
<p>
    Cover is not optional. If something is in the way of a ranged target, there is a 50\% chance that the obstacle will be hit instead of the target. This is one layer of cover. This is performed by first rolling a ranged attack and if the ranged attack will hit, roll a d2. If the d2 is 1 the target is hit, otherwise the cover is hit, and the cover will take damage. Cover can be friends or foe. Don't shoot your friends.
</p>
<p>
    Friendly targets within engagement are not counted as cover to friendly shots. This also applies to static cover as well. Friends and static cover do not hamper shooting.
</p>
<p>
    Cover stacks. More obstacles means more layers. Each subsequent layer repeats the cover calculation. for example if there are 2 rocks in front of your target, first calculate if you will hit, then roll a d2 to see if you hit the first rock, a 2 will cause you to hit the first rock. If you roll a 1 then you make the calculation again for the second rock or the target.
</p>
<p>
    Intentionally taking cover behind something static, a choice during the movement phase, counts as 2 layers of cover. Intentionally using someone as cover, friendly or foe counts as two layers of cover. Using a specific fortification like an arrow loop counts as 3 layers of cover. These choices can stack. For more details see the terrain section.
</p>
<p> A quick way to perform cover calculations is to take the level of cover and roll that many d2s. If the dice are all 1s then the attack hits the intended target. Otherwise, remove each 1 working away from the attacker towards the target. On the first 2, the attack damages that piece of cover. 
<h3>Specific Melee Attacks</h3>
<ul class="normalList">
        <li> <b>Standing Attack</b> A simple standing attack. Attack a unit within engagement range.
        </li>
		<li> <b>Charge Attack</b> Violently charge into a unit. If an enemy unit is 6 inches away or less attempt a charge by rolling a d6 the distance of that result is the distance you have to move towards the charge target. If the result of the charge roll places you within engagement of the target then the charge is successful, even if the charge roll is more than needed. If the charge is not successful you must move the distance rolled towards the target. A charge attack always has one AP and one additional damage to the target.
        </li>
		<li> <b>Cleave Attack</b> Fancy footwork allows attacking multiple targets at once. When a cleave attack is performed the attacker must move one inch while remaining within engagement of at least one model. The distance moved has to be in a line without backtracking. For each model that started in engagement of the attacker, each model that moved through engagement with the attacker, and each model the attacker ends near a standing attack is performed. 
        </li>
		<li> <b>Disengage</b> Disengage the target. The attacker moves backward out of engagement with the attacker, to a maximum of 2 inches, performing a light attack. A light attack is similar to a standing attack but never has AP.
		</li>
</ul>
<h3>Two Handed Ranged Weapons</h3>    
<p>Two handed ranged weapons will deal their damage into the unit will carryover. For instace a 2 damage longbow could kill 2 one wound models in a unit with only one attack and only allowing one save from the targetted unit.</p>
<h1>Character Creation</h1>

This is the <a href="characterSheetPrintable.php">Character Sheet</a> The link provides a full size version.
<br>
<iframe class="iframeScaling" src="characterSheetPrintable.php" height="420px" width="400px"></iframe>
<br>
<ol class="normalList">
	<li>
	Start at the offensive column. Melee Attack and Ranged Attack are the determining statistic to hit an unwilling target in range or melee. Magic determines the amount of whats.
	</li>
	<li>
	Roll 4 d3. Add One to each of these numbers.
	</li>
	<li>
	Choose 3 of the 4 numbers, assign each row in offensive one of these numbers.
	</li>
	<li>
	Whats is the magic value times 5.
	</li>
	<li>
	Next move to the saves column. Body, Mind, and Agility are all statistics that affect the character's fortitudes in various ways. For instance body is the ability to resist being poisoned.
	</li>
	<li>
	Roll 4 d3. Add One to each of these numbers.
	</li>
	<li>
	Choose 3 of the 4 numbers, assign each row in saves one of these numbers.
	</li>
	<li>
	The speed is the agility save in inches plus four.
	</li>
	<li>
	Wounds is the body save.
	</li>
	<li>
	Carry weight is the body save plus the agility save times 10.
	</li>
	<li>
	Next move to the peacful column. Each trait here is meant to be used as dice checks for various actions taken outside of combat. 
	</li>
	<li>
	Roll 4 d3. Add One to each of these numbers.
	</li>
	<li>
	Choose 3 of the 4 numbers, assign each row in peaceful one of these numbers.
	</li>
	<li>
	Creativity is meant to control the act of creation in all its forms.
	</li>
	<li>
	Problem solving is meant to control figuring something out, that already exists.
	</li>
	<li>
	Social is meant to control social interactions. 
	</li>
</ol>
	
	<h3>Leveling up</h3>
	<p>At character creation the player is able to select 2 combat traits and 2 non combat traits from the <a href="traits/traits.php">traits page</a></p>
	<p>Every subsequent level, players are able to select one additional trait.</p> 
	<p>Some traits will require high enough statistics to take effect. Other traits require some earlier traits to be taken. Each trait can only be taken once.</p>
	<p>If rolling for stats is not desired then a standard array of 4,3,2 may be used for each of the columns.</p>
<h1>Creativity, the passage of time, and material usage</h1>
	<p>Time is as much a resource as currency. When creating an item the item created should be a negotiation between the GM and the player using time, and materials. The roll should not be a simple pass fail.</p>
	
<h1>Status Conditions</h1>
<ul>
	<li>Envenomed: At the start of your turn, you can take a body save. A sucess prevents the advancement of the stated effect</li>
	<li>Moving Towards Paralysis: When the effect advances, reduce all stats by 1. When any single stat reaches 0 paralyzed condition applies</li>
	<li>Paralyzed: Can only make body and mind saves</li>
</ul>

<h1>Terrain</h1>
<p>Terrain is vitally important to this game, terrain is what sets the battlefield and allows for interesting situations. Terrain can be a great many things, such as walls, buildings, trees, water etc.</p>
<h2>Scale</h2>
	1 inch in real life represents 5 feet in the game.
<h2>On Board Edge</h2>
	<p>The On Board edge is the edge of the playable area for the units in the game, practically deliniated with tape or a drawn line. The board can be any size that is convient.
<br>	Running off the edge of the board makes the unit unable to be targeted. The unit may come back at some point, or not. Reinforcements most often arrive from the board edge.</p>
<h2>Line of sight</h2>
	<p>A unit is visible if a single model in that unit is not wholly obscured with terrain. Any partial obscuring results in cover.</p>
<h2>Elevation</h2>
	<p>A ranged attack will do an additional damage at an additional ap for every 2 inches from the bottom of the base of the attacker to the bottom of the base of the target.</p>
<h3>Fall Damage</h3>
	<p>A model being thrown, tossed, falling, or in any other way uncontrolled will take 1 wound per 2 inches traveled, over 2 inches. The model may take an unmodified agility save for half damage from the fall, rounding down. 
	<br> For instance a model falling from a 3inch wall will take one wound if it fails it's agility save. As another example a model being tossed six inches from some large creature will take 2 wounds. Vertical distance is counted from the bottom of the model's base at the start point to the bottom of the model's base at the end. Horizontal distance is summed with vertical distance to calculate damage.</p>
<h2>Cover</h2>
	<p>Any part of any piece of terrain or model counts as a layer of cover. Intentionally attempting to take cover using a piece of terrain is 2 layers of cover and requires 2 inches of movement and for the terrain to be within engagment.</p>
<h3>Arrow loops, small slots, peek holes, blocked windows,etc</h3>
	<p>Any small opening, too small for someone to fit through can be used as cover. If no model is attempting to take cover using this small opening, then the small opening counts as 3 levels of cover for both sides of the opening even if the small opening is within engagement.
	If the small opening is used as cover, then the user is able to be defended with 3 layers of cover without deteriment to ranged attack.</p>
<h2>Damaging Terrain</h2>
	<p>Terrain has wounds similar to enemies, terrain is destroyed and removed when it runs out of wounds.</p>
<h2>Difficult Terrain</h2>
	<p>Every level of difficult terrain is halved movement speed. For instance two levels of difficult terrain, a bramble in the mud, would be quarter movement. Some difficult terrain is zone based, see zones, others is specific to terrain pieces.</p>
<h3>Scaling</h3>
	<p>Vertical movement can be very hard. Vertical movement is defined as attempting to move up any slope, or wall greater than 60 degrees, but less than 100 degrees. Vertical movement is two levels of difficult terrain for the exact distance travelled up, but not down. For instance if there was a one inch vertical barrier that needed to be climbed over to go somewhere that one inch would cost 4 inches normally.
	To stand on an unstable point requires an agility save. An unstable point is when a model will fall off a terrain piece that will touch the horizontal base of a model without being held after the GM jiggles the table. A model that passes this agility save is considered standing stabley standing. If the model has insufficent movement to reach a place where it can stand stabley the model will then fall damage.</p>
	<p>Upside down movement, defined as any surface between 100 degrees and 180 degrees, is 3 levels of difficult terrain, and if the model cannot stand stably will fall.</p>
	<h4>Ropes, ladders, stairs, pitons, and grappling hooks</h4>
	<p><b>Ladders and Stairs</b> are not difficult terrain at all</p>
	<p><b>Climbing a rope</b> is one level of difficult terrain, you will not fall down if you run out of movement on a rope. Ropes can be cut.</p>
	<p>A <b>Grappling Hook</b> is a thrown item that can establish a rope. A model is able to use a reaction to knock a grappling hook away if the grappling hook lands within engagement of it.</p>
	<p>Pitons can be used at a cost of 1 inch of movement to establish a rope an addition inch in any direction, even upside down</p>
<h3>Swimming</h3>
	<p>Swimming is difficult terrain. Currents can move whatever is swimming</p>
<h2>Confined Spaces</h2>
	<p>Sometimes areas can be quite small. If a model cannot move its base through an area that it otherwise would be able to fit through, according to the 5 foot is 1 inch scaling, then it can be placed stably on the other side of the obstacle without penalty to movement. If a model can move around a friendly model then it must.
	If the model cannot be placed stably on the other side of the obstacle then the model is considered sqeezing. A model can only move when sqeezing. A model cannot squeeze through enemy engaugement zones. Keeping track of where the sqeezed model is should be done with something thin.</p> 
<h3>Enclosed Small Spaces</h3>
	<p>Some small buildings, or small alcoves, may not have any room to setup a model at all. These small buildings, such as goblin huts, or small homes can still be interacted with. If the small space is accessible, unlocked door for instance, the interior space can be hidden in, or looted. If there are other models already hiding inside a model is considered base to base with everything inside. 
<h3>Door ways</h3>
	<p>Door ways are considered passable if unlocked, even if modeled as closed</p> 
<h3>Roofed Interiors</h3>
	<p>Roofed interiors are represented with any terrain piece of any height. The actual in game height of the ceiling is decided by the GM. 
<h2>Stationary Weapons and Hazards</h2>
	<p>Stationary weapons can be used according to their entry in the on board reference. They require an action to interact with.</p>
	<p>Hazards and traps can trigger based on any criteria the GM decides on. Listed in the on board reference.</p>
<h2>Zones</h2>
	<p>Zones are horizontal areas on the board that have effects, some zones can have multiple effects.</p>
	<p><b>Difficult terrain</b> zones can have any level, reducing movement</p>
	<p><b>Hiding</b> models are only visible if closer</p>
	<p><b>Cover</b>Grants cover depending on distance</p>
	<p><b>A horrible hole</b>A hole of any depth</p>
	<p>For instance a forest could grant a layer of cover every 4 inches a model was in it. And prevent being seen outside of 6 inches.</p>
	

</body>