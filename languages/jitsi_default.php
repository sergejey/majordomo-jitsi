<?php

$dictionary = array(
	'JITSI_ROOM' => 'Room:',
	'JITSI_CALL' => 'Call',
	'JITSI_JOIN' => 'Join',
	'JITSI_WATCH' => 'Watch',
	'JITSI_HANG' => 'Hang',
	'JITSI_JOIN_ROOM' => 'JOIN ROOM',
	'JITSI_ALL' => 'ALL',
	'JITSI_WEB' => 'Web:',
	'JITSI_COPY' => 'Copy',
	'JITSI_URL_COPIED' => 'URL copied to clipboard.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
