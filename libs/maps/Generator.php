<?php

abstract class maps_Generator
{
	const WRITE_PLAIN = 1;
	const WRITE_GZIP = 2;

	protected $path;
	protected $location;
	protected $writeMode;
	protected $content;
	protected $numOfAddedItems;
	protected $siteMapNum;

	protected abstract function getMapFileName ();
	protected abstract function getIndexFileName ();
	public abstract function Init ( $Options );
	public abstract function GetHeader ();
	public abstract function GetFooter ();
	protected abstract function getNumOfItemsPerMap ();

	public function __construct ( $Path, $Location, $WriteMode )
	{
		$this->path = $Path;
		$this->location = $Location;
		$this->writeMode = $WriteMode;
	}

	public function Start ( )
	{
		$this->content = null;
		$this->numOfAddedItems = 0;
		$this->siteMapNum = 0;
	}
	
	public function StartAtTwo ( )
	{
		$this->siteMapNum = 1;
	}
	
	public function StartAtThree ( )
	{
		$this->siteMapNum = 2;
	}
	
	public function StartAtNext ( $sitemapnum )
	{
		$this->siteMapNum = $sitemapnum;
	}	

	public function AddItem ( maps_Item $Item )
	{
		if ( $this->content === null )
		{
			$this->siteMapNum++;
			$this->content = $this->Minify ( $this->GetHeader () );
		}

		$xml = $Item->GetXml ();
		$xml = $this->Minify ( $xml );

		$this->content .= $xml;

		$Item = null;
		$this->numOfAddedItems++;

		if ( $this->numOfAddedItems >= $this->getNumOfItemsPerMap () )
		{
			// reached maximum number of items per sitemap
			$this->content .=  $this->Minify ( $this->GetFooter () );

			// write sitemap to disk
			$fh = $this->open ( $this->getMapFileName () . $this->siteMapNum );
			$this->write ( $fh, $this->content );
			$this->close ( $fh );

			$this->content = null;
			$this->numOfAddedItems = 0;
		}
	}

	public function End ()
	{
		if ( $this->content !== null )
		{
			$this->content .=  $this->Minify ( $this->GetFooter () );

			// write sitemap to disk
			$fh = $this->open ( $this->getMapFileName () . $this->siteMapNum );
			$this->write ( $fh, $this->content );
			$this->close ( $fh );
		}

		// create sitemap index file
		if ( $this->getIndexFileName () !== null )
		{
			$siteMaps = '';
			for ( $i = 1; $i <= $this->siteMapNum; $i++ )
				$siteMaps .= '<sitemap><loc>' . $this->location . $this->getMapFileName () . $i . $this->getFileExtension () . '</loc><lastmod>' . Date ( 'c' ) . '</lastmod></sitemap>';

			$fh = $this->open ( $this->getIndexFileName () );
			$siteMaps = '<?xml version="1.0" encoding="UTF-8"?><sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . $siteMaps . '</sitemapindex>';

			$this->write ( $fh, $siteMaps );
			$this->close ( $fh );
		}
	}

	protected function open ( $FileName )
	{
		$FileName = $this->path . $FileName . $this->getFileExtension ();

		if ( $this->writeMode == self::WRITE_PLAIN )
			return FOpen ( $FileName, 'w' );
		else
			return GzOpen ( $FileName, 'w' );
	}

	protected function close ( $FileHandle )
	{
		if ( $this->writeMode == self::WRITE_PLAIN )
			FClose ( $FileHandle );
		else
			GzClose ( $FileHandle );
	}

	protected function write ( $FileHandle, $Content )
	{
		if ( $this->writeMode == self::WRITE_PLAIN )
			FWrite ( $FileHandle, $Content );
		else
			GzWrite ( $FileHandle, $Content );
	}

	protected function getFileExtension ()
	{
		if ( $this->writeMode == self::WRITE_PLAIN )
			return '.xml';
		else
			return '.xml.gz';
	}

	public function Minify ( $Xml )
	{
		$Xml = Str_Replace ( '	', '', $Xml );
		$Xml = Str_Replace ( "\r\n", '', $Xml );
		$Xml = Str_Replace ( "\n", '', $Xml );

		return $Xml;
	}
}

abstract class maps_Item
{
	const CHANGE_ALWAYS = 'always';
	const CHANGE_HOURLY = 'hourly';
	const CHANGE_DAILY = 'daily';
	const CHANGE_WEEKLY = 'weekly';
	const CHANGE_MONTHLY = 'monthly';
	const CHANGE_YEARLY = 'yearly';
	const CHANGE_NEVER = 'never';

	public abstract function GetXml ();
}

?>