<?php

class cron_DeleteOld_Controller extends Cli_Controller
{
	/*
		This method deletes records that more than 3 month old from the time_table table
	*/
	public function DefaultAction ()
	{
		$threeMonthsAgo = Time () -  60 * 60 * 24 * 30 * 3;

		$this->db->Query ( '
			DELETE FROM
				time_table
			WHERE
				time_table_timestamp <= ' . $threeMonthsAgo
		);
	}
}

?>