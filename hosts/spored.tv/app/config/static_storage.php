<?php

$config = Array ();

$config['FailureMailerFrom'] = 'remote-storage@spored.tv';
$config['FailureMailerSubject'] = 'spored.tv static storage failure';
$config['FailureMailerRecipients'] = Array ( 'error@popcom.si' );
$config['CriticalFailureMailerRecipients'] = Array ( 'error@popcom.si', 'notifications@siel.si' );

$config['SshCommand'] = '/usr/bin/ssh';
$config['ScpCommand'] = '/usr/bin/scp';
$config['RemotePath'] = '/storage/spored.tv/';

$config['Servers'] = Array (
	'sfs2' => Array (
		'auth' => 'xfer@sfs2',
		'path' => $config['RemotePath']
	)
);

$config['FileMap'] = Array ();
$config['Master'] = Array ();

$config['FileMap']['none'] = Array (
	Array ( 'type' => 'scp', 'server' => $config['Servers']['sfs2'] )
);
$config['Master']['none'] = 0;

?>