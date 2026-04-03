<?php

class SporedUrl extends UrlBuilder
{
	public function Program ( $Title, $Id )
	{
		return $this->config['Base'] . $this->strings['Program'] . $this->UrlTitle ( $Title ) . '/' . $Id;
	}

	public function StationSchedule ( $UrlTitle, $Date = null )
	{
		return $this->config['Base'] . $UrlTitle . '/' . ( $Date === null ? '' : $Date );
	}

	public function SearchResults ( $SearchTerm, $Date = null )
	{
		$SearchTerm = Trim ( $SearchTerm );
		$SearchTerm = Preg_Replace ( '!\s+!', ' ', $SearchTerm );
		$SearchTerm = Str_Replace ( ' ', '-', $SearchTerm );
		$SearchTerm = html::StripHtml ( $SearchTerm );
		$SearchTerm = UrlEncode ( $SearchTerm );

		return $this->config['Base'] . $this->strings['Search'] . $SearchTerm . ( $Date === null ? '' : '/'. $Date );
	}

	public function RedirectToSearchResults ()
	{
		return $this->config['Base'] . 'redirect-to-search-results';
	}

	public function AddRss ( $Url )
	{
		return $Url;
	}
}

?>