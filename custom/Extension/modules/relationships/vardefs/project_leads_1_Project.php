<?php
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
