<?php

namespace PHPMaker2021\Xixitivi;

// Menu Language
if ($Language && function_exists(PROJECT_NAMESPACE . "Config") && $Language->LanguageFolder == Config("LANGUAGE_FOLDER")) {
    $MenuRelativePath = "";
    $MenuLanguage = &$Language;
} else { // Compat reports
    $LANGUAGE_FOLDER = "../lang/";
    $MenuRelativePath = "../";
    $MenuLanguage = Container("language");
}

// Navbar menu
$topMenu = new Menu("navbar", true, true);
echo $topMenu->toScript();

// Sidebar menu
$sideMenu = new Menu("menu", true, false);
$sideMenu->addMenuItem(10, "mi_dashboard2", $MenuLanguage->MenuPhrase("10", "MenuText"), $MenuRelativePath . "Dashboard2", -1, "", IsLoggedIn() || AllowListMenu('{5117970D-8E0F-4A71-9CBF-F4699DFC3557}dashboard.php'), false, false, "fa-home", "", false);
$sideMenu->addMenuItem(4, "mi_mst_nvr", $MenuLanguage->MenuPhrase("4", "MenuText"), $MenuRelativePath . "MstNvrList", -1, "", IsLoggedIn() || AllowListMenu('{5117970D-8E0F-4A71-9CBF-F4699DFC3557}mst_nvr'), false, false, "fa-database", "", false);
$sideMenu->addMenuItem(3, "mi_mst_cctv", $MenuLanguage->MenuPhrase("3", "MenuText"), $MenuRelativePath . "MstCctvList", -1, "", IsLoggedIn() || AllowListMenu('{5117970D-8E0F-4A71-9CBF-F4699DFC3557}mst_cctv'), false, false, "fa-video", "", false);
$sideMenu->addMenuItem(2, "mi_log_nvr", $MenuLanguage->MenuPhrase("2", "MenuText"), $MenuRelativePath . "LogNvrList", -1, "", IsLoggedIn() || AllowListMenu('{5117970D-8E0F-4A71-9CBF-F4699DFC3557}log_nvr'), false, false, "fa-clock", "", false);
$sideMenu->addMenuItem(1, "mi_log_cctv", $MenuLanguage->MenuPhrase("1", "MenuText"), $MenuRelativePath . "LogCctvList", -1, "", IsLoggedIn() || AllowListMenu('{5117970D-8E0F-4A71-9CBF-F4699DFC3557}log_cctv'), false, false, "fa-clock", "", false);
$sideMenu->addMenuItem(9, "mci_User_Config", $MenuLanguage->MenuPhrase("9", "MenuText"), "", -1, "", IsLoggedIn(), false, true, "fa-cogs", "", false);
$sideMenu->addMenuItem(7, "mi_userlevels", $MenuLanguage->MenuPhrase("7", "MenuText"), $MenuRelativePath . "UserlevelsList", 9, "", IsLoggedIn() || AllowListMenu('{5117970D-8E0F-4A71-9CBF-F4699DFC3557}userlevels'), false, false, "fa-user-lock", "", false);
$sideMenu->addMenuItem(8, "mi_users", $MenuLanguage->MenuPhrase("8", "MenuText"), $MenuRelativePath . "UsersList", 9, "", IsLoggedIn() || AllowListMenu('{5117970D-8E0F-4A71-9CBF-F4699DFC3557}users'), false, false, "fa-users-cog", "", false);
echo $sideMenu->toScript();
