<?php

// crwaler controler to get best movie of the day for twitter and Facebook
// by Tine Koloini, july 28, 2016
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableProPlusTwitterFacebook/StartCrawlers

class cron_TwitterFacebook_Controller extends Base_Controller
{
	public function GetBestMovies ( $Date, $Time, $Limit, $CacheId )
	{
		$bestMoviesModel = Core::LoadModel ( 'movies_BestMovies' );
		$bestMovies = $bestMoviesModel->GetBestMoviesList ( $Date, $Time, $Limit, $CacheId );
		return $bestMovies;
	}	
	
	public function PublishTwitterAction ()
	{
		// we run this cron at 1 pm on wednesday and friday
		$Date = Date ( 'Y-m-d' );
		$Time = Time () + 18000; // we only publish if movie is late in the afternoon, now+5 hours = from 6 pm on
		$Limit = 1;
		$CacheId = 'twitter-best-movies';
		
		// get the best imdb item
		$bestTwitterMovie = $this->GetBestMovies ( $Date, $Time, $Limit, $CacheId );
		$bestTwitterMovie = $bestTwitterMovie[0];
		
		// we only post, if the rate is 6 or higher
		if ( $bestTwitterMovie['imdbrate'] >= 6 )
		{
			// link on spored.tv
			$itemLink = Config::Get ( 'common', 'url', 'Base' ) . 'filmi/' . $bestTwitterMovie['imdbyear'] . '/' . $bestTwitterMovie['url'] . '/' . $bestTwitterMovie['movie_id'] . '/';
			
			// get genre
			$firstGenre = explode (', ', $bestTwitterMovie['imdb_genre'] );

			// let's make a tweet
			$contentTwitter = 'Film dneva: ' .  spored:: RemoveMovieFromTitle ( $bestTwitterMovie['title'] ) . ', ' . $bestTwitterMovie['imdbyear'] . ', ' . $firstGenre[0] . '. IMDb: ' . $bestTwitterMovie['imdbrate'] .  '. Danes ob: ' . $bestTwitterMovie['time_table_time'] . ', ' . $bestTwitterMovie['station_title'] . ' ' . $itemLink;
							
			if ( strlen ( $contentTwitter ) <= 266 )
				$contentTwitter = $contentTwitter . ' #spored #film';

			// twitter settings
			$consumerKey = 'wiZOpqRl5MPHiPHMrBh20KVK1';
			$consumerSecret = 'MGgYccWGyHolwuy27ARsQT3bf1QyjaMfOD31pMnyG6M7BPifZD';

			$oAuthToken = '194520423-Ow3WDLcdjTmvTAkeTMoPd3h6IfeK7KAapJHi2hCC';
			$oAuthSecret = 'gkCmmu8IpWGcv4eRv42LqhaEldIvQrrYuFBM1TemAZ6aO';
			
			// let's post on twitter
			$tweet = new TwitterOAuth ( $consumerKey, $consumerSecret, $oAuthToken, $oAuthSecret );
			$tweet->post ( 'statuses/update', Array ( 'status' => $contentTwitter ) );
		}
	}
	
	public function PublishFacebookAction ()
	{
		// cd /usr/local/www/spored/hosts/spored.tv/; ./cli.sh www action cron_TwitterFacebook/PublishFacebook
		// we run this cron at 1 pm on wednesday and friday
		$Date = Date ( 'Y-m-d' );
		$Time = Time () + 18000; // we only publish if movie is late in the afternoon, now+5 hours = from 6 pm on
		$Limit = 1;
		$CacheId = 'facebook-best-movies';
		
		// get the best imdb item
		$bestFacebookMovie = $this->GetBestMovies ( $Date, $Time, $Limit, $CacheId );
		$bestFacebookMovie = $bestFacebookMovie[0];

		// we only post, if the rate is 6 or higher
		if ( $bestFacebookMovie['imdbrate'] >= 6 )
		{
			// link on spored.tv
			$itemLink = Config::Get ( 'common', 'url', 'Base' ) . 'filmi/' . $bestFacebookMovie['imdbyear'] . '/' . $bestFacebookMovie['url'] . '/' . $bestFacebookMovie['movie_id'] . '/';
			
			// image link
			// $imageLink = 'https://s.spored.tv/imdb/'. $bestFacebookMovie['imdbyear'] .'/' . $bestFacebookMovie['imdbid'] . '.jpg';

			// get genre
			$firstGenre = explode (', ', $bestFacebookMovie['imdb_genre'] );
			
			// incude facebook library
			$basePath = Config::Get ( 'fbopengraph', 'path', 'Vendor' );
			Require_once $basePath . 'autoload.php';

			// go here
			// https://developers.facebook.com/tools/explorer/346605898678/
			// take Spored as FB app; take Page Acess Token (not user, not page, but page acess - select SPORED from drop down)
			// must have manage pages, publish pages, publish to groups, pages show list selected
			// DO NOT hit "Get Acess Token"; just copy the token in the field
			// copy token here
			// https://developers.facebook.com/tools/debug/accesstoken/
			// App ID	346605898678 : Spored.tv
			// Type	Page
			// Page ID	338101953965 : TV SPORED
			// extend it; hit debug
			// it should be Expires	Never; Scopes	manage_pages, pages_show_list, publish_pages, publish_to_groups, public_profile
// 			$access_token = "";
			
			// call api
			$fb = new Facebook\Facebook([
			  'app_id' => Config::Get ( 'common', 'FbAppId' ),
			  'app_secret' => Config::Get ( 'common', 'FbAppSecret' ),
			  'default_graph_version' => 'v4.0',
			  'default_access_token' => $access_token,
			]);
			
			try {
					$response = $fb->post(
					'/' . Config::Get ( 'common', 'FbPageId' ) . '/feed',
					array (
						'message' => 'Film dneva: ' .  $bestFacebookMovie['title'] . ', ' . $bestFacebookMovie['imdbyear'] . ', ' . $firstGenre[0] . '. IMDb: ' . $bestFacebookMovie['imdbrate'] .  '. Danes ob: ' . $bestFacebookMovie['time_table_time'] . ', ' . $bestFacebookMovie['station_title'],
						//'picture' => $imageLink,
						'link' => $itemLink
					),
					$access_token
				  );
				
				} catch (Facebook\Exceptions\FacebookResponseException $e)  {
					handy::SendEmail ( 'cron@hulk', 'cron@hulk', 'error@popcom.si', 'error@popcom.si', 'spored FB failed', $e->getMessage (), $e->getMessage () );
					exit;
				} catch (Facebook\Exceptions\FacebookSDKException $e) {
					handy::SendEmail ( 'cron@hulk', 'cron@hulk', 'error@popcom.si', 'error@popcom.si', 'spored FB failed', $e->getMessage (), $e->getMessage () );
					exit;
			}			
		}
	}
}

?>