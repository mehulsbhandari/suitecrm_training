<?php
// created: 2025-10-31 11:47:16
$dictionary["rd_vendors_accounts"] = array (
  'true_relationship_type' => 'one-to-many',
  'relationships' => 
  array (
    'rd_vendors_accounts' => 
    array (
      'lhs_module' => 'Accounts',
      'lhs_table' => 'accounts',
      'lhs_key' => 'id',
      'rhs_module' => 'RD_Vendors',
      'rhs_table' => 'rd_vendors',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'rd_vendors_accounts_c',
      'join_key_lhs' => 'rd_vendors_accountsaccounts_ida',
      'join_key_rhs' => 'rd_vendors_accountsrd_vendors_idb',
    ),
  ),
  'table' => 'rd_vendors_accounts_c',
  'fields' => 
  array (
    0 => 
    array (
      'name' => 'id',
      'type' => 'varchar',
      'len' => 36,
    ),
    1 => 
    array (
      'name' => 'date_modified',
      'type' => 'datetime',
    ),
    2 => 
    array (
      'name' => 'deleted',
      'type' => 'bool',
      'len' => '1',
      'default' => '0',
      'required' => true,
    ),
    3 => 
    array (
      'name' => 'rd_vendors_accountsaccounts_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'rd_vendors_accountsrd_vendors_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'rd_vendors_accountsspk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'rd_vendors_accounts_ida1',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'rd_vendors_accountsaccounts_ida',
      ),
    ),
    2 => 
    array (
      'name' => 'rd_vendors_accounts_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'rd_vendors_accountsrd_vendors_idb',
      ),
    ),
  ),
);