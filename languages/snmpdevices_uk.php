<?php

$dictionary = array(
	'SNMP_READ_COMMUNITY' => 'Спільнота для читання',
	'SNMP_WRITE_COMMUNITY' => 'Спільнота для запису',
	'SNMP_TYPE_INTEGER' => 'Ціле',
	'SNMP_TYPE_UINT' => 'Ціле без знака',
	'SNMP_TYPE_STRING' => 'Рядок',
	'SNMP_TYPE_COUNTER' => 'Лічильник',
	'SNMP_NO_DEVICES' => 'Пристрої не додано.',
	'SNMP_COPY_SUFFIX' => 'копія',
	'SNMP_UPLOAD_OID_LIB' => 'Завантажити файл oid-lib',
	'SNMP_SCAN' => 'Сканувати',
	'SNMP_SCRIPT_ID' => 'ID скрипту',
	'SNMP_LOG_CYCLE_START' => 'запущено',
	'SNMP_LOG_CYCLE_CLOSED' => 'Неочікуване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
