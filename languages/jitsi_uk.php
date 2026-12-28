<?php

$dictionary = array(
	'JITSI_ROOM' => 'Кімната:',
	'JITSI_CALL' => 'Подзвонити',
	'JITSI_JOIN' => 'Приєднатися',
	'JITSI_WATCH' => 'Дивитися',
	'JITSI_HANG' => 'Завершити',
	'JITSI_JOIN_ROOM' => 'УВІЙТИ В КІМНАТУ',
	'JITSI_ALL' => 'ВСІМ',
	'JITSI_WEB' => 'Веб:',
	'JITSI_COPY' => 'Копіювати',
	'JITSI_URL_COPIED' => 'URL скопійовано до буфера обміну.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
