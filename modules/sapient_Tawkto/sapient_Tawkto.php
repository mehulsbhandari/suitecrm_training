<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class sapient_Tawkto extends SugarBean
{
    var $module_dir = 'sapient_Tawkto';
    var $object_name = 'sapient_Tawkto';
    var $table_name = false;
    var $disable_var_defs = true;
    var $new_schema = true;
    var $disable_row_level_security = true;
    var $disable_custom_fields = true;
    var $relationship_fields = array();
    
    function bean_implements($interface){
        return false;
    }
    
    function __construct()
    {
        parent::__construct();
    }

    function save($check_notify = false) {
        return true;
    }

    function retrieve($id = -1, $encode = true, $deleted = true) {
        return null;
    }
}