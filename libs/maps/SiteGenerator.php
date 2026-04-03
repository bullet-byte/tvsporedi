<?php

require_once '/home/spored/spored/libs/maps/Generator.php';

class maps_SiteGenerator extends maps_Generator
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
		return '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
	}

	public function GetFooter ()
	{
		return '</urlset>';
	}

	public function Init ( $Options ) {}

	protected function getNumOfItemsPerMap ()
	{
		return 50000;
	}
}

class maps_SiteItem extends maps_Item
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
		if ( $this->lastMod != null )
		{
			if ( $this->changeFreq != null )
			// lastmod +, changefreq +
			{
			return '<url>
			<loc>' . $this->location . '</loc>
			<lastmod>' . $this->lastMod . '</lastmod>
			<changefreq>' . $this->changeFreq . '</changefreq>
			<priority>' . $this->priority . '</priority>
			</url>';
			}
			else
			{
			// lastmod +, changefreq -
			return '<url>
			<loc>' . $this->location . '</loc>
			<lastmod>' . $this->lastMod . '</lastmod>
			<priority>' . $this->priority . '</priority>
			</url>';
			}			
			
		}
		else 
		{
			if ( $this->changeFreq != null )
			// lastmod -, changefreq +
			{
			return '<url>
			<loc>' . $this->location . '</loc>
			<changefreq>' . $this->changeFreq . '</changefreq>
			<priority>' . $this->priority . '</priority>
			</url>';
			}
			else
			{
			// lastmod -, changefreq -
			return '<url>
			<loc>' . $this->location . '</loc>
			<priority>' . $this->priority . '</priority>
			</url>';
			}	
		}		
	}
}

?>