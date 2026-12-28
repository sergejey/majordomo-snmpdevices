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
	'SNMP_UPLOAD_OID_LIB' => 'Upload oid-lib file',
	'SNMP_SCAN' => 'Scan',
	'SNMP_SCRIPT_ID' => 'Script ID',
	'SNMP_LOG_CYCLE_START' => 'running',
	'SNMP_LOG_CYCLE_CLOSED' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
