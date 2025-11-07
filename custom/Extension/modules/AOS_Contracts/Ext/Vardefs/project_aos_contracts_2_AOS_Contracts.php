<?php
// created: 2025-10-30 13:04:33
$dictionary["AOS_Contracts"]["fields"]["project_aos_contracts_2"] = array (
  'name' => 'project_aos_contracts_2',
  'type' => 'link',
  'relationship' => 'project_aos_contracts_2',
  'source' => 'non-db',
  'module' => 'Project',
  'bean_name' => 'Project',
  'vname' => 'LBL_PROJECT_AOS_CONTRACTS_2_FROM_PROJECT_TITLE',
  'id_name' => 'project_aos_contracts_2project_ida',
);
$dictionary["AOS_Contracts"]["fields"]["project_aos_contracts_2_name"] = array (
  'name' => 'project_aos_contracts_2_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PROJECT_AOS_CONTRACTS_2_FROM_PROJECT_TITLE',
  'save' => true,
  'id_name' => 'project_aos_contracts_2project_ida',
  'link' => 'project_aos_contracts_2',
  'table' => 'project',
  'module' => 'Project',
  'rname' => 'name',
);
$dictionary["AOS_Contracts"]["fields"]["project_aos_contracts_2project_ida"] = array (
  'name' => 'project_aos_contracts_2project_ida',
  'type' => 'link',
  'relationship' => 'project_aos_contracts_2',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_PROJECT_AOS_CONTRACTS_2_FROM_AOS_CONTRACTS_TITLE',
);
