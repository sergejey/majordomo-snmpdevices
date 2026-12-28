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
	'SNMP_UPLOAD_OID_LIB' => 'Загрузить файл oid-lib',
	'SNMP_SCAN' => 'Сканировать',
	'SNMP_SCRIPT_ID' => 'ID скрипта',
	'SNMP_LOG_CYCLE_START' => 'запущен',
	'SNMP_LOG_CYCLE_CLOSED' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
