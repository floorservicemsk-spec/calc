<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentDescription = [
    'NAME' => Loc::getMessage('TENT_CALC_COMPONENT_NAME'),
    'DESCRIPTION' => Loc::getMessage('TENT_CALC_COMPONENT_DESCRIPTION'),
    'ICON' => '/images/icon.gif',
    'SORT' => 10,
    'PATH' => [
        'ID' => 'samgrupp',
        'NAME' => Loc::getMessage('TENT_CALC_COMPONENT_PATH'),
        'CHILD' => [
            'ID' => 'catalog',
            'NAME' => Loc::getMessage('TENT_CALC_COMPONENT_PATH_CATALOG'),
        ],
    ],
];
