<?php

class RemoteStorage
{
	const COPY_TO_ALL = true;
	const COPY_TO_MASTER = false;

	const ERROR_NORMAL = 0;
	const ERROR_CRITICAL = 1;

	protected $config = Array ();

	/*
		TODO: this should really be done in a different way, as it's just kinda retarded right now
	*/
	protected function __construct ( $ConfigName, $RealConfigValues = null )
	{
		if ( $RealConfigValues === null )
			$this->config = Config::Get ( $ConfigName );
		else
			$this->config = $RealConfigValues;
	}

	protected static $instances = Array ();
	public static function GetInstance ( $ConfigName, $RealConfigValues = null )
	{
		if ( IsSet ( self::$instances[$ConfigName] ) === false )
			self::$instances[$ConfigName] = new RemoteStorage ( $ConfigName, $RealConfigValues );

		return self::$instances[$ConfigName];
	}

	/*
		Creates a new directory on all remote servers.
		returns: boolean - true on success, false on failure
		parameters:
			- $FileMapNum : usually last number of use ID, remote storage servers are determined based on this
			- $DirectoryName : directory to create
			- $IsCritical : if this operation fails, is it a critical one?
	*/
	public function CreateDirectory ( $FileMapNum, $DirectoryName, $IsCritical = self::ERROR_CRITICAL )
	{
		$errors = Array ();
		$output = Array ();
		foreach ( $this->config['FileMap'][$FileMapNum] as $key => $server )
		{
			if ( $server['type'] === 'local' )
				MkDir ( $server['path'] . $DirectoryName, 0777, true );
			else
			{
				// /usr/sbin/ssh xfer@sfs2 'mkdir -p /new/path' && /usr/sbin/ssh xfer@sfs2 'chmod 0777 /new/path'
				$execCommand = $this->config['SshCommand'] . ' ';
				$execCommand .= $server['server']['auth'] . ' ';
				$execCommand .= '\'mkdir -p ' . $server['server']['path'] . $this->escapeFileName ( $DirectoryName ) . ' 2>&1\'';

				$exitCode = null;
				Exec ( $execCommand, $output, $exitCode );

				if ( $exitCode !== 0 )
					$errors[] = $execCommand;
			}
		}

		if ( Count ( $errors ) === 0 )
			return true;
		else
		{
			$this->sendFailureEmail ( $errors, $output, $IsCritical );
			return false;
		}
	}

	/*
		Copies a local file to a remote storage
		returns: boolean/array - true on success, array with failed exec commands on failure
		parameters:
			- $FileMapNum : usually last number of use ID, remote storage servers are determined based on this
			- $LocalFilePath : file path and name of the local file to copy
			- $RemoteFilePath : file path and name of the destination on remote storage
			- $IsCritical : if this operation fails, is it a critical one?
	*/
	public function CopyFromLocal ( $FileMapNum, $LocalFilePath, $RemoteFilePath, $CopyToAllServers = self::COPY_TO_MASTER, $IsCritical = self::ERROR_CRITICAL )
	{
		///usr/bin/scp /local/source/file.ext xfer@sfs2:/remote/destination/file.ext
		$remoteServers = Array ();
		if ( $CopyToAllServers === self::COPY_TO_ALL )
			$remoteServers = $this->config['FileMap'][$FileMapNum];
		else
			$remoteServers[] = self::getMasterServer ( $FileMapNum );

		$errors = Array ();
		$output = Array ();
		foreach ( $remoteServers as $key => $server )
		{
			if ( $server['type'] === 'local' )
				Copy ( $LocalFilePath, $server['path'] . $RemoteFilePath );
			else
			{
				// /usr/bin/scp /local/source/file.ext xfer@sfs2:/remote/destination/file.ext
				$execCommand = $this->config['ScpCommand'] . ' ';
				$execCommand .= $this->escapeFileName ( $LocalFilePath ) . ' ';
				$execCommand .= $server['server']['auth'] . ':\'' . $server['server']['path'] . $this->escapeFileName ( $RemoteFilePath ) . '\' 2>&1';

				$exitCode = null;
				Exec ( $execCommand, $output, $exitCode );

				if ( $exitCode !== 0 )
					$errors[] = $execCommand;
			}
		}

		if ( Count ( $errors ) === 0 )
			return true;
		else
		{
			$this->sendFailureEmail ( $errors, $output, $IsCritical );
			return false;
		}
	}

	/*
		Copies a remote file to local file system. This method uses the master remote storage server.
		returns: boolean - true on success, false on failure
		parameters:
			- $FileMapNum : usually last number of use ID, remote storage servers are determined based on this
			- $RemoteFilePath : file path and name of the file to copy on remote storage
			- $LocalFilePath : file path and name of the local file to be copied to
			- $IsCritical : if this operation fails, is it a critical one?
	*/
	public function CopyToLocal ( $FileMapNum, $RemoteFilePath, $LocalFilePath, $IsCritical = self::ERROR_CRITICAL )
	{
		$remoteServer = self::getMasterServer ( $FileMapNum );
		if ( $remoteServer['type'] === 'local' )
		{
			Copy ( $remoteServer['path'] . $RemoteFilePath, $LocalFilePath );

			return true;
		}
		else
		{
			// /usr/bin/scp xfer@sfs2:/remote/source/file.ext /local/destination/file.ext
			$execCommand = $this->config['ScpCommand'] . ' ';
			$execCommand .= $remoteServer['server']['auth'] . ':\'' . $remoteServer['server']['path'] . $this->escapeFileName ( $RemoteFilePath ) . '\' ';
			$execCommand .= $this->escapeFileName ( $LocalFilePath ) . ' 2>&1';

			$exitCode = null;
			$output = Array ();
			Exec ( $execCommand, $output, $exitCode );

			if ( $exitCode === 0 )
				return true;
			else
			{
				$this->sendFailureEmail ( Array ( $execCommand ), $output, $IsCritical );
				return false;
			}
		}
	}

	/*
		Deletes a file on remote storage.
		returns: boolean - true on success, false on failure
		parameters:
			- $FileMapNum : usually last number of use ID, remote storage servers are determined based on this
			- $RemoteFilePath : file path and name of the file to delete on remote storage
			- $DeleteOnAllServers : delete file on all servers or just on master server
			- $IsCritical : if this operation fails, is it a critical one?
	*/
	public function Delete ( $FileMapNum, $RemoteFilePath, $DeleteOnAllServers = self::COPY_TO_MASTER, $IsCritical = self::ERROR_NORMAL )
	{
		$remoteServers = Array ();
		if ( $DeleteOnAllServers === self::COPY_TO_ALL )
			$remoteServers = $this->config['FileMap'][$FileMapNum];
		else
			$remoteServers[] = self::getMasterServer ( $FileMapNum );

		$errors = Array ();
		$output = Array ();
		foreach ( $remoteServers as $key => $server )
		{
			if ( $server['type'] === 'local' )
				UnLink ( $server['path'] . $RemoteFilePath );
			else
			{
				// /usr/sbin/ssh xfer@sfs2 'unlink /remote/file.ext'
				$execCommand = $this->config['SshCommand'] . ' ';
				$execCommand .= $server['server']['auth'] . ' ';
				$execCommand .= '\'unlink ' . $server['server']['path'] . $this->escapeFileName ( $RemoteFilePath ) . ' 2>&1\'';

				$exitCode = null;
				$output = Array ();
				Exec ( $execCommand, $output, $exitCode );

				if ( $exitCode !== 0 )
				{
					$this->sendFailureEmail ( Array ( $execCommand ), $output, $IsCritical );
					return false;
				}
			}
		}

		return true;
	}

	/*
		Removes a directory on master remote server servers.
		returns: boolean - true on success, false on failure
		parameters:
			- $FileMapNum : usually last number of use ID, remote storage servers are determined based on this
			- $DirectoryToDelete : directory to delete
			- $IsCritical : if this operation fails, is it a critical one?
	*/
	public function DeleteDirectory ( $FileMapNum, $DirectoryToDelete, $IsCritical = self::ERROR_NORMAL )
	{
		$remoteServer = self::getMasterServer ( $FileMapNum );
		if ( $remoteServer['type'] === 'local' )
		{
			RmDir ( $remoteServer['path'] . $DirectoryToDelete );
			return true;
		}
		else
		{
			// /usr/sbin/ssh xfer@sfs2 'mkdir -p /new/path' && /usr/sbin/ssh xfer@sfs2 'chmod 0777 /new/path'
			$execCommand = $this->config['SshCommand'] . ' ';
			$execCommand .= $remoteServer['server']['auth'];
			$execCommand .= ' \'rmdir ' . $remoteServer['server']['path'] . $this->escapeFileName ( $DirectoryToDelete ) . ' 2>&1\'';

			$exitCode = null;
			$output = Array ();
			Exec ( $execCommand, $output, $exitCode );

			if ( $exitCode === 0 )
				return true;
			else
			{
				$this->sendFailureEmail ( Array ( $execCommand ), $output, $IsCritical );
				return false;
			}
		}
	}

	/*
		Copies a remote file to another location on the same remote server.
		returns: boolean - true on success, false on failure
		parameters:
			- $FileMapNum : usually last number of use ID, remote storage servers are determined based on this
			- $RemoteFilePath : file path and name of the file to copy on remote storage
			- $RemoteDestinationFilePath : file path and name of the destination on remote server,
			- $CopyOnAllServers - copy only on master or all servers (default on master)
			- $IsCritical : if this operation fails, is it a critical one?
	*/
	public function Copy ( $FileMapNum, $RemoteFilePath, $RemoteDestinationFilePath, $CopyOnAllServers = self::COPY_TO_MASTER, $IsCritical = self::ERROR_CRITICAL )
	{
		$remoteServers = Array ();
		if ( $CopyOnAllServers === self::COPY_TO_ALL )
			$remoteServers = $this->config['FileMap'][$FileMapNum];
		else
			$remoteServers[] = $this->getMasterServer ( $FileMapNum );

		$errors = Array ();
		$output = Array ();
		foreach ( $remoteServers as $key => $server )
		{
			if ( $server['type'] === 'local' )
				Copy ( $server['path'] . $RemoteFilePath, $server['path'] . $RemoteDestinationFilePath );
			else
			{
				// /usr/sbin/ssh xfer@sfs2 'cp /remote/file.ext /remote/file2.ext'
				$execCommand = $this->config['SshCommand'] . ' ';
				$execCommand .= $server['server']['auth'] . ' ';
				$execCommand .= '\'cp ' . $server['server']['path'] . $this->escapeFileName ( $RemoteFilePath ) . ' ' . $server['server']['path'] . $this->escapeFileName ( $RemoteDestinationFilePath ) . ' 2>&1\'';

				$exitCode = null;
				Exec ( $execCommand, $output, $exitCode );

				if ( $exitCode !== 0 )
					$errors[] = $execCommand;
			}
		}

		if ( Count ( $errors ) === 0 )
			return true;
		else
		{
			$this->sendFailureEmail ( $errors, $output, $IsCritical );
			return false;
		}
	}

	/*
		Moves a file on a remote server to another location on the same remote server.
		returns: boolean - true on success, false on failure
		parameters:
			- $FileMapNum : usually last number of use ID, remote storage servers are determined based on this
			- $RemoteOldFilePath : file path and name of the file to move on remote storage
			- $RemoteNewFilePath : file path and name of the destination on remote server,
			- $MoveOnAllServers : move files on all remote servers
			- $IsCritical : if this operation fails, is it a critical one?
	*/
	public function Move ( $FileMapNum, $RemoteOldFilePath, $RemoteNewFilePath, $MoveOnAllServers = self::COPY_TO_MASTER, $IsCritical = self::ERROR_CRITICAL )
	{
		$remoteServers = Array ();
		if ( $MoveOnAllServers === self::COPY_TO_ALL )
			$remoteServers = $this->config['FileMap'][$FileMapNum];
		else
			$remoteServers[] = self::getMasterServer ( $FileMapNum );

		$errors = Array ();
		$output = Array ();
		foreach ( $remoteServers as $key => $server )
		{
			if ( $server['type'] === 'local' )
				Rename ( $server['path'] . $RemoteOldFilePath, $server['path'] . $RemoteNewFilePath );
			else
			{
				// /usr/sbin/ssh xfer@sfs2 'rename /old/file.ext /new/file.ext'
				$execCommand = $this->config['SshCommand'] . ' ';
				$execCommand .= $server['server']['auth'];
				$execCommand .= ' \'mv ' . $server['server']['path'] . $this->escapeFileName ( $RemoteOldFilePath ) . ' ' . $server['server']['path'] . $this->escapeFileName ( $RemoteNewFilePath ) . ' 2>&1\'';

				$exitCode = null;
				$output = Array ();
				Exec ( $execCommand, $output, $exitCode );

				if ( $exitCode !== 0 )
				{
					$this->sendFailureEmail ( Array ( $execCommand ), $output, $IsCritical );
					return false;
				}
			}
		}

		return true;
	}

	/*
		Checks if file exists. This method uses the master server.
		returns: boolean - true if file exists, false if it doesn't
		parameters:
			- $FileMapNum : usually last number of use ID, remote storage servers are determined based on this
			- $FileName : file path and name of the file to check
			- $IsCritical : if this operation fails, is it a critical one?
	*/
	public function FileExists ( $FileMapNum, $FileName, $IsCritical = self::ERROR_NORMAL )
	{
		$remoteServer = self::getMasterServer ( $FileMapNum );
		if ( $remoteServer['type'] === 'local' )
			return File_Exists ( $remoteServer['path'] . $FileName );
		else
		{
			// /usr/sbin/ssh xfer@sfs2 '[ -f /path/file.ext ] && echo "true" || echo "false"'
			$execCommand = $this->config['SshCommand'] . ' ';
			$execCommand .= $remoteServer['server']['auth'];
			$execCommand .= ' \'[ -f ' . $remoteServer['server']['path'] . $this->escapeFileName ( $FileName ) . ' ] && echo "true" || echo "false" 2>&1\'';

			$exitCode = null;
			$output = Array ();
			Exec ( $execCommand, $output, $exitCode );

			if ( $exitCode === 0 )
			{
				if ( $output[0] === 'true' )
					return true;
				else
					return false;
			}
			else
			{
				$this->sendFailureEmail ( Array ( $execCommand ), $output, $IsCritical );
				return false;
			}
		}
	}

	/*
		Returns the master remote storage server data.
		returns: array
		parameters:
			- $FileMapNum : usually last number of use ID, remote storage servers are determined based on this
	*/
	protected function getMasterServer ( $FileMapNum )
	{
		$servers = $this->config['FileMap'][$FileMapNum];

		return $servers[$this->config['Master'][$FileMapNum]];
	}

	protected function escapeFileName ( $FileName )
	{
		$FileName = Str_Replace ( ' ', '\ ', $FileName );

		return $FileName;
	}

	protected function sendFailureEmail ( $Errors, $Out, $IsCritical )
	{
		$mail = new phpmailer_PhpMailer ();
		$mail->From = $this->config['FailureMailerFrom'];
		$mail->Sender = $this->config['FailureMailerFrom'];
		$mail->FromName = $this->config['FailureMailerFrom'];

		$recipients = Array ();
		if ( $IsCritical === self::ERROR_CRITICAL )
			$recipients = $this->config['CriticalFailureMailerRecipients'];
		else
			$recipients = $this->config['FailureMailerRecipients'];

		foreach ( $recipients as $k => $v )
			$mail->AddAddress ( $v );

		$body = Implode ( "\r\n", $Errors ) . "\r\n\r\n" . Implode ( "\r\n", $Out );

		$mail->Subject = $this->config['FailureMailerSubject'];
		$mail->CharSet = 'utf-8';
		$mail->Body = $body;
		$mail->IsHTML ( false );
		$mail->Send ();
	}
}

?>