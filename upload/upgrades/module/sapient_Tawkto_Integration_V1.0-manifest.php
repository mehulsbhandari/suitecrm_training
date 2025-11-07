<?php

$manifest = array(
    'acceptable_sugar_versions' =>  array(
        'regex_matches' => array(
            '.*',
        ),
    ),
    'acceptable_sugar_flavors' => array(
        'CE',
        'PRO',
        'ENT',
        'CORP',
        'ULT',
    ),
    'readme' => '',
    'key' => 'sapient_Tawkto',
    'author' => 'Sapient Softwares',
    'description' => 'Capture, manage, and track customer and tickets effortlessly, ensuring a frictionless customer experience.',
    'icon' => '',
    'is_uninstallable' => true,
    'name' => 'sapient_Tawkto',
    'published_date' => '2025/09/09',
    'type' => 'module',
    'version' => '1.0',
);
$installdefs = array(
    'id' => 'sapient_Tawkto',
    'beans' =>
    array(
        array(
            'module' => 'sapient_Tawkto',
            'class' => 'sapient_Tawkto',
            'path' => 'modules/sapient_Tawkto/sapient_Tawkto.php',
            'tab' => false,
        ),
    ),
    'copy' =>
    array(
        array(
            'from' => '<basepath>/modules/sapient_Tawkto',
            'to' => 'modules/sapient_Tawkto',
        ),
    ),
    'entrypoints' => array(
        array(
            'from' => '<basepath>/custom/Extension/application/Ext/EntryPointRegistry/sapient_EPR_Tawkto.php'
        )
    ),
    'language' =>
    array(
        array(
            'from' => '<basepath>/custom/Extension/modules/Administration/Ext/Language/en_us.sapient_Tawkto_Language.php',
            'to_module' => 'Administration',
            'language' => 'en_us'
        ),
        array(
            'from' => '<basepath>/custom/Extension/modules/Contacts/Ext/Language/en_us.sapient_tawkto.php',
            'to_module' => 'Contacts',
            'language' => 'en_us'
        ),
    ),
    'administration' =>
    array(
        array(
            'from' => '<basepath>/custom/Extension/modules/Administration/Ext/Administration/sapient_Tawkto_Admin.php',
            'to' => 'custom/Extension/modules/Administration/Ext/Administration/sapient_Tawkto_Admin.php',
        ),
    ),
    'action_view_map' =>
    array(
        array(
            'from' => '<basepath>/custom/Extension/modules/sapient_Tawkto/Ext/ActionViewMap/sapient_Tawkto_ActionViewMap.php',
            'to_module' => 'sapient_Tawkto',
        ),
    ),
    'vardefs' => array(
        array(
            'from' => '<basepath>/custom/Extension/modules/Contacts/Ext/Vardefs/ss_sapient_tawkto_fields.php',
            'to_module' => 'Contacts',
        )
    ),
    'post_install' => array(
        0 => '<basepath>/scripts/post_install.php'
    ),
);
