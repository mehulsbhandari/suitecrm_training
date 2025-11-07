<?php
// created: 2025-10-31 11:47:16
$dictionary["rd_vendors_contacts"] = array (
  'true_relationship_type' => 'many-to-many',
  'relationships' => 
  array (
    'rd_vendors_contacts' => 
    array (
      'lhs_module' => 'RD_Vendors',
      'lhs_table' => 'rd_vendors',
      'lhs_key' => 'id',
      'rhs_module' => 'Contacts',
      'rhs_table' => 'contacts',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'rd_vendors_contacts_c',
      'join_key_lhs' => 'rd_vendors_contactsrd_vendors_ida',
      'join_key_rhs' => 'rd_vendors_contactscontacts_idb',
    ),
  ),
  'table' => 'rd_vendors_contacts_c',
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
      'name' => 'rd_vendors_contactsrd_vendors_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'rd_vendors_contactscontacts_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'rd_vendors_contactsspk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'rd_vendors_contacts_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'rd_vendors_contactsrd_vendors_ida',
        1 => 'rd_vendors_contactscontacts_idb',
      ),
    ),
  ),
);