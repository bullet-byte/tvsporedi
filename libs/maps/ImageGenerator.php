<?php

class maps_ImageGenerator extends maps_Generator
{
	protected function getMapFileName ()
	{
		return 'sitemap';
	}

	protected function getIndexFileName ()
	{
		return 'sitemaps';
	}

	public function GetHeader ()
	{
		return '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';
	}

	public function GetFooter ()
	{
		return '</urlset>';
	}

	public function Init ( $Options ) {}

	protected function getNumOfItemsPerMap ( )
	{
		return 40000;
	}
}

class maps_NormalSiteItem extends maps_Item
{
	protected $location;
	protected $lastMod;
	protected $changeFreq;
	protected $priority;

	public function __construct ( $Location, $LastMod, $ChangeFreq, $Priority )
	{
		$this->location = $Location;
		$this->lastMod = $LastMod;
		$this->changeFreq = $ChangeFreq;
		$this->priority = $Priority;
	}

	public function GetXml ()
	{
		return '<url>
	<loc>' . $this->location . '</loc>
	<lastmod>' . $this->lastMod . '</lastmod>
	<changefreq>' . $this->changeFreq . '</changefreq>
	<priority>' . $this->priority . '</priority>
</url>';
	}
}

class maps_SiteItemWithImage extends maps_Item
{
	protected $location;
	protected $lastMod;
	protected $changeFreq;
	protected $priority;
	protected $imageLoc;
	protected $imageTitle;

public function __construct ( $Location, $LastMod, $ChangeFreq, $Priority, $ImageLoc, $ImageTitle )
{
	// no special chars is allowed in sitemap
	$ImageTitle=preg_replace('/&(?!#?[a-z0-9]+;)/', '&amp;', $ImageTitle);	
		
	$this->location = $Location;
	$this->lastMod = $LastMod;
	$this->changeFreq = $ChangeFreq;
	$this->priority = $Priority;
	$this->imageLoc = $ImageLoc;
	$this->imageTitle = $ImageTitle;		
}

	public function GetXml ()
	{
		return '<url>
	<loc>' . $this->location . '</loc>
	<image:image><image:loc>' . $this->imageLoc . '</image:loc><image:title>' . $this->imageTitle . '</image:title></image:image>
	<lastmod>' . $this->lastMod . '</lastmod>
	<changefreq>' . $this->changeFreq . '</changefreq>
	<priority>' . $this->priority . '</priority>
</url>';
	}
}

?>