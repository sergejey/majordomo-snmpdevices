<?php

$dictionary = array(
	'SNMP_READ_COMMUNITY' => 'Сообщество для чтения',
	'SNMP_WRITE_COMMUNITY' => 'Сообщество для записи',
	'SNMP_TYPE_INTEGER' => 'Целое',
	'SNMP_TYPE_UINT' => 'Целое без знака',
	'SNMP_TYPE_STRING' => 'Строка',
	'SNMP_TYPE_COUNTER' => 'Счётчик',
	'SNMP_NO_DEVICES' => 'Устройства не добавлены.',
	'SNMP_COPY_SUFFIX' => 'копия',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
