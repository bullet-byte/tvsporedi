<?php

class Deploy_Controller extends Cli_Controller
{
	public function ClearConfigCacheAction ()
	{
		$this->cache->DeleteByTag ( 'config' );
	}

	public function BuildJsCacheAction ()
	{
		$keysToCompile = 'all';
		if ( IsSet ( $_SERVER['argv'][4] ) )
			$keysToCompile = $_SERVER['argv'][4];

		$configKeys = Config::Get ( 'files', 'js', null, false );

		if ( $keysToCompile !== 'all' )
		{
			$keysToCompile = Explode ( ',', $keysToCompile );
			$newConfigKeys = Array ();
			foreach ( $configKeys as $jsKey => $jsFiles )
			{
				if ( In_Array ( $jsKey, $keysToCompile ) === true )
					$newConfigKeys[$jsKey] = $jsFiles;
			}

			$configKeys = $newConfigKeys;
		}

		$l = Language::Factory ( 'javascript' );
		$urlBuilderClassName = Config::Get ( 'common', 'UrlBuilderName' );
		$url = new $urlBuilderClassName ( Config::Get ( 'common', 'url', 'Base' ), Config::Get ( 'url' ), Config::Get ( 'routes', 'ParametersMap' ) );
		$staticStorage = RemoteStorage::GetInstance ( 'static_storage' );

		$total = Count ( $configKeys );
		$i = 1;
		foreach ( $configKeys as $jsKey => $jsFiles )
		{
			echo $jsKey . ' ... ';

			if ( Is_Array ( $jsFiles ) === false )
				$jsFiles = Array ( $jsFiles );

			$jsCacheKey = Config::DbGet ( 'js_cache_' . $jsKey, false );
			if ( $jsCacheKey === null )
			{
				$jsCacheKey = 0;
				$this->db->Insert (
					'config',
					Array (
						'name' => Array ( 's', 'js_cache_' . $jsKey ),
						'value' => Array ( 's', $jsCacheKey )
					)
				);
			}
			else
				$jsCacheKey = $jsCacheKey * 1;

			$jsCacheKey = $jsCacheKey + 1;

			$files = Array ();
			$tmpFiles = Array ();
			foreach ( $jsFiles as $key => $jsFile )
			{
				if ( StrPos ( $jsFile, '.php' ) !== false )
				{
					Ob_Start ();
					Include ( Config::Get ( 'common', 'path', 'Js' ) . Str_Replace ( '.php', '', $jsFile ) );
					$jsContent = Ob_Get_Contents ();
					Ob_Clean ();

					$tmpFileName = Config::Get ( 'common', 'path', 'Base' ) . 'tmp/' . Md5 ( $jsFile ) . '.js';
					File_Put_Contents ( $tmpFileName, $jsContent );

					$files[] = $tmpFileName;
					$tmpFiles[] = $tmpFileName;
				}
				else
					$files[] = Config::Get ( 'common', 'path', 'Js' ) . $jsFile;
			}

			$tmpJsFileName = Config::Get ( 'common', 'path', 'Base' ) . 'tmp/' . Md5 ( $jsKey . Rand ( 1, 100000 ) ) . '.js';
			$tmpFiles[] = $tmpJsFileName;

			Exec ( 'uglifyjs ' . Implode ( ' ', $files ) . ' --output ' . $tmpJsFileName . ' --compress --mangle 2>&1' );

			$staticStorage->CopyFromLocal (
				'none',
				$tmpJsFileName,
				'js/' . StrToLower ( $jsKey ) . '_v' . $jsCacheKey . '.js',
				RemoteStorage::COPY_TO_ALL
			);

			foreach ( $tmpFiles as $k => $file )
				@UnLink ( $file );

			Config::DbSet ( 'js_cache_' . $jsKey, $jsCacheKey );

			echo 'done [' . $i . '/' . $total . "]\n";
			$i++;
		}
	}

	public function BuildCssCacheAction ()
	{
		$keysToCompile = 'all';
		if ( IsSet ( $_SERVER['argv'][4] ) )
			$keysToCompile = $_SERVER['argv'][4];

		$configKeys = Config::Get ( 'files', 'css', null, false );

		if ( $keysToCompile !== 'all' )
		{
			$keysToCompile = Explode ( ',', $keysToCompile );
			$newConfigKeys = Array ();
			foreach ( $configKeys as $cssKey => $cssFiles )
			{
				if ( In_Array ( $cssKey, $keysToCompile ) === true )
					$newConfigKeys[$cssKey] = $cssFiles;
			}

			$configKeys = $newConfigKeys;
		}

		$staticStorage = RemoteStorage::GetInstance ( 'static_storage' );

		$total = Count ( $configKeys );
		$i = 1;
		foreach ( $configKeys as $cssKey => $cssFiles )
		{
			echo $cssKey . ' ... ';

			$cssCacheKey = Config::DbGet ( 'css_cache_' . $cssKey, false );
			if ( $cssCacheKey === null )
			{
				$cssCacheKey = 0;
				$this->db->Insert (
					'config',
					Array (
						'name' => Array ( 's', 'css_cache_' . $cssKey ),
						'value' => Array ( 's', $cssCacheKey )
					)
				);
			}
			else
				$cssCacheKey = $cssCacheKey * 1;

			$cssCacheKey = $cssCacheKey + 1;

			if ( Is_Array ( $cssFiles ) === false )
				$cssFiles = Array ( $cssFiles );

			$cssContent = '';
			foreach ( $cssFiles as $key => $cssFile )
			{
				$tmpCssFileName = Config::Get ( 'common', 'path', 'Base' ) . 'tmp/' . Md5 ( $cssFile . Rand ( 1, 100000 ) ) . '.css';
				System ( '/usr/local/bin/sass ' . Config::Get ( 'common', 'path', 'Base' ) . 'css/' . $cssFile . ' ' . $tmpCssFileName . ' -t compressed' );
				$cssContent .= File_Get_Contents ( $tmpCssFileName );
				UnLink ( $tmpCssFileName );
			}

			$cssContent = Str_Replace ( "\n", '', $cssContent );

			$tmpDestinationFileName = Config::Get ( 'common', 'path', 'Base' ) . 'tmp/' . Md5 ( $cssKey ) . Rand ( 1, 100000 ) . '.css';
			File_Put_Contents ( $tmpDestinationFileName, $cssContent );
			$staticStorage->CopyFromLocal (
				'none',
				$tmpDestinationFileName,
				'css/' . StrToLower ( $cssKey ) . '_v' . $cssCacheKey . '.css',
				RemoteStorage::COPY_TO_ALL
			);
			UnLink ( $tmpDestinationFileName );

			Config::DbSet ( 'css_cache_' . $cssKey, $cssCacheKey );

			echo 'done [' . $i . '/' . $total . "]\n";
			$i++;
		}
	}
}

class JSMin
{
	const ORD_LF=10;const ORD_SPACE=32;protected $a='';protected $b='';protected $input='';protected $inputIndex=0;protected $inputLength=0;protected $lookAhead=null;protected $output='';public static function minify($js){$jsmin=new JSMin($js);return $jsmin->min();}public function __construct($input){$this->input=str_replace("\r\n","\n",$input);$this->inputLength=strlen($this->input);}protected function action($d){switch($d){case 1:$this->output.=$this->a;case 2:$this->a=$this->b;if($this->a==="'"||$this->a==='"'){for(;;){$this->output.=$this->a;$this->a=$this->get();if($this->a===$this->b){break;}if(ord($this->a)<=self::ORD_LF){throw new JSMinException('Unterminated string literal.');}if($this->a==='\\'){$this->output.=$this->a;$this->a=$this->get();}}}case 3:$this->b=$this->next();if($this->b==='/'&&($this->a==='('||$this->a===','||$this->a==='='||$this->a===':'||$this->a==='['||$this->a==='!'||$this->a==='&'||$this->a==='|'||$this->a==='?')){$this->output.=$this->a.$this->b;for(;;){$this->a=$this->get();if($this->a==='/'){break;}elseif($this->a==='\\'){$this->output.=$this->a;$this->a=$this->get();}elseif(ord($this->a)<=self::ORD_LF){throw new JSMinException('Unterminated regular expression '.'literal.');}$this->output.=$this->a;}$this->b=$this->next();}}}protected function get(){$c=$this->lookAhead;$this->lookAhead=null;if($c===null){if($this->inputIndex<$this->inputLength){$c=$this->input[$this->inputIndex];$this->inputIndex+=1;}else{$c=null;}}if($c==="\r"){return "\n";}if($c===null||$c==="\n"||ord($c)>=self::ORD_SPACE){return $c;}return ' ';}protected function isAlphaNum($c){return ord($c)>126||$c==='\\'||preg_match('/^[\w\$]$/',$c)===1;}protected function min(){$this->a="\n";$this->action(3);while($this->a!==null){switch($this->a){case ' ':if($this->isAlphaNum($this->b)){$this->action(1);}else{$this->action(2);}break;case "\n":switch($this->b){case '{':case '[':case '(':case '+':case '-':$this->action(1);break;case ' ':$this->action(3);break;default:if($this->isAlphaNum($this->b)){$this->action(1);}else{$this->action(2);}}break;default:switch($this->b){case ' ':if($this->isAlphaNum($this->a)){$this->action(1);break;}$this->action(3);break;case "\n":switch($this->a){case '}':case ']':case ')':case '+':case '-':case '"':case "'":$this->action(1);break;default:if($this->isAlphaNum($this->a)){$this->action(1);}else{$this->action(3);}}break;default:$this->action(1);break;}}}return $this->output;}protected function next(){$c=$this->get();if($c==='/'){switch($this->peek()){case '/':for(;;){$c=$this->get();if(ord($c)<=self::ORD_LF){return $c;}}case '*':$this->get();for(;;){switch($this->get()){case '*':if($this->peek()==='/'){$this->get();return ' ';}break;case null:throw new JSMinException('Unterminated comment.');}}default:return $c;}}return $c;}protected function peek(){$this->lookAhead = $this->get();return $this->lookAhead;}
}

class JSMinException extends Exception {}

?>