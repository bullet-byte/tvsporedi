<?php

class maps_VideoGenerator extends maps_Generator
{
	protected function getMapFileName ()
	{
		return 'videomap';
	}

	protected function getIndexFileName ()
	{
		return 'videomaps';
	}

	public function GetHeader ()
	{
		return '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:video="http://www.google.com/schemas/sitemap-video/1.0">';
	}

	public function GetFooter ()
	{
		return '</urlset>';
	}

	public function Init ( $Options ) {}

	protected function getNumOfItemsPerMap ()
	{
		return 16500;
	}
}

class maps_VideoItem extends maps_Item
{
	protected $location;
	protected $embedLocation;
	protected $title;
	protected $description;
	protected $familyFriendly;
	protected $thumbnailLocation;

	public function __construct ( $Location, $EmbedLocation, $Title, $Description, $FamilyFriendly, $ThumbnailLocation )
	{
		$this->location = $Location;
		$this->embedLocation = $EmbedLocation;
		$this->title = $Title;
		$this->description = $Description;
		$this->familyFriendly = $FamilyFriendly;
		$this->thumbnailLocation = $ThumbnailLocation;
	}

	public function GetXml ()
	{
		return '<url>
	<loc>' . $this->location . '</loc>
	<video:video>
		<video:player_loc allow_embed="yes">' . $this->embedLocation . '</video:player_loc>
		<video:title><![CDATA[' . StripSlashes ( $this->title ) . ']]></video:title>
		<video:description><![CDATA[' . StripSlashes ( SubStr ( $this->description, 0, 2048 ) ) . ']]></video:description>
		<video:family_friendly>' . $this->familyFriendly . '</video:family_friendly>
		<video:thumbnail_loc>' . $this->thumbnailLocation . '</video:thumbnail_loc>
	</video:video>
</url>';
	}
}

?>