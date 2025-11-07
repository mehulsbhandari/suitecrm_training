<?php 
 //WARNING: The contents of this file are auto-generated



$hook_version = 1;
$hook_array = Array();

$hook_array['after_save'] = Array();
$hook_array['after_save'][] = Array( 77, 'My New Logic Hooks', 'custom/modules/Contacts/NewLogic.php', 'ContactClass', 'ContactMethod');


$hook_array['before_save'] = Array(); 
$hook_array['before_save'][] = Array(7, 'Before save check', 'custom/modules/Contacts/check_before_save.php', 'check_before_save_class', 'check_before_save_method');

?>