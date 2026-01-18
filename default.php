<?php if (!defined('APPLICATION')) exit();

$PluginInfo['ProfilePictureOnly'] = [
    'Name' => 'Profile Picture Only',
    'Description' => 'Restricts users to only changing their profile picture while preventing changes to email, username, and other profile fields.',
    'Version' => '1.0.0',
    'Author' => 'JriCreator',
    'AuthorUrl' => '',
    'License' => 'MIT',
    'RequiredApplications' => ['Vanilla' => '2.0'],
    'MobileFriendly' => true,
    'HasLocale' => false,
    'SettingsPermission' => 'Garden.Settings.Manage'
];
