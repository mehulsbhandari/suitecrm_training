<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class Viewmysettings extends SugarView
{
    public function preDisplay()
    {
        $GLOBALS['log']->fatal("Pre - My settings");
    }

    public function display()
    {
        global $sugar_config, $currentModule;
        $GLOBALS['log']->fatal("Disp - My settings");
        
        $GLOBALS['log']->fatal(print_r($_REQUEST,true));
        $GLOBALS['log']->fatal("[".$_REQUEST['submitbutton']."]");
        
        $administration = BeanFactory::newBean('Administration');

        if(trim($_REQUEST['submitbutton']) == 'Submit'){
             $administration->saveSetting('mysettings', 'username', trim($_POST['username']));
             $administration->saveSetting('mysettings', 'password', trim($_POST['password']));
             $administration->saveSetting('mysettings', 'email', trim($_POST['email']));
             $administration->saveSetting('mysettings', 'message', trim($_POST['message']));
        }
        
        $retrieveSettings = $administration->retrieveSettings('mysettings');
        $GLOBALS['log']->fatal($retrieveSettings->settings['mysettings_username']);

        
        $this->ss->assign("username", $retrieveSettings->settings['mysettings_username']);
        $this->ss->assign("password", $retrieveSettings->settings['mysettings_password']);
        $this->ss->assign("email", $retrieveSettings->settings['mysettings_email']);
        $this->ss->assign("message", $retrieveSettings->settings['mysettings_message']);
        $this->ss->display('custom/modules/' . $currentModule . '/tpls/mysettings.tpl');
    }

}