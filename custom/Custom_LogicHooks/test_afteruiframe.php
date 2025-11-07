<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class test_aui_hooks_class
{
    function test_aui_hooks_method($event, $arguments)
    {

        if ($_REQUEST['module'] == "Contacts" || $_REQUEST['module'] == "Leads") {
            $GLOBALS['log']->fatal("IN IF");
            echo '<script src="custom/JS/test_auf.js" type="text/javascript"></script>';
        }

    }
}