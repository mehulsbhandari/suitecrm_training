<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

require_once('include/MVC/View/SugarView.php');
require_once('modules/sapient_Tawkto/license/sapient_Tawkto_OutfittersLicense.php');

class Viewsapient_tawkto_settings extends SugarView
{
    public function preDisplay()
    {
        global $current_user;

        if (!is_admin($current_user)) {
            sugar_die("Unauthorized access to administration.");
        }

        $validate_license = sapient_Tawkto_OutfittersLicense::isValid('sapient_Tawkto');
        if ($validate_license !== true) {
            if (is_admin($current_user)) {
                SugarApplication::appendErrorMessage("sapient_Tawkto is no longer active due to the following reason: $validate_license");
                SugarApplication::redirect('index.php?module=sapient_Tawkto&action=license');
            }
        }
    }

    public function display()
    {
        global $sugar_config, $currentModule;
        $administration = BeanFactory::newBean('Administration');
        if (isset($_POST['sapient_tawkto_setting_save']) && $_REQUEST['sapient_tawkto_setting_save'] == 'Save') {
            $administration->saveSetting('sapient_Tawkto', 'selected_status', trim($_POST['selected_status']));
            $administration->saveSetting('sapient_Tawkto', 'selected_user', trim($_POST['selected_user']));
        }
        $retrieveSettings = $administration->retrieveSettings('sapient_Tawkto');
        $users = get_select_options_with_id(get_user_array(false), $retrieveSettings->settings['sapient_Tawkto_selected_user']);
        $this->ss->assign("sapient_Tawkto_selected_user", $users);
        $this->ss->assign("sapient_Tawkto_selected_status", $retrieveSettings->settings['sapient_Tawkto_selected_status']);
        $this->ss->display('modules/' . $currentModule . '/license/tpls/sapient_tawkto_settings.tpl');
    }
}
