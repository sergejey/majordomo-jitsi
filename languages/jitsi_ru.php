<?php

$dictionary = array(
	'JITSI_ROOM' => 'Комната:',
	'JITSI_CALL' => 'Позвонить',
	'JITSI_JOIN' => 'Присоединиться',
	'JITSI_WATCH' => 'Смотреть',
	'JITSI_HANG' => 'Завершить',
	'JITSI_JOIN_ROOM' => 'ВОЙТИ В КОМНАТУ',
	'JITSI_ALL' => 'ВСЕМ',
	'JITSI_WEB' => 'Веб:',
	'JITSI_COPY' => 'Копировать',
	'JITSI_URL_COPIED' => 'URL скопирован в буфер обмена.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
