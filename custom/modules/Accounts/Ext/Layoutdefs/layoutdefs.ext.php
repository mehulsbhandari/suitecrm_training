<?php 
 //WARNING: The contents of this file are auto-generated


 // created: 2025-10-31 12:21:51
$layout_defs["Accounts"]["subpanel_setup"]['rd_vendors_accounts'] = array (
  'order' => 100,
  'module' => 'RD_Vendors',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_RD_VENDORS_ACCOUNTS_FROM_RD_VENDORS_TITLE',
  'get_subpanel_data' => 'rd_vendors_accounts',
  'top_buttons' => 
  array (
    0 => 
    array (
      'widget_class' => 'SubPanelTopButtonQuickCreate',
    ),
    1 => 
    array (
      'widget_class' => 'SubPanelTopSelectButton',
      'mode' => 'MultiSelect',
    ),
  ),
);


//auto-generated file DO NOT EDIT
$layout_defs['Accounts']['subpanel_setup']['campaigns']['override_subpanel_name'] = 'Account_subpanel_campaigns';


//auto-generated file DO NOT EDIT
$layout_defs['Accounts']['subpanel_setup']['documents']['override_subpanel_name'] = 'Account_subpanel_documents';

?>