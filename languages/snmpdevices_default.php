<?php

$dictionary = array(
	'SNMP_READ_COMMUNITY' => 'Read Community',
	'SNMP_WRITE_COMMUNITY' => 'Write Community',
	'SNMP_TYPE_INTEGER' => 'Integer',
	'SNMP_TYPE_UINT' => 'Integer (unsigned)',
	'SNMP_TYPE_STRING' => 'String',
	'SNMP_TYPE_COUNTER' => 'Counter',
	'SNMP_NO_DEVICES' => 'No devices added.',
	'SNMP_COPY_SUFFIX' => 'copy',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
