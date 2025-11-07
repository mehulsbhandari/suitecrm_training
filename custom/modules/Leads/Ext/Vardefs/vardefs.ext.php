<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2025-10-30 12:11:35
$dictionary["Lead"]["fields"]["project_leads_1"] = array (
  'name' => 'project_leads_1',
  'type' => 'link',
  'relationship' => 'project_leads_1',
  'source' => 'non-db',
  'module' => 'Project',
  'bean_name' => 'Project',
  'vname' => 'LBL_PROJECT_LEADS_1_FROM_PROJECT_TITLE',
  'id_name' => 'project_leads_1project_ida',
);
$dictionary["Lead"]["fields"]["project_leads_1_name"] = array (
  'name' => 'project_leads_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PROJECT_LEADS_1_FROM_PROJECT_TITLE',
  'save' => true,
  'id_name' => 'project_leads_1project_ida',
  'link' => 'project_leads_1',
  'table' => 'project',
  'module' => 'Project',
  'rname' => 'name',
);
$dictionary["Lead"]["fields"]["project_leads_1project_ida"] = array (
  'name' => 'project_leads_1project_ida',
  'type' => 'link',
  'relationship' => 'project_leads_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'left',
  'vname' => 'LBL_PROJECT_LEADS_1_FROM_PROJECT_TITLE',
);


 // created: 2025-10-24 12:08:06
$dictionary['Lead']['fields']['jjwg_maps_address_c']['inline_edit']=1;

 

 // created: 2025-10-24 12:08:06
$dictionary['Lead']['fields']['jjwg_maps_geocode_status_c']['inline_edit']=1;

 

 // created: 2025-10-24 12:08:06
$dictionary['Lead']['fields']['jjwg_maps_lat_c']['inline_edit']=1;

 

 // created: 2025-10-24 12:08:06
$dictionary['Lead']['fields']['jjwg_maps_lng_c']['inline_edit']=1;

 

 // created: 2025-10-29 12:14:56
$dictionary['Lead']['fields']['lead_source']['name']='lead_source';
$dictionary['Lead']['fields']['lead_source']['audited']=true;
$dictionary['Lead']['fields']['lead_source']['inline_edit']=true;
$dictionary['Lead']['fields']['lead_source']['options']='lead_source_dom';
$dictionary['Lead']['fields']['lead_source']['comments']='Lead source (ex: Web, print)';
$dictionary['Lead']['fields']['lead_source']['merge_filter']='disabled';
$dictionary['Lead']['fields']['lead_source']['unified_search']=true;

 
?>