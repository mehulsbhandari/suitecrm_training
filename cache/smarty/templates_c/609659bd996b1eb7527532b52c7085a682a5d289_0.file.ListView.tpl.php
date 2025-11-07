<?php
/* Smarty version 4.5.5, created on 2025-11-07 12:39:12
  from 'C:\wamp64\www\SuiteCRM_Training\include\SugarFields\Fields\Base\ListView.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_690d9b187fb750_52120250',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '609659bd996b1eb7527532b52c7085a682a5d289' => 
    array (
      0 => 'C:\\wamp64\\www\\SuiteCRM_Training\\include\\SugarFields\\Fields\\Base\\ListView.tpl',
      1 => 1761286759,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_690d9b187fb750_52120250 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\wamp64\\www\\SuiteCRM_Training\\include\\Smarty\\plugins\\function.sugar_fetch.php','function'=>'smarty_function_sugar_fetch',),));
?>

<?php echo smarty_function_sugar_fetch(array('object'=>$_smarty_tpl->tpl_vars['parentFieldArray']->value,'key'=>$_smarty_tpl->tpl_vars['col']->value),$_smarty_tpl);?>

<?php }
}
