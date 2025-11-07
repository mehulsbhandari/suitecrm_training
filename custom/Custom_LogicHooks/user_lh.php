<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class user_lh_class
{
    function user_lh_method($event, $arguments)
    {
        global $current_user;

        // echo "<pre>";
        // print_r($current_user);

        // die;

        $GLOBALS['log']->fatal(" After Login -". " ID - ".$current_user->id. " Time- ".date('Y-m-d H:i:s'));

    }
}