<?php

if (!isset($hook_array) || !is_array($hook_array))
{
    $hook_array = array();
}
if (!isset($hook_array['after_ui_frame']) || !is_array($hook_array['after_ui_frame']))
{
    $hook_array['after_ui_frame'] = array();
}

$hook_array['after_ui_frame'][] = Array(10, 'Testing Application Hook', 'custom/Custom_LogicHooks/test_afteruiframe.php', 'test_aui_hooks_class', 'test_aui_hooks_method');
