<?php
use App\ConfigItem;
if (!function_exists("config_sidebar")) {
  /**
   * Render config sidebar.
   */
  function config_sidebar()
  {
    
    return ConfigItem::sidebar();
  }
}