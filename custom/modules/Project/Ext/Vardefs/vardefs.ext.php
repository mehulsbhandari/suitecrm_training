<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2025-10-30 12:38:31
$dictionary["Project"]["fields"]["project_aos_contracts_1"] = array (
  'name' => 'project_aos_contracts_1',
  'type' => 'link',
  'relationship' => 'project_aos_contracts_1',
  'source' => 'non-db',
  'module' => 'AOS_Contracts',
  'bean_name' => 'AOS_Contracts',
  'side' => 'right',
  'vname' => 'LBL_PROJECT_AOS_CONTRACTS_1_FROM_AOS_CONTRACTS_TITLE',
);


// created: 2025-10-30 13:04:33
$dictionary["Project"]["fields"]["project_aos_contracts_2"] = array (
  'name' => 'project_aos_contracts_2',
  'type' => 'link',
  'relationship' => 'project_aos_contracts_2',
  'source' => 'non-db',
  'module' => 'AOS_Contracts',
  'bean_name' => 'AOS_Contracts',
  'side' => 'right',
  'vname' => 'LBL_PROJECT_AOS_CONTRACTS_2_FROM_AOS_CONTRACTS_TITLE',
);


// created: 2025-10-30 12:54:24
$dictionary["Project"]["fields"]["project_fp_event_locations_1"] = array (
  'name' => 'project_fp_event_locations_1',
  'type' => 'link',
  'relationship' => 'project_fp_event_locations_1',
  'source' => 'non-db',
  'module' => 'FP_Event_Locations',
  'bean_name' => 'FP_Event_Locations',
  'vname' => 'LBL_PROJECT_FP_EVENT_LOCATIONS_1_FROM_FP_EVENT_LOCATIONS_TITLE',
);


// created: 2025-10-30 12:11:35
$dictionary["Project"]["fields"]["project_leads_1"] = array (
  'name' => 'project_leads_1',
  'type' => 'link',
  'relationship' => 'project_leads_1',
  'source' => 'non-db',
  'module' => 'Leads',
  'bean_name' => 'Lead',
  'vname' => 'LBL_PROJECT_LEADS_1_FROM_LEADS_TITLE',
  'id_name' => 'project_leads_1leads_idb',
);
$dictionary["Project"]["fields"]["project_leads_1_name"] = array (
  'name' => 'project_leads_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PROJECT_LEADS_1_FROM_LEADS_TITLE',
  'save' => true,
  'id_name' => 'project_leads_1leads_idb',
  'link' => 'project_leads_1',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["Project"]["fields"]["project_leads_1leads_idb"] = array (
  'name' => 'project_leads_1leads_idb',
  'type' => 'link',
  'relationship' => 'project_leads_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'left',
  'vname' => 'LBL_PROJECT_LEADS_1_FROM_LEADS_TITLE',
);


 // created: 2025-10-24 12:08:07
$dictionary['Project']['fields']['jjwg_maps_address_c']['inline_edit']=1;

 

 // created: 2025-10-24 12:08:07
$dictionary['Project']['fields']['jjwg_maps_geocode_status_c']['inline_edit']=1;

 

 // created: 2025-10-24 12:08:07
$dictionary['Project']['fields']['jjwg_maps_lat_c']['inline_edit']=1;

 

 // created: 2025-10-24 12:08:07
$dictionary['Project']['fields']['jjwg_maps_lng_c']['inline_edit']=1;

 
?>