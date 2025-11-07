<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2025-10-31 12:21:51
$dictionary["RD_Vendors"]["fields"]["rd_vendors_accounts"] = array (
  'name' => 'rd_vendors_accounts',
  'type' => 'link',
  'relationship' => 'rd_vendors_accounts',
  'source' => 'non-db',
  'module' => 'Accounts',
  'bean_name' => 'Account',
  'vname' => 'LBL_RD_VENDORS_ACCOUNTS_FROM_ACCOUNTS_TITLE',
  'id_name' => 'rd_vendors_accountsaccounts_ida',
);
$dictionary["RD_Vendors"]["fields"]["rd_vendors_accounts_name"] = array (
  'name' => 'rd_vendors_accounts_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_RD_VENDORS_ACCOUNTS_FROM_ACCOUNTS_TITLE',
  'save' => true,
  'id_name' => 'rd_vendors_accountsaccounts_ida',
  'link' => 'rd_vendors_accounts',
  'table' => 'accounts',
  'module' => 'Accounts',
  'rname' => 'name',
);
$dictionary["RD_Vendors"]["fields"]["rd_vendors_accountsaccounts_ida"] = array (
  'name' => 'rd_vendors_accountsaccounts_ida',
  'type' => 'link',
  'relationship' => 'rd_vendors_accounts',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_RD_VENDORS_ACCOUNTS_FROM_RD_VENDORS_TITLE',
);


// created: 2025-10-31 12:21:52
$dictionary["RD_Vendors"]["fields"]["rd_vendors_contacts"] = array (
  'name' => 'rd_vendors_contacts',
  'type' => 'link',
  'relationship' => 'rd_vendors_contacts',
  'source' => 'non-db',
  'module' => 'Contacts',
  'bean_name' => 'Contact',
  'vname' => 'LBL_RD_VENDORS_CONTACTS_FROM_CONTACTS_TITLE',
);

?>