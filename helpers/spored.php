<?php

class spored
{
	public static function FormatDate ( $Date, $Ml )
	{
		$months = $Ml->Get ( 'Months' );
		$month = $months[Date ( 'm', $Date ) - 1];
		$day = Date ( 'j', $Date );
		$year = Date ( 'Y', $Date );

		return $day . '. ' . $month . ' ' . $year;
	}
	
	public static function ChangeUtfCharacters ( $Content )
	{
		if ( mb_check_encoding ($Content, 'UTF-8'))
			$Content = utf8_decode($Content);

		return $Content;
	}
	
	public static function ChangeSomeUtfCharacters ( $Content )
	{
	// http://www.i18nqa.com/debug/bug-iso8859-1-vs-windows-1252.html
	$replace = Array ();
		$replace['<C3><85><C2><BE>'] = '<C5><BE>';
		$replace['<C3><84> '] = '<C4><8D>';
		$replace['<C3><84>'] = '<C4><8D>';
		$replace['<C3><85><C2><A1>'] = '<C5><A1>';
		$replace['<C3><85><C2><BD>'] = '<C5><BD>';
		$replace['<C3><85><C2><A0>'] = '<C5><A0>';
		$replace['<C3><83><C2><BC>'] = '<C3><BC>';
		$replace['<C3><82>'] = '';

	foreach ( $replace as $key => $value )
		$Content = Str_Replace ( $key, $value, $Content );

		return $Content;
	}	
	
	public static function RemoveMovieFromTitle ( $title )
	{
		$title = str_Replace ( ', film', '', $title );
		return $title;
	}
	
	public static function GetImdbGenre ( $Genre )
	{
		$Genre = str_Replace ( 'Comedy', 'Komedija', $Genre );
		$Genre = str_Replace ( 'Romance', 'Romantični', $Genre );
		$Genre = str_Replace ( 'Action', 'Akcijski', $Genre );
		$Genre = str_Replace ( 'Family', 'Družinski', $Genre );
		$Genre = str_Replace ( 'History', 'Zgodovinski', $Genre );
		$Genre = str_Replace ( 'Mystery', 'Misterij', $Genre );
		$Genre = str_Replace ( 'War', 'Vojni', $Genre );
		$Genre = str_Replace ( 'Adventure', 'Avantura', $Genre );
		$Genre = str_Replace ( 'Fantasy', 'Fantazijski', $Genre );
		$Genre = str_Replace ( 'Horror', 'Grozljivka', $Genre );
		$Genre = str_Replace ( 'News', 'Informativni', $Genre );
		$Genre = str_Replace ( 'Sport', 'Športni', $Genre );
		$Genre = str_Replace ( 'Western', 'Vestern', $Genre );
		$Genre = str_Replace ( 'Animation', 'Risani', $Genre );
		$Genre = str_Replace ( 'Documentary', 'Dokumentarni', $Genre );
		$Genre = str_Replace ( 'Thriller', 'Triler', $Genre );
		$Genre = str_Replace ( 'Musical', 'Muzikal', $Genre );
		$Genre = str_Replace ( 'Music', 'Glasbeni', $Genre );
		$Genre = str_Replace ( 'Reality-TV', 'Resničnostni', $Genre );
		$Genre = str_Replace ( 'Talk-Show', 'Pogovorni', $Genre );
		$Genre = str_Replace ( 'Biography', 'Biografski', $Genre );
		$Genre = str_Replace ( 'Sci-Fi', 'Znanstvena fantastika', $Genre );
		$Genre = str_Replace ( 'Crime', 'Kriminalni', $Genre );
		$Genre = str_Replace ( 'Game-Show', 'Resničnostni', $Genre );
		
		$Genre = strtolower ( $Genre );
		return $Genre;
	}
	
	public static function TranslateMovieCountry ( $Text )
	{
		$Text = str_Replace ( 'USA', 'ZDA', $Text );
		$Text = str_Replace ( 'Germany', 'Nemčija', $Text );
		$Text = str_Replace ( 'Austria', 'Avstrija', $Text );
		$Text = str_Replace ( 'Canada', 'Kanada', $Text );
		$Text = str_Replace ( 'Spain', 'Španija', $Text );
		$Text = str_Replace ( 'Brazil', 'Brazilija', $Text );
		$Text = str_Replace ( 'Italy', 'Italija', $Text );
		$Text = str_Replace ( 'France', 'Francija', $Text );
		$Text = str_Replace ( 'Yugoslavia', 'Jugoslavija', $Text );
		$Text = str_Replace ( 'Russia', 'Rusija', $Text );
		$Text = str_Replace ( 'Ireland', 'Irska', $Text );
		$Text = str_Replace ( 'Norwey', 'Norveška', $Text );
		$Text = str_Replace ( 'Denmark', 'Danska', $Text );
		$Text = str_Replace ( 'Sweden', 'Švedska', $Text );
		$Text = str_Replace ( 'Hungary', 'Madžarska', $Text );
		$Text = str_Replace ( 'Serbia', 'Srbija', $Text );
		$Text = str_Replace ( 'New Zealand', 'Nova Zelandija', $Text );
		$Text = str_Replace ( 'Switzerland', 'Švica', $Text );
		$Text = str_Replace ( 'Japan', 'Japonska', $Text );
		$Text = str_Replace ( 'Australia', 'Avstralija', $Text );
		$Text = str_Replace ( 'Taiwan', 'Tajvan', $Text );
		$Text = str_Replace ( 'Kenya', 'Kenija', $Text );
		$Text = str_Replace ( 'Somalia', 'Somalija', $Text );
		$Text = str_Replace ( 'Bulgaria', 'Bolgarija', $Text );
		$Text = str_Replace ( 'UK', 'Velika Britanija', $Text );
		$Text = str_Replace ( 'Croatia', 'Hrvaška', $Text );
		$Text = str_Replace ( 'Slovenia', 'Slovenija', $Text );
		$Text = str_Replace ( 'Belgium', 'Belgija', $Text );
		$Text = str_Replace ( 'China', 'Kitajska', $Text );
		$Text = str_Replace ( 'Czech Republic', 'Češka', $Text );
		$Text = str_Replace ( 'Norway', 'Norveška', $Text );
		$Text = str_Replace ( 'Greece', 'Grčija', $Text );
		$Text = str_Replace ( 'India', 'Indija', $Text );
		$Text = str_Replace ( 'Republic of Macedonia', 'Severna Makedonija', $Text );
		$Text = str_Replace ( 'Bosnia and Herzegovina', 'BiH', $Text );
		$Text = str_Replace ( 'Mexico', 'Mehika', $Text );
		$Text = str_Replace ( 'Lithuania', 'Litva', $Text );
		$Text = str_Replace ( 'South Africa', 'Južna Afrika', $Text );
		$Text = str_Replace ( 'Finland', 'Finska', $Text );
		$Text = str_Replace ( 'Palestine', 'Palestina', $Text );
		$Text = str_Replace ( 'Morocco', 'Maroko', $Text );
		$Text = str_Replace ( 'Georgia', 'Gruzija', $Text );
		$Text = str_Replace ( 'Poland', 'Poljska', $Text );
		$Text = str_Replace ( 'Brunei', 'Brunej', $Text );
		$Text = str_Replace ( 'United Arab Emirates', 'Združeni Arabski Emirati', $Text );
		$Text = str_Replace ( 'Isle Of Man', 'Otok Man', $Text );
		$Text = str_Replace ( 'Argentina', 'Argentina', $Text );
		$Text = str_Replace ( 'Australia', 'Avstralija', $Text );
		$Text = str_Replace ( 'Colombia', 'Kolumbija', $Text );
		$Text = str_Replace ( 'Costa Rica', 'Kostarika', $Text );
		$Text = str_Replace ( 'Denmark', 'Danska', $Text );
		$Text = str_Replace ( 'Finland', 'Finska', $Text );
		$Text = str_Replace ( 'Hungary', 'Madžarska', $Text );
		$Text = str_Replace ( 'Iceland', 'Islandija', $Text );
		$Text = str_Replace ( 'Ireland', 'Irska', $Text );
		$Text = str_Replace ( 'Malaysia', 'Malezija', $Text );
		$Text = str_Replace ( 'Netherlands', 'Nizozemska', $Text );
		$Text = str_Replace ( 'New Zealand', 'Nova Zelandija', $Text );
		$Text = str_Replace ( 'Poland', 'Poljska', $Text );
		$Text = str_Replace ( 'Portugal', 'Portugalska', $Text );
		$Text = str_Replace ( 'Romania', 'Romunija', $Text );
		$Text = str_Replace ( 'Singapore', 'Singapur', $Text );
		$Text = str_Replace ( 'Afghanistan', 'Afganistan', $Text );
		$Text = str_Replace ( 'Åland Islands', 'Alandski otoki', $Text );
		$Text = str_Replace ( 'Albania', 'Albanija', $Text );
		$Text = str_Replace ( 'Algeria', 'Alžirija', $Text );
		$Text = str_Replace ( 'American Samoa', 'Ameriška Samoa', $Text );
		$Text = str_Replace ( 'Andorra', 'Andora', $Text );
		$Text = str_Replace ( 'Angola', 'Angola', $Text );
		$Text = str_Replace ( 'Anguilla', 'Angvila', $Text );
		$Text = str_Replace ( 'Antarctica', 'Antarktika', $Text );
		$Text = str_Replace ( 'Antigua and Barbuda', 'Antigva in Barbuda', $Text );
		$Text = str_Replace ( 'Armenia', 'Armenija', $Text );
		$Text = str_Replace ( 'Azerbaijan', 'Azerbajdžan', $Text );
		$Text = str_Replace ( 'Bahamas', 'Bahami', $Text );
		$Text = str_Replace ( 'Bahrain', 'Bahrajn', $Text );
		$Text = str_Replace ( 'Bangladesh', 'Bangladeš', $Text );
		$Text = str_Replace ( 'Barbados', 'Barbados', $Text );
		$Text = str_Replace ( 'Belarus', 'Belorusija', $Text );
		$Text = str_Replace ( 'Belize', 'Belize', $Text );
		$Text = str_Replace ( 'Benin', 'Benin', $Text );
		$Text = str_Replace ( 'Bermuda', 'Bermudi', $Text );
		$Text = str_Replace ( 'Western Sahara', 'Zahodna Sahara', $Text );
		$Text = str_Replace ( 'West Germany', 'Zahodna Nemčija', $Text );
		$Text = str_Replace ( 'Serbia and Montenegro', 'Srbija in Črna gora', $Text );
		$Text = str_Replace ( 'Bhutan', 'Butan', $Text );
		$Text = str_Replace ( 'Bolivia', 'Bolivija', $Text );
		$Text = str_Replace ( 'Botswana', 'Bocvana', $Text );
		$Text = str_Replace ( 'Bouvet Island', 'Bouvetov otok', $Text );
		$Text = str_Replace ( 'British Indian Ocean Territory', 'Britansko ozemlje v Indijskem oceanu', $Text );
		$Text = str_Replace ( 'British Virgin Islands', 'Britanski Deviški otoki', $Text );
		$Text = str_Replace ( 'Burkina Faso', 'Burkina Faso', $Text );
		$Text = str_Replace ( 'Burma', 'Mjanmar', $Text );
		$Text = str_Replace ( 'Burundi', 'Burundi', $Text );
		$Text = str_Replace ( 'Cambodia', 'Kambodža', $Text );
		$Text = str_Replace ( 'Cameroon', 'Kamerun', $Text );
		$Text = str_Replace ( 'Cape Verde', 'Zelenortski otoki', $Text );
		$Text = str_Replace ( 'Cayman Islands', 'Kajmanji otoki', $Text );
		$Text = str_Replace ( 'Central African Republic', 'Srednjeafriška republika', $Text );
		$Text = str_Replace ( 'Chad', 'Čad', $Text );
		$Text = str_Replace ( 'Christmas Island', 'Božični otok', $Text );
		$Text = str_Replace ( 'Comoros', 'Komori', $Text );
		$Text = str_Replace ( 'Congo', 'Kongo', $Text );
		$Text = str_Replace ( 'Cook Islands', 'Cookovi otoki', $Text );
		$Text = str_Replace ( "Côte d'Ivoire", 'Slonokoščena obala', $Text );
		$Text = str_Replace ( 'Cyprus', 'Ciper', $Text );
		$Text = str_Replace ( 'Czechoslovakia', 'Češkoslovaška', $Text );
		$Text = str_Replace ( 'Democratic Republic of the Congo', 'Vzhodni Kongo', $Text );
		$Text = str_Replace ( 'Djibouti', 'Džibuti', $Text );
		$Text = str_Replace ( 'Dominica', 'Dominika', $Text );
		$Text = str_Replace ( 'Dominican Republic', 'Dominikanska republika', $Text );
		$Text = str_Replace ( 'East Germany', 'Nemška demokratična republika', $Text );
		$Text = str_Replace ( 'Ecuador', 'Ekvador', $Text );
		$Text = str_Replace ( 'Egypt', 'Egipt', $Text );
		$Text = str_Replace ( 'El Salvador', 'Salvador', $Text );
		$Text = str_Replace ( 'Equatorial Guinea', 'Ekvatorialna Gvineja', $Text );
		$Text = str_Replace ( 'Eritrea', 'Eritreja', $Text );
		$Text = str_Replace ( 'Estonia', 'Estonija', $Text );
		$Text = str_Replace ( 'Ethiopia', 'Etiopija', $Text );
		$Text = str_Replace ( 'Falkland Islands', 'Falklandski otoki', $Text );
		$Text = str_Replace ( 'Faroe Islands', 'Ferski otoki', $Text );
		$Text = str_Replace ( 'Federated States of Micronesia', 'Federativne države Mikronezije', $Text );
		$Text = str_Replace ( 'Fiji', 'Fidži', $Text );
		$Text = str_Replace ( 'French Guiana', 'Francoska Gvajana', $Text );
		$Text = str_Replace ( 'French Polynesia', 'Francoska Polinezija', $Text );
		$Text = str_Replace ( 'French Southern Territories', 'Francoska južna in antarktična ozemlja', $Text );
		$Text = str_Replace ( 'Gabon', 'Gabon', $Text );
		$Text = str_Replace ( 'Gambia', 'Gambija', $Text );
		$Text = str_Replace ( 'Ghana', 'Gana', $Text );
		$Text = str_Replace ( 'Gibraltar', 'Gibraltar', $Text );
		$Text = str_Replace ( 'Greenland', 'Grenlandija', $Text );
		$Text = str_Replace ( 'Grenada', 'Grenada', $Text );
		$Text = str_Replace ( 'Guadeloupe', 'Gvadelup', $Text );
		$Text = str_Replace ( 'Guam', 'Gvam', $Text );
		$Text = str_Replace ( 'Guatemala', 'Gvatemala', $Text );
		$Text = str_Replace ( 'Guernsey', 'Guernsey', $Text );
		$Text = str_Replace ( 'Guinea', 'Gvineja', $Text );
		$Text = str_Replace ( 'Guinea-Bissau', 'Gvineja Bissau', $Text );
		$Text = str_Replace ( 'Guyana', 'Gvajana', $Text );
		$Text = str_Replace ( 'Haiti', 'Haiti', $Text );
		$Text = str_Replace ( 'Heard Island and McDonald Islands', 'Otok Heard in otočje McDonald', $Text );
		$Text = str_Replace ( 'Honduras', 'Honduras', $Text );
		$Text = str_Replace ( 'Indonesia', 'Indonezija', $Text );
		$Text = str_Replace ( 'Jamaica', 'Jamajka', $Text );
		$Text = str_Replace ( 'Jersey', 'Jersey', $Text );
		$Text = str_Replace ( 'Jordan', 'Jordanija', $Text );
		$Text = str_Replace ( 'Kazakhstan', 'Kazahstan', $Text );
		$Text = str_Replace ( 'Kenya', 'Kenija', $Text );
		$Text = str_Replace ( 'Kiribati', 'Kiribati', $Text );
		$Text = str_Replace ( 'Korea', 'Koreja', $Text );
		$Text = str_Replace ( 'Kosovo', 'Kosovo', $Text );
		$Text = str_Replace ( 'Kuwait', 'Kuvajt', $Text );
		$Text = str_Replace ( 'Kyrgyzstan', 'Kirgizistan', $Text );
		$Text = str_Replace ( 'Laos', 'Laos', $Text );
		$Text = str_Replace ( 'Lebanon', 'Libanon', $Text );
		$Text = str_Replace ( 'Lesotho', 'Lesoto', $Text );
		$Text = str_Replace ( 'Liberia', 'Liberija', $Text );
		$Text = str_Replace ( 'Libya', 'Libija', $Text );
		$Text = str_Replace ( 'Liechtenstein', 'Lihtenštajn', $Text );
		$Text = str_Replace ( 'Luxembourg', 'Luksemburg', $Text );
		$Text = str_Replace ( 'Macao', 'Macau', $Text );
		$Text = str_Replace ( 'Madagascar', 'Madagaskar', $Text );
		$Text = str_Replace ( 'Malawi', 'Malavi', $Text );
		$Text = str_Replace ( 'Maldives', 'Maldivi', $Text );
		$Text = str_Replace ( 'Mali', 'Mali', $Text );
		$Text = str_Replace ( 'Marshall Islands', 'Marshallovi otoki', $Text );
		$Text = str_Replace ( 'Martinique', 'Martinik', $Text );
		$Text = str_Replace ( 'Mauritania', 'Mavretanija', $Text );
		$Text = str_Replace ( 'Mauritius', 'Mavricij', $Text );
		$Text = str_Replace ( 'Mayotte', 'Mayotte', $Text );
		$Text = str_Replace ( 'Moldova', 'Moldavija', $Text );
		$Text = str_Replace ( 'Monaco', 'Monako', $Text );
		$Text = str_Replace ( 'Mongolia', 'Mongolija', $Text );
		$Text = str_Replace ( 'Montenegro', 'Črna gora', $Text );
		$Text = str_Replace ( 'Montserrat', 'Montserrat', $Text );
		$Text = str_Replace ( 'Mozambique', 'Mozambik', $Text );
		$Text = str_Replace ( 'Myanmar', 'Mjanmar', $Text );
		$Text = str_Replace ( 'Namibia', 'Namibija', $Text );
		$Text = str_Replace ( 'Nauru', 'Nauru', $Text );
		$Text = str_Replace ( 'Nepal', 'Nepal', $Text );
		$Text = str_Replace ( 'Netherlands Antilles', 'Nizozemski Antili', $Text );
		$Text = str_Replace ( 'New Caledonia', 'Nova Kaledonija', $Text );
		$Text = str_Replace ( 'Nicaragua', 'Nikaragva', $Text );
		$Text = str_Replace ( 'Niger', 'Niger', $Text );
		$Text = str_Replace ( 'Nigeria', 'Nigerija', $Text );
		$Text = str_Replace ( 'Niue', 'Niue', $Text );
		$Text = str_Replace ( 'Norfolk Island', 'Norfolški otok', $Text );
		$Text = str_Replace ( 'North Korea', 'Severna Koreja', $Text );
		$Text = str_Replace ( 'North Vietnam', 'Severni Vietnam', $Text );
		$Text = str_Replace ( 'Northern Mariana Islands', 'Nemčija', $Text );
		$Text = str_Replace ( 'Oman', 'Oman', $Text );
		$Text = str_Replace ( 'Palau', 'Palav', $Text );
		$Text = str_Replace ( 'Palestinian Territory', 'Zahodni breg', $Text );
		$Text = str_Replace ( 'Papua New Guinea', 'Papuanska Nova Gvineja', $Text );
		$Text = str_Replace ( 'Paraguay', 'Paragvaj', $Text );
		$Text = str_Replace ( 'Pitcairn', 'Pitcairnovi otoki', $Text );
		$Text = str_Replace ( 'Puerto Rico', 'Portoriko', $Text );
		$Text = str_Replace ( 'Qatar', 'Katar', $Text );
		$Text = str_Replace ( 'Réunion', 'Reunion', $Text );
		$Text = str_Replace ( 'Rwanda', 'Ruanda', $Text );
		$Text = str_Replace ( 'Saint Helena', 'Sveta Helena', $Text );
		$Text = str_Replace ( 'Saint Kitts and Nevis', 'Sveti Krištof in Nevis', $Text );
		$Text = str_Replace ( 'Saint Lucia', 'Sveta Lucija', $Text );
		$Text = str_Replace ( 'Saint Pierre and Miquelon', 'Saint Pierre in Miquelon', $Text );
		$Text = str_Replace ( 'Saint Vincent and the Grenadines', 'Sveti Vincencij in Grenadine', $Text );
		$Text = str_Replace ( 'Samoa', 'Samoa', $Text );
		$Text = str_Replace ( 'San Marino', 'San Marino', $Text );
		$Text = str_Replace ( 'Sao Tome and Principe', 'Sveti Tomaž in Princ', $Text );
		$Text = str_Replace ( 'Seychelles', 'Sejšeli', $Text );
		$Text = str_Replace ( 'Siam', 'Tajska', $Text );
		$Text = str_Replace ( 'Sierra Leone', 'Sierra Leone', $Text );
		$Text = str_Replace ( 'Solomon Islands', 'Salomonovi otoki', $Text );
		$Text = str_Replace ( 'Somalia', 'Somalija', $Text );
		$Text = str_Replace ( 'South Georgia and the South Sandwich Islands', 'Južna Georgia in Južni Sandwichevi otoki', $Text );
		$Text = str_Replace ( 'South Korea', 'Južna Koreja', $Text );
		$Text = str_Replace ( 'Soviet Union', 'Sovjetska zveza', $Text );
		$Text = str_Replace ( 'Sri Lanka', 'Šrilanka', $Text );
		$Text = str_Replace ( 'Sudan', 'Sudan', $Text );
		$Text = str_Replace ( 'Suriname', 'Surinam', $Text );
		$Text = str_Replace ( 'Svalbard and Jan Mayen', 'Svalbard in Jan Mayen', $Text );
		$Text = str_Replace ( 'Syria', 'Sirija', $Text );
		$Text = str_Replace ( 'Tajikistan', 'Tadžikistan', $Text );
		$Text = str_Replace ( 'Tanzania', 'Tanzanija', $Text );
		$Text = str_Replace ( 'Timor-Leste', 'Vzhodni Timor', $Text );
		$Text = str_Replace ( 'Togo', 'Togo', $Text );
		$Text = str_Replace ( 'Tokelau', 'Tokelav', $Text );
		$Text = str_Replace ( 'Tonga', 'Tonga', $Text );
		$Text = str_Replace ( 'Trinidad and Tobago', 'Trinidad in Tobago', $Text );
		$Text = str_Replace ( 'Tunisia', 'Tunizija', $Text );
		$Text = str_Replace ( 'Turkmenistan', 'Turkmenistan', $Text );
		$Text = str_Replace ( 'Turksand Caicos Islands', 'Otoki Turks in Caicos', $Text );
		$Text = str_Replace ( 'Tuvalu', 'Tuvalu', $Text );
		$Text = str_Replace ( 'U.S. Virgin Islands', 'Deviški otoki Združenih držav', $Text );
		$Text = str_Replace ( 'Uganda', 'Uganda', $Text );
		$Text = str_Replace ( 'Uzbekistan', 'Uzbekistan', $Text );
		$Text = str_Replace ( 'Vanuatu', 'Vanuatu', $Text );
		$Text = str_Replace ( 'Vietnam', 'Vietnam', $Text );
		$Text = str_Replace ( 'Wallis and Futuna', 'Wallis in Futuna', $Text );
		$Text = str_Replace ( 'Yemen', 'Jemen', $Text );
		$Text = str_Replace ( 'Zambia', 'Zambija', $Text );
		$Text = str_Replace ( 'Zimbabwe', 'Zimbabve', $Text );
		$Text = str_Replace ( 'Germany', 'Nemčija', $Text );
		$Text = str_Replace ( 'Swaziland', 'Svazi', $Text );
		$Text = str_Replace ( 'United States Minor Outlying Islands', 'Stranski zunanji otoki Združenih držav', $Text );
		$Text = str_Replace ( 'Saint Martin', 'Sveti Martin', $Text );	
		$Text = str_Replace ( 'Bulgaria', 'Bolgarija', $Text );
		$Text = str_Replace ( 'Switzerland', 'Švica', $Text );
		$Text = str_Replace ( 'Thailand', 'Tajska', $Text );
		$Text = str_Replace ( 'Bonaire, Sint Eustatius and Saba ', 'Nizozemski Karibi', $Text );
		$Text = str_Replace ( 'Brunei Darussalam', 'Brunej', $Text );
		$Text = str_Replace ( 'Cocos (Keeling) Islands', 'Kokosovi otoki', $Text );
		$Text = str_Replace ( 'Cuba', 'Kuba', $Text );
		$Text = str_Replace ( 'Federal Republic of Yugoslavia', 'Socialistična federativna republika Jugoslavija', $Text );
		$Text = str_Replace ( 'Holy See (Vatican City State)', 'Vatikan', $Text );
		$Text = str_Replace ( 'Iraq', 'Irak', $Text );
		$Text = str_Replace ( 'Israel', 'Izrael', $Text );
		$Text = str_Replace ( 'Latvia', 'Latvija', $Text );
		$Text = str_Replace ( 'Philippines', 'Filipini', $Text );
		$Text = str_Replace ( 'Saudi Arabia', 'Savdska Arabija', $Text );
		$Text = str_Replace ( 'Slovakia', 'Slovaška', $Text );
		$Text = str_Replace ( 'Turkey', 'Turčija', $Text );
		$Text = str_Replace ( 'Ukraine', 'Ukrajina', $Text );
		$Text = str_Replace ( 'Uruguay', 'Urugvaj', $Text );		
	
		return $Text;		
	}
	
	public static function TranslateMovieLanguage ( $Text )
	{
		$Text = str_Replace ( 'English', 'angleški', $Text );
		$Text = str_Replace ( 'German', 'nemški', $Text );	
		$Text = str_Replace ( 'Spanish', 'španski', $Text );
		$Text = str_Replace ( 'Italian', 'italijanski', $Text );
		$Text = str_Replace ( 'Latin', 'latinski', $Text );
		$Text = str_Replace ( 'French', 'francoski', $Text );
		$Text = str_Replace ( 'Swiss', 'švicarski', $Text );
		$Text = str_Replace ( 'Chinese', 'kitajski', $Text );
		$Text = str_Replace ( 'Romanian', 'romunski', $Text );
		$Text = str_Replace ( 'Hebrew', 'hebrejski', $Text );
		$Text = str_Replace ( 'Polish', 'poljski', $Text );
		$Text = str_Replace ( 'Armenian', 'armenski', $Text );
		$Text = str_Replace ( 'Finnish', 'finski', $Text );
		$Text = str_Replace ( 'Japanese', 'japonski', $Text );
		$Text = str_Replace ( 'Cantonese', 'kitajski', $Text );
		$Text = str_Replace ( 'Mandarin', 'mandarinski', $Text );
		$Text = str_Replace ( 'Norwegian', 'norveški', $Text );
		$Text = str_Replace ( 'Russian', 'ruski', $Text );
		$Text = str_Replace ( 'Swedish', 'švedski', $Text );
		$Text = str_Replace ( 'Serbo-Croatian', 'srbo-hrvaški', $Text );
		$Text = str_Replace ( 'Arabic', 'arabski', $Text );
		$Text = str_Replace ( 'Greek', 'grški', $Text );
		$Text = str_Replace ( 'Korean', 'korejski', $Text );
		$Text = str_Replace ( 'Tamil', 'tamilski', $Text );
		$Text = str_Replace ( 'Hindi', 'hindujski', $Text );
		$Text = str_Replace ( 'Slovenian', 'slovenski', $Text );
		$Text = str_Replace ( 'Somali', 'somalijski', $Text );
		$Text = str_Replace ( 'Vietnamese', 'vietnamski', $Text );		
		$Text = str_Replace ( 'Hungarian', 'madžarski', $Text );
		$Text = str_Replace ( 'Czech', 'češki', $Text );
		$Text = str_Replace ( 'Serbian', 'srbski', $Text );
		$Text = str_Replace ( 'Turkish', 'turški', $Text );
		$Text = str_Replace ( 'Lithuanian', 'litvanski', $Text );
		$Text = str_Replace ( 'Portuguese', 'portugalski', $Text );
		$Text = str_Replace ( 'Ukrainian', 'ukrajinski', $Text );
		$Text = str_Replace ( 'Dutch', 'nizozemski', $Text );
		$Text = str_Replace ( 'Danish', 'danski', $Text );
		$Text = str_Replace ( 'Bulgarian', 'bolgarski', $Text );
		$Text = str_Replace ( 'Persian', 'perzijski', $Text );
		$Text = str_Replace ( 'Catalan', 'katalonski', $Text );
		$Text = str_Replace ( 'Georgian', 'gruzijski', $Text );
		$Text = str_Replace ( 'Afrikaans', 'afriški', $Text );
		$Text = str_Replace ( 'Hawaiian', 'havajski', $Text );
		$Text = str_Replace ( 'Navajo', 'navajščina', $Text );
		$Text = str_Replace ( 'Chechen', 'čečenski', $Text );
		$Text = str_Replace ( 'Icelandic', 'islandski', $Text );
		$Text = str_Replace ( 'Khmer', 'kmerski', $Text );
		$Text = str_Replace ( 'Tibetan', 'tibetanski', $Text );
		$Text = str_Replace ( 'Berber languages', 'berberski', $Text );
		$Text = str_Replace ( 'Aymara', 'ajmarski', $Text );
		$Text = str_Replace ( 'Albanian', 'albanski', $Text );
		$Text = str_Replace ( 'Aramaic', 'aramejski', $Text );
		$Text = str_Replace ( 'Armenian', 'armenski', $Text );
		$Text = str_Replace ( 'Azerbaijani', 'azerbajdžanski', $Text );
		$Text = str_Replace ( 'Basque', 'baskovski', $Text );
		$Text = str_Replace ( 'Belarusian', 'beloruski', $Text );
		$Text = str_Replace ( 'Bengali', 'bengalski', $Text );
		$Text = str_Replace ( 'Yiddish', 'jidijski', $Text );
		$Text = str_Replace ( 'Urdu', 'urdujski', $Text );
		$Text = str_Replace ( 'Dari', 'darijski', $Text );
		$Text = str_Replace ( 'Amharic', 'amharski', $Text );
		$Text = str_Replace ( 'Esperanto', 'esperanto', $Text );
		$Text = str_Replace ( 'Marathi', 'maratski', $Text );
		$Text = str_Replace ( 'Gujarati', 'gudžarski', $Text );
		$Text = str_Replace ( 'Panjabi', 'pandžabski', $Text );
		$Text = str_Replace ( 'Sign Language', 'znakovni jezik', $Text );
		$Text = str_Replace ( 'American Sign Language', 'ameriški znakovni jezik', $Text );
		$Text = str_Replace ( 'Japanese Sign Language', 'japonski znakovni jezik', $Text );
		$Text = str_Replace ( 'Australian Sign Language', 'avstralski znakovni znaki', $Text );
		$Text = str_Replace ( 'Brazilian Sign Language', 'brazilski znakovni znaki', $Text );
		$Text = str_Replace ( 'French Sign Language', 'francoski znakovni znaki', $Text );
		$Text = str_Replace ( 'German Sign Language', 'nemški znakovni znaki', $Text );
		$Text = str_Replace ( 'Icelandic Sign Language', 'islandski znakovni znaki', $Text );
		$Text = str_Replace ( 'Japanese Sign Language', 'japonski znakovni znaki', $Text );
		$Text = str_Replace ( 'Korean Sign Language', 'korejski znakovni znaki', $Text );
		$Text = str_Replace ( 'Russian Sign Language', 'ruski znakovni znaki', $Text );
		$Text = str_Replace ( 'British Sign Language', 'angleški znakovni znaki', $Text );
		$Text = str_Replace ( 'Spanish Sign Language', 'španski znakovni znaki', $Text );
		$Text = str_Replace ( 'Sign Languages', 'znakovni znaki', $Text );		
		
		return $Text;		
	}	
	
	public static function TranslateMovieWriter ( $Text )
	{
		$Text = str_Replace ( '(screenplay)', '(scenarij)', $Text );	
		$Text = str_Replace ( '(story)', '(zgodba)', $Text );
		$Text = str_Replace ( '(characters)', '(liki)', $Text );
		$Text = str_Replace ( '(book)', '(knjiga)', $Text );
		$Text = str_Replace ( '(novel)', '(novela)', $Text );
		$Text = str_Replace ( '(based on a story by)', '(na podlagi zgodbe tega avtorja)', $Text );
		$Text = str_Replace ( '(teleplay)', '(tv priredba)', $Text );
		
		return $Text;		
	}		
	
	public static function MakeUrlFromString ($text)
	{
		// http://stackoverflow.com/questions/2955251/php-function-to-make-slug-url-string
		
		// replace non letter or digits by -
		$text = preg_replace('~[^\pL\d]+~u', '-', $text);
		
		// transliterate
		$text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

		// remove unwanted characters
		$text = preg_replace('~[^-\w]+~', '', $text);
		
		// trim
		$text = trim($text, '-');

		// remove duplicate -
		$text = preg_replace('~-+~', '-', $text);

		// lowercase
		$text = strtolower($text);

		if (empty($text)) {
			return 'n-a';
		}

		return $text;
		
	}	
}

?>