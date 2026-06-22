<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/userguide3/general/hooks.html
|
*/

$hook['pre_system'][] = [
	'class' => 'Session_context_hook',
	'function' => 'apply',
	'filename' => 'Session_context_hook.php',
	'filepath' => 'hooks',
	'params' => []
];
