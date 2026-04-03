<?php $MenuContent = Registry::Get ( 'core' )->ExecuteAction ( 'Menu_Controller', 'Default' ) ?>

<!DOCTYPE html>
<html lang="<?php echo Config::Get ( 'common', 'lang', 'Locale' ) ?>">
	<head>
		<meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title><?php echo $this->c->page['title'] ?></title>
		<meta name="description" content="<?php echo $this->c->page['description'] ?>" />
		<link rel="shortcut icon" href="<?php echo $this->c->urlConfig['Base'] ?>favicon.png" />
		<meta name="google-adsense-account" content="ca-pub-7409505484441359">
        <meta name="google-site-verification" content="1lmdN2Hc_BqGXQWRkfG8LOMlYmFbWcOuc_E3tUQnI-4" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
        
        <?php if ( Config::Get ( 'common', 'Dev' ) === true ): ?>
            <link rel="stylesheet" href="<?php echo $this->c->urlConfig['Static'] ?>css_dev.php?f=<?php echo Config::Get ( 'files', 'css', 'General' ) ?>?<?php echo Time () ?>" type="text/css" />
        <?php else: ?>
            <link rel="stylesheet" href="<?php echo $this->c->urlConfig['Static'] ?>css/general_v111.css" type="text/css" />
        <?php endif; ?>

        <?php // FB Opengraph tags ?>
            <?php if ( !empty ( $this->c->page['location'] ) ) : ?>
                <?php if ( $this->c->page['location'] == 'index' ) : ?>
                    <meta property="og:url" content="<?php echo $this->c->urlConfig['Base'] ?>" />
                <?php endif ?>
            <?php else : ?>
                <?php $actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>
                <meta property="og:url" content="<?php echo $actual_link; ?>" />
            <?php endif ?>
                <meta property="og:type" content="website" />
                <meta property="og:title" content="<?php echo $this->c->page['title'] ?>" />
                <?php if ( !empty ( $this->c->page['facebookDescription'] )) : ?>
                    <meta property="og:description" content="<?php echo $this->c->page['facebookDescription'] ?>" />
                <?php else : ?>
                    <meta property="og:description" content="<?php echo $this->c->page['description'] ?>" />
                <?php endif ?>
                <meta property="og:locale" content="sl_SI" />
                <meta property="fb:app_id" content="346605898678" />
                <?php if ( !empty ( $this->c->page['facebookImage'] )) : ?>
                    <meta property="og:image" content="<?php echo $this->c->page['facebookImage'] ?>" />
                <?php elseif ( !empty ( $this->c->page['stationImage'] )) : ?>
                    <meta property="og:image" content="<?php echo $this->c->page['stationImage'] ?>" />
                <?php else : ?>
                    <meta property="og:image" content="<?php echo $this->c->urlConfig['StaticImages'] ?>spored-tv.svg" />
                <?php endif ?>
        <?php // end FB Opengraph tags ?>		

	</head>
	<body>
        <header class="header">
            <div class="container">
                <div class="header__main">
                    <a href="<?php echo $this->c->urlConfig['Base'] ?>"><img src="<?php echo $this->c->urlConfig['StaticImages'] ?>spored-tv.svg" class="logo" alt="<?php echo $this->c->ml->Get ( 'LogoTitle' ) ?>"></a>
                  
                    <form method="get" action="<?php echo $this->c->url->RedirectToSearchResults () ?>" id="SearchForm" class="search">
                        <input type="text" id="txtSearch" name="txtSearch" placeholder="<?php if ( $this->c->page['SearchTag'] !== null ): echo htmlentities ( $this->c->page['SearchTag'] ); else: echo $this->c->ml->Get ( 'SearchFieldValue' ); endif ?>" />
                        <button type="submit" id="btnSearch" name="button"><?php echo $this->c->ml->Get ( 'BtnSearch' ) ?></button>
                        <input type="hidden" id="initPrettySearch" value="<?php if ( $this->c->page['SearchTag'] !== null ): echo '0'; else: echo '1'; endif ?>" />
                    </form>
                </div>

                <div class="left__item">
                    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7409505484441359"
                         crossorigin="anonymous"></script>
                    <!-- Spored sidebar -->
                    <ins class="adsbygoogle"
                         style="display:block"
                         data-ad-client="ca-pub-7409505484441359"
                         data-ad-slot="5963167954"
                         data-ad-format="auto"
                         data-full-width-responsive="true"></ins>
                    <script>
                         (adsbygoogle = window.adsbygoogle || []).push({});
                    </script>
                </div>

                <a href="#" class="search__btn"><img src="<?php echo $this->c->urlConfig['StaticImages'] ?>search.svg" alt=""></a>
                <a href="#" class="nav__btn"><?php echo $this->c->ml->Get ( 'StationListMobile' ) ?></a>
            </div>
        </header>

        <div class="center__item">
            <div class="center__item--tablet">
                <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7409505484441359"
                     crossorigin="anonymous"></script>
                <!-- Spored Header -->
                <ins class="adsbygoogle"
                     style="display:block"
                     data-ad-client="ca-pub-7409505484441359"
                     data-ad-slot="7802863235"
                     data-ad-format="auto"
                     data-full-width-responsive="true"></ins>
                <script>
                     (adsbygoogle = window.adsbygoogle || []).push({});
                </script>
            </div>
        </div>

        <main>
            <div class="container">
                <div class="content__main">
                    <?php echo $MenuContent ?>
                    <?php echo $MainContent ?>
                </div>
            </div>
        </main>

        <footer>
            <div class="container">
              <div class="footer">
                <p><?php echo $this->c->ml->Get ( 'Copy' ) ?></p>
              </div>
            </div>
        </footer>
        
        <a href="#" class="go-top"></a>

<?php if ( Config::Get ( 'common', 'Dev' ) === true ): ?>
	<?php foreach ( Config::Get ( 'files', 'js', 'General' ) as $jsKey => $jsFile ): ?>
	<script type="text/javascript" src="<?php echo $this->c->urlConfig['Static'] ?>js_dev.php?f=<?php echo $jsFile ?>"></script>
	<?php
	endforeach;

	if ( Count ( $this->c->jsFiles ) > 0 ):
	foreach ( $this->c->jsFiles as $key => $jsFile ): ?>
		<script type="text/javascript" src="<?php echo $this->c->urlConfig['Static'] ?>js_dev.php?f=<?php echo $jsFile ?>?<?php echo Time () ?>"></script>
	<?php endforeach;
	endif;

else: ?>
	<script type="text/javascript" src="<?php echo $this->c->urlConfig['Static'] ?>js/general_v<?php echo Config::DbGet ( 'js_cache_General' ) ?>.js"></script>
	<?php if ( IsSet ( $this->c->page['JsKeyName'] ) === true ): ?><script type="text/javascript" src="<?php echo $this->c->urlConfig['Static'] ?>js/<?php echo StrToLower ( $this->c->page['JsKeyName'] ) ?>_v<?php echo $this->c->page['JsCacheKey'] ?>.js"></script><?php endif ?>
<?php endif ?>

<?php if ( !empty ( $this->c->page['location'] ) && $this->c->page['location'] == 'index' ) : ?>
	<?php //structured data ?>
	<script type="application/ld+json">
		[
			{
				"@context": "http://schema.org",
				"@type": "WebSite",
					"name": "Spored.tv",
					"alternateName": "Spored.TV",
					"url": "https://spored.tv"
			},
			{
				"@context": "http://schema.org",
				"@type": "Organization",
					"url": "https://spored.tv",
					"logo": "https://s.spored.tv/spored-tv.svg"
			}	  
		]
	</script>
<?php endif ?>
	
	<?php // analytics ?>
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-YSDRRCBZY3"></script>
	<script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js', new Date());

	gtag('config', 'G-YSDRRCBZY3');
	</script>
    
    <script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "s0rpfbndfh");
    </script>
	</body>
</html>