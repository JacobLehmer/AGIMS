<?php
session_start();

#lock files somehow
#need to verify the anti cheat 

function calculateWeight($list)
{
	$overallWeight = 0;
	foreach($list as $item)
	{
		$itemCount = 1;
		if(property_exists($item,'count'))
		{
			$itemCount = $item->count;
		}
		$overallWeight += $item->weight*$itemCount;
	}
	return $overallWeight;
}

function checkItem($list,$inItem )
{
	foreach($list as $item)
	{
		if($inItem->name == $item->name)
		{
			if($inItem->weight == $item->weight)
			{
				if($inItem->description == $item->description)
				{
					return true;
				}
			}
		}
	}
	return false;
}

function removeItem(&$list,&$inItem)
{
	$spliceDex = 0;
	for($ndx = 0; $ndx < count($list);$ndx++)
	{
		$item = $list[$ndx];
		if($inItem->name == $item->name)
		{
			if($inItem->weight == $item->weight)
			{
				if($inItem->description == $item->description)
				{
					$inItemCount = 1;
					$itemCount = 1;
					
					if(property_exists($item,'count'))
					{
						$itemCount = $item->count;
					}
					if(property_exists($inItem,'count'))
					{
						$inItemCount = $inItem->count;
					}
					
					if($itemCount == 1 && $inItemCount == 1)
					{
						$spliceDex = $ndx;
						break;
					}
					else if($itemCount > 1)
					{
						if($inItemCount > 1)
						{
							$item->count -= $inItemCount;
						}
						else
						{
							$item->count -=1;
						}
						if($item->count > 0)return;
						else
						{
							$spliceDex = $ndx;
							break;
						}
					}
					else
					{
						//only one item
						//more than one requestedItem
						//this means there is a request for more count than exist no good
						exit();
					}
					if($item->count == 0)
					{
						$spliceDex = $ndx;
						break;
					}
					if($item->count < 0) 
					{
						//not going to have any negatives here
						exit();
					}
					break;
				}
			}
		}
	}
	array_splice($list, $spliceDex, 1);
}

function addItem(&$list,&$inItem)
{
	$spliceDex = 0;
	for($ndx = 0; $ndx < count($list);$ndx++)
	{
		$item = $list[$ndx];
		if($inItem->name == $item->name)
		{
			if($inItem->weight == $item->weight)
			{
				if($inItem->description == $item->description)
				{
					
					$inItemCount = 1;
					$itemCount = 1;
					
					
					if(property_exists($inItem,'count'))
					{
						$inItemCount = $inItem->count;
					}
					
					if(property_exists($item,'count'))
					{
						$itemCount = $item->count;
						$item->count = $itemCount + $inItemCount ;
					}
					else
					{
						$item['count'] = $itemCount + $inItemCount ;
					}

					return;
				}
			}
		}
	}
	
	array_push($list,$inItem);

}

function removeAndAddItemsToList(&$listToModify,&$listToAdd,&$listToRemove)
{
	foreach($listToRemove as $inItem)
	{
		removeItem($listToModify,$inItem);
	}
	foreach($listToAdd as $inItem)
	{
		addItem($listToModify,$inItem);	
	}
}

$inventories =  json_decode(file_get_contents($_SESSION['defaultCampaignDirectory']."/inventories.json"));

$leftToRightList = json_decode($_REQUEST['leftToRightList']);
$rightToLeftList = json_decode($_REQUEST['rightToLeftList']);

foreach($inventories  as $inventory){
	if($inventory->name == $_REQUEST['leftContainer'])
	{
		$leftContainerPath = $_SESSION['defaultCampaignDirectory']."/".$inventory->path;
		$leftContainer = json_decode(file_get_contents($leftContainerPath));
		
	}
	if($inventory->name == $_REQUEST['rightContainer'])
	{	
		$rightContainerPath = $_SESSION['defaultCampaignDirectory']."/".$inventory->path;
		$rightContainer = json_decode(file_get_contents($rightContainerPath));
	}
}

if(!isset($leftContainer) && !isset($rightContainer)) exit();


$leftFromWeight = calculateWeight($leftToRightList);

$rightFromWeight = calculateWeight($rightToLeftList);

$leftContainerWeight = calculateWeight($leftContainer->items);

$rightContainerWeight = calculateWeight($rightContainer->items);

if(($leftContainerWeight - $leftFromWeight + $rightFromWeight) > $leftContainer->capacity) exit();
if(($rightContainerWeight - $rightFromWeight + $leftFromWeight) > $rightContainer->capacity) exit();


foreach($leftToRightList as $inItem)
{
	if(!checkItem($leftContainer->items,$inItem)) exit();
}

foreach($rightToLeftList as $inItem)
{
	if(!checkItem($rightContainer->items,$inItem)) exit();
}

removeAndAddItemsToList($leftContainer->items,$rightToLeftList,$leftToRightList);
removeAndAddItemsToList($rightContainer->items,$leftToRightList,$rightToLeftList);

print_r($leftContainer);

print_r($rightContainer);


file_put_contents($leftContainerPath, json_encode($leftContainer,JSON_PRETTY_PRINT));
file_put_contents($rightContainerPath, json_encode($rightContainer,JSON_PRETTY_PRINT));

?>
