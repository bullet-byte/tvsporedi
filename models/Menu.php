<?php

class Menu_Model extends Model
{
	public function GetLeftMenu ()
	{
		$categories = $this->cache->Get ( 'left_menu' );

		//$categories = null; //uncomment this to clear cache, then comment it again

		if ( $categories === null )
		{
			$categories = $this->db->GetRows ( '
				SELECT
					sc.id,
					sc.title
				FROM
					stations_categories sc
				ORDER BY
					sc.ord ASC
			' );

			$categoriesCount = Count ( $categories );
			for ( $i = 0; $i < $categoriesCount; $i++ )
			{
				$categories[$i]['stations'] = $this->db->GetRows ( '
					SELECT
						s.id,
						s.has_logo,
						s.title,
						s.fullname,
						s.url_title
					FROM
						stations s
					WHERE
						s.stations_categories_id = ?
					ORDER BY
						s.ord ASC
					',
					Array ( 'i', $categories[$i]['id'] )
				 );
				
			}

			$this->cache->Set ( 'left_menu', $categories );
		}

		return $categories;
	}
}

?>