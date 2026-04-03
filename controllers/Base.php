<?php

class Base_Controller extends Controller
{
	protected $mainTemplate;
	protected $db;
	protected $cache;
	public $cssFiles = Array ();
	public $jsFiles = Array ();
	public $urlConfig = Array ();
	public $ml;
	public $page = Array ();
	public $url;
	public $l;
	public $user;

	public function __construct ()
	{
		parent::__construct ();

		$this->db = MySqlDatabase::GetInstance ( 'spored' );
		Registry::Set ( 'db', $this->db );

		$this->urlConfig = Config::Get ( 'common', 'url' );
		$this->ml = Language::Factory ( 'main' );

		$this->cache = Cache::GetInstance ();

		$this->user = new User ();
		Registry::Set ( 'user', $this->user );
		
        $vendorAutoloadPath = '/home/spored/core/libs/vendor/autoload.php';

        require_once $vendorAutoloadPath;
		$detect = new Mobile_Detect;
		
		if ( $detect->isMobile() or $detect->isTablet() )
			Registry::Set ( 'isMobile', true );		

		$this->mainTemplate = 'template';

		$this->addPageProperty ( 'SearchTag', null );

		$this->url = new SporedUrl ( $this->urlConfig, Config::Get ( 'url' ), Registry::Get ( 'ParametersMap' ) );
	}

	protected function addCssFromConfig ( $KeyName )
	{
		$cssFiles = Config::Get ( 'files', 'css', $KeyName );
		if ( Is_Array ( $cssFiles ) === false )
			$cssFiles = Array ( $cssFiles );

		foreach ( $cssFiles as $k => $v )
			$this->cssFiles[] = $v;

		$this->addPageProperty ( 'CssCacheKey', Config::DbGet ( 'css_cache_' . $KeyName ) );
		$this->addPageProperty ( 'CssKeyName', $KeyName );

		return $this;
	}

	protected function addJavaScriptFromConfig ( $KeyName )
	{
		$jsFiles = Config::Get ( 'files', 'js', $KeyName );
		if ( Is_Array ( $jsFiles ) === false )
			$jsFiles = Array ( $jsFiles );

		foreach ( $jsFiles as $k => $v )
			$this->jsFiles[] = $v;

		$this->addPageProperty ( 'JsCacheKey', Config::DbGet ( 'js_cache_' . $KeyName ) );
		$this->addPageProperty ( 'JsKeyName', $KeyName );

		return $this;
	}

	protected function addTitle ( $Title )
	{
		$this->page['title'] = $Title;

		return $this;
	}
	
	protected function addDescription ( $Description )
	{
		$this->page['description'] = $Description;

		return $this;
	}

	protected function addFacebookDescription ( $Description )
	{
		$this->page['facebookDescription'] = $Description;

		return $this;
	}	

	protected function addFacebookImage ( $url )
	{
		$this->page['facebookImage'] = $url;
		return $this;
	}	
	
	protected function addStationImage ( $url )
	{
		$this->page['stationImage'] = $url;
		return $this;
	}		
	
	protected function addLocation ( $Location )
	{
		$this->page['location'] = $Location;
		return $this;
	}	
	
	protected function addPageProperty ( $Name, $Value )
	{
		$this->page[$Name] = $Value;

		return $this;
	}

	protected function Display ( View $View )
	{
		$mainView = new View ( $this->mainTemplate, $this );
		$mainView->Set ( 'MainContent', $View->Display () );

		return $mainView->Display ();
	}

	protected function raise404 ()
	{
		$view = new View ( 'not_found', $this );
		$this->l = Language::Factory ( 'not_found' );

		$this->addTitle ( $this->l->Get ( 'Title' ) );
		$this->addDescription ( $this->l->Get ( 'Description' ) );

		$this->response->Header ( 'HTTP/1.0 404 Not Found' );
		echo $this->Display ( $view );
		Die ();
	}
}

?>