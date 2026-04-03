<?php

class maps_BingMrssGenerator extends maps_Generator
{
	protected $channelInfo = Array ();
	protected $type = null;
	protected $mapFileName = null;

	public function Init ( $Options )
	{
		$this->channelInfo['title'] = $Options['title'];
		$this->channelInfo['link'] = $Options['link'];
		$this->channelInfo['description'] = $Options['description'];
		$this->channelInfo['language'] = $Options['language'];
		$this->channelInfo['generator'] = $Options['generator'];

		$this->type = $Options['type'];
		$this->mapFileName = $Options['map_file_name'];
	}

	protected function getMapFileName ()
	{
		return $this->mapFileName;
	}

	protected function getIndexFileName ()
	{
		return null;
	}

	public function GetHeader ()
	{
		$returnStr = '<?xml version="1.0" encoding="utf-8" ?><rss version="2.0" xmlns:bing="http://bing.com/schema/media/" xmlns:media="http://search.yahoo.com/mrss/" xmlns:dcterms="http://purl.org/dc/terms/"><channel>';

		$returnStr .= '<title>' . $this->channelInfo['title'] . '</title>
<link>' . $this->channelInfo['link'] . '</link>
<bing:mediaSource host="' . $this->channelInfo['link'] . '" title="' . $this->channelInfo['title'] . '" />
<description>' . $this->channelInfo['description'] . '</description>
<copyright>Copyright ' . $this->channelInfo['link'] . '</copyright>
<pubDate>' . Date ( 'r' ) . '</pubDate>
<lastBuildDate>' . Date ( 'r' ) . '</lastBuildDate>
<language>' . $this->channelInfo['language'] . '</language>
<generator>' . $this->channelInfo['generator'] . '</generator>';

		return $returnStr;
	}

	public function GetFooter ()
	{
		return '</channel></rss>';
	}

	protected function getNumOfItemsPerMap ()
	{
		if ( $this->type === 'incremental' )
			return 1000;
		else
			return 10000000;
	}
}

class maps_BingMrssItem extends maps_Item
{
	protected $title = null;
	protected $videoUrl = null;
	protected $description = null;
	protected $addTime = null;
	protected $flvUrl = null;
	protected $duration = null;
	protected $thumbnailUrl = null;
	protected $keyWords = null;
	protected $isAdult = null;
	protected $numOfViews = null;
	protected $voteScore = null;
	protected $voteNum = null;
	protected $numOfComments = null;
	protected $embedHtml = null;
	protected $userName = null;
	protected $validTo = null;

	public function __construct ( $Title, $VideoUrl, $Description, $AddTime, $FlvUrl, $Duration, $ThumbnailUrl, $KeyWords, $IsAdult, $NumOfViews, $VoteScore, $VoteNum, $NumOfComments, $EmbedHtml, $UserName, $ValidTo = null )
	{
		$this->title = $Title;
		$this->videoUrl = $VideoUrl;
		$this->description = $Description;
		$this->addTime = $AddTime;
		$this->flvUrl = $FlvUrl;
		$this->duration = $Duration;
		$this->thumbnailUrl = $ThumbnailUrl;
		$this->keyWords = $KeyWords;
		$this->isAdult = $IsAdult;
		$this->numOfViews = $NumOfViews;
		$this->voteScore = $VoteScore;
		$this->voteNum = $VoteNum;
		$this->numOfComments = $NumOfComments;
		$this->embedHtml = $EmbedHtml;
		$this->userName = $UserName;
		$this->validTo = $ValidTo;
	}

	public function GetXml ()
	{
		return '<item>
	<media:title type="plain"><![CDATA[' . $this->title . ']]></media:title>
	<link>' . $this->videoUrl . '</link>
	<description><![CDATA[' . $this->description . ']]></description>
	<pubDate>' . Date ( 'r', $this->addTime ) . '</pubDate>
	<media:content url="' . $this->flvUrl . '" type="video/x-flv" medium="video" duration="' . $this->duration . '" lang="' . Config::Get ( 'common', 'lang', 'Locale' ) . '" />
	<media:thumbnail url="' . $this->thumbnailUrl . '" width="139" height="80" />
	<media:keywords><![CDATA[' . Str_Replace ( ' ', ', ', $this->keyWords ) . ']]></media:keywords>
	<media:rating>' . ( $this->isAdult === true ? 'adult' : 'nonadult' ) . '</media:rating>
	<media:category>upload</media:category>
	<bing:lengthType type="full" />
	<bing:views count="' . $this->numOfViews . '" />
	<bing:ratings average="' . $this->voteScore . '" count="' . $this->voteNum . '" />
	<bing:update url="' . $this->videoUrl . '?mrss" />
	<bing:pubLocation country="' . Config::Get ( 'common', 'lang', 'Locale' ) . '" />
	<bing:comments count="' . $this->numOfComments . '" />
	<bing:embedHtml>' . $this->embedHtml . '</bing:embedHtml>
	<media:credit role="producer">' . $this->userName . '</media:credit>
	' . ( $this->validTo !== null ? '<dcterms:valid>end=' . Date ( 'r', $this->validTo ) . ';</dcterms:valid>' : '' ) . '
</item>';
	}
}

?>