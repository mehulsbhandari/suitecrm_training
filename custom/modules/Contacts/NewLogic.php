<?php

class ContactClass
{
    function ContactMethod($bean, $event, $arguments)
    {    
        global $db;
        $GLOBALS['log']->fatal("Calling - Contact After Save");
        $GLOBALS['log']->fatal("COntact ID". $bean->last_name);

        $bean->first_name = 'BBB';

        if($bean->lead_source == ""){
            $db->query("Update contacts set lead_source='New' where id='".$bean->id."'");
        }

    }
}