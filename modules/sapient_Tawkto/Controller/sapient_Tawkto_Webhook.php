<?php

require_once('modules/sapient_Tawkto/license/sapient_Tawkto_OutfittersLicense.php');
require_once("modules/sapient_Tawkto/Controller/sapient_Tawkto_Controller.php");
$administration = BeanFactory::newBean('Administration');
$retrieveSettings = $administration->retrieveSettings('sapient_Tawkto');

$tawktoJson = file_get_contents('php://input');
$validate_license = sapient_Tawkto_OutfittersLicense::isValid('sapient_Tawkto');
if ($validate_license === true) {
    try {
        $Status = $retrieveSettings->settings['sapient_Tawkto_selected_status'];
        if ($Status == "enable") {
            sapient_Tawkto_Controller::getJsonData($tawktoJson);
        } else {
            $GLOBALS['log']->fatal("Sapient Softwares - Tawkto Integration - Please Enable Integration from Admin Panel.");
        }
    } catch (Exception $ex) {
        $GLOBALS['log']->fatal("Sapient Softwares - Tawkto Integration > " . $ex->getMessage());
    } catch (Throwable $ex) {
        $GLOBALS['log']->fatal("Sapient Softwares - Tawkto Integration > " . $ex->getMessage());
    }
} else {
    $GLOBALS['log']->fatal("Sapient Softwares - Tawkto Integration is no longer active. Please renew your subscription or check your license configuration.");
}
