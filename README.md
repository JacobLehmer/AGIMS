# Activation Gem Inventory Management System
## This is a system independant inventory management system

I wanted a way to force logistics in my TTRPGs without having to rely on 1) Handwritten notes, and 2) Needing to slow the game down to give loot lists.

I also wrote a new TTRPG called activation gem, the rules are here too, but they are not important for the functionality of the system.

This application is meant to be a shared inventory for everyone in a TTRPG. The GM is able to show What inventories are available to loot from and then players can loot them.
Weight is automatically tracked for these inventories and players loot containers on their own phone. 

The whole system is web based and needs to run on a local area network.

The data is a .json flat file database, all information modifications can just be done by editing the .json data, but many tools have been added for convinience

## Setup

1. Get Webserver, Any will work. It needs to support PHP. I prefer XAMPP for local things like this
2. Put the repo into the main served documents location.
3. Log onto 127.0.0.1 or whatever the local ip address for the server is.
4. Click Game Master Screen
5. Click Campaign Setup
6. Choose a location on your hard drive that you would like the data directory to be placed in
7. Enter the location in the data directory text field
1. Click 'Create New At Location and Set'
1. Change the campaign name
	1. I would reccomend against changing the directory for the campaign, it does not affect anything
1. Add player characters 
1. When finished adding player characters select the visible checkbox 
1. press update next to the new campagin button
1. press the back to DM screen
1. Add some item templates or loot lists or directly add items into player inventories with the edit button

## Campaign Structure

Setting up the campaign will create a data directory that is composed of three nested folders of .json
- campaigns folder contains the current campaigns ongoing, and associated inventories
- itemTemplates contains the .json templates for items
- lootLists contain container templates that reference item templates or unique items to the container

Adding new containers, loot litst, or item templates happens through the DM screen. 
Any .json file of the correct structure can be added to these directories if the management screen is too cumbersome

## Item Templates

Item templates have the following .json structure

This is the coins.json file

	[
		{
			"name": "copper coin",
			"weight": ".01",
			"description": "a copper coin embossed with a tree"
		},
		{
			"name": "silver coin",
			"weight": ".01",
			"description": "a silver coin embossed with an 8 pointed star constructed from 3 triangles "
		},
		{
			"name": "silver coin (tree)",
			"weight": ".01",
			"description": "a silver coin embossed with a tree"
		}
	]

## Loot Lists

Loot lists can reference other loot lists or templates

template references an item template and can be modified with generateAmount and chance to make random loot lists

the count field can be added to any item to make multiples of it

This is from goblinLoot.json

	[
		{
			"name": "sword goblin corpse",
			"type": "basicObject",
			"capacity": "40",
			"items": [
				{
					"template": "scrap sword"
				},
				{
					"template": "goblin armor"
				},
				{
					"template": "scrap shield"
				},
				{
					"lootList": "personalScrapTreasure"
				}
			]
		},
		{
			"name": "weak spear goblin corpse",
			"type": "basicObject",
			"capacity": "40",
			"items": [
				{
					"template": "scrap spear"
				},
				{
					"template": "goblin armor"
				},
				{
					"lootList": "personalScrapTreasure"
				}
			]
		},
		{
			"name": "weak bow goblin corpse",
			"type": "basicObject",
			"capacity": "40",
			"items": [
				{
					"template": "goblin bow"
				},
				{
					"template": "goblin armor"
				},
				{
					"template": "goblin arrow",
					"generateAmount": "2"
				},
				{
					"template": "goblin arrow",
					"generateAmount": "5",
					"chance": "50"
				},
				{
					"lootList": "personalScrapTreasure"
				}
			]
		}
	]

## Containers

Containers are what actually exist and have the same json as a loot list but without any templates or reference


#Thank you

I hope this system helps someone, it has been a great support to my games. Please leave a bug note when you find one!

