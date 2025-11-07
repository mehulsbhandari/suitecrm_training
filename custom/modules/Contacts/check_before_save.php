<?php

class check_before_save_class
{
    function check_before_save_method($bean, $event, $arguments)
    {    
        $GLOBALS['log']->fatal("Before Save - ");


        // $GLOBALS['log']->fatal($bean->fetched_row,true);

        $GLOBALS['log']->fatal($bean->last_name ."<>" .$bean->fetched_row['last_name']);

        // $bean->first_name = 'CCCC';


        // if($bean->lead_source == "New"){
        // }
        
    }
}