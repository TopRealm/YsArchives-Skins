<?php
if (!function_exists('wfLoadSkin')) {
    function wfLoadSkin($skinName, $path = null) {
        // 伪定义，仅用于静态分析工具
    }
}
wfLoadSkin( 'Citizen', "/www/wwwroot/mw-utils/YsArchives-Skins/Citizen/skin.json" );
wfLoadSkin( 'Vector', "/www/wwwroot/mw-utils/YsArchives-Skins/Vector/skin.json" );
wfLoadSkin( 'Gongbi', "/www/wwwroot/mw-utils/YsArchives-Skins/Gongbi/skin.json" );

$wgDefaultSkin = "Citizen";
// Citizen 3.x 已移除 SearchDescriptionSource / SearchGateway / MaxSearchResults 配置键，
// 搜索行为由皮肤内置的命令面板接管，旧键不再读取（见 TopRealm/YsArchives-Skins#3 核对记录）。
$wgCitizenEnableCollapsibleSections = false;
$wgCitizenThemeColor = "#338c60";