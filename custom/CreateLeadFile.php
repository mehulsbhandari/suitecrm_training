<?php



global $app_strings, $app_list_strings,$mod_strings;


LoggerManager::getLogger()->fatal('This is a fatal message');
$GLOBALS['log']->fatal('This is a fatal message');

echo "<pre>";
// print_r($app_strings);

die;




// die("ABC");
global $sugar_config;

header('location: '.$sugar_config['site_url']);

// $getlead = BeanFactory::getBean("Leads","91668010-02b2-1621-8db7-690ae8cf38d9");

$con = BeanFactory::getBean('Contacts','501bff0e-5fb5-cdc7-ef07-690af5acd291');
$con->email1 = 'abcd@asbcd.com';
$con->save();

die;

// echo $getlead->name;

global $db;
$query = "Select * from leads where id='91668010-02b2-1621-8db7-690ae8cf38d9'";
$res = $GLOBALS['db']->query($query);
$row = $GLOBALS['db']->fetchByAssoc($res);

echo $row['last_name'];


die;
$data = file_get_contents('php://input');
$parseData = json_decode($data,true);


$GLOBALS['log']->fatal(print_r($parseData,true));

if(isset($parseData['Type']) && $parseData['Type'] == "New"){


$lead = BeanFactory::newBean('Leads');
$lead->last_name = $parseData['name'];
$lead->phone_mobile = $parseData['mobile'];
$lead->primary_address_street = $parseData['address'];
$lead->lead_source = 'Web Site';
$lead->email1 = $parseData['email'];
$lead->assigned_user_id = '1';
$lead->modified_user_id = '1';
$lead->save();

echo "Lead Created - ". $lead->id;

}

