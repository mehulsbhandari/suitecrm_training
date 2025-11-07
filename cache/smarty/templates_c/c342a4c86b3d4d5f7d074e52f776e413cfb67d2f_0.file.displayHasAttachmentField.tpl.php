<?php
/* Smarty version 4.5.5, created on 2025-11-07 12:39:11
  from 'C:\wamp64\www\SuiteCRM_Training\modules\Emails\templates\displayHasAttachmentField.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_690d9b17d9f859_45266687',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c342a4c86b3d4d5f7d074e52f776e413cfb67d2f' => 
    array (
      0 => 'C:\\wamp64\\www\\SuiteCRM_Training\\modules\\Emails\\templates\\displayHasAttachmentField.tpl',
      1 => 1761286737,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_690d9b17d9f859_45266687 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\wamp64\\www\\SuiteCRM_Training\\include\\Smarty\\plugins\\function.sugar_getimagepath.php','function'=>'smarty_function_sugar_getimagepath',),));
?>

<div class="email-has-attachement">
    <?php if ($_smarty_tpl->tpl_vars['bean']->value) {?>
        <?php if ($_smarty_tpl->tpl_vars['bean']->value['has_attachment']) {?>
            <div class="email-has-attachment"><span class="glyphicon"><img src="<?php echo smarty_function_sugar_getimagepath(array('directory'=>'','file_name'=>'attachment-indicator','file_extension'=>"svg",'file'=>'attachment-indicator.svg'),$_smarty_tpl);?>
"/></span></div>
        <?php }?>

    <?php }?>
</div><?php }
}
