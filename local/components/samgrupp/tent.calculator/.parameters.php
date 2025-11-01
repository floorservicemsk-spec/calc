<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

// ????????? ?????? ??????????
$arIBlocks = [];
if (Loader::includeModule('iblock')) {
    $dbIBlock = CIBlock::GetList(
        ['SORT' => 'ASC'],
        ['ACTIVE' => 'Y']
    );
    while ($arIBlock = $dbIBlock->Fetch()) {
        $arIBlocks[$arIBlock['ID']] = '[' . $arIBlock['ID'] . '] ' . $arIBlock['NAME'];
    }
}

// ????????? ??????? ?????????
$arProperties = [];
if (!empty($arCurrentValues['IBLOCK_ID'])) {
    $dbProperties = CIBlockProperty::GetList(
        ['SORT' => 'ASC'],
        [
            'IBLOCK_ID' => $arCurrentValues['IBLOCK_ID'],
            'ACTIVE' => 'Y'
        ]
    );
    while ($arProperty = $dbProperties->Fetch()) {
        $arProperties[$arProperty['CODE']] = '[' . $arProperty['CODE'] . '] ' . $arProperty['NAME'];
    }
}

$arComponentParameters = [
    'GROUPS' => [
        'PRODUCT' => [
            'NAME' => Loc::getMessage('TENT_CALC_GROUP_PRODUCT'),
            'SORT' => 100
        ],
        'LIMITS' => [
            'NAME' => Loc::getMessage('TENT_CALC_GROUP_LIMITS'),
            'SORT' => 200
        ],
        'VAT' => [
            'NAME' => Loc::getMessage('TENT_CALC_GROUP_VAT'),
            'SORT' => 300
        ],
        'RESTRICTIONS' => [
            'NAME' => Loc::getMessage('TENT_CALC_GROUP_RESTRICTIONS'),
            'SORT' => 400
        ],
    ],
    
    'PARAMETERS' => [
        // ??????: ?????
        'ELEMENT_ID' => [
            'PARENT' => 'PRODUCT',
            'NAME' => Loc::getMessage('TENT_CALC_ELEMENT_ID'),
            'TYPE' => 'STRING',
            'DEFAULT' => '={$_REQUEST["ELEMENT_ID"]}',
        ],
        'IBLOCK_ID' => [
            'PARENT' => 'PRODUCT',
            'NAME' => Loc::getMessage('TENT_CALC_IBLOCK_ID'),
            'TYPE' => 'LIST',
            'VALUES' => $arIBlocks,
            'REFRESH' => 'Y',
        ],
        'PRICE_PROPERTY_CODE' => [
            'PARENT' => 'PRODUCT',
            'NAME' => Loc::getMessage('TENT_CALC_PRICE_PROPERTY_CODE'),
            'TYPE' => 'LIST',
            'VALUES' => $arProperties,
            'DEFAULT' => 'PRICE_PER_M2',
            'ADDITIONAL_VALUES' => 'Y',
        ],
        
        // ??????: ??????????? ????????
        'MIN_LENGTH' => [
            'PARENT' => 'LIMITS',
            'NAME' => Loc::getMessage('TENT_CALC_MIN_LENGTH'),
            'TYPE' => 'STRING',
            'DEFAULT' => '300',
        ],
        'MAX_LENGTH' => [
            'PARENT' => 'LIMITS',
            'NAME' => Loc::getMessage('TENT_CALC_MAX_LENGTH'),
            'TYPE' => 'STRING',
            'DEFAULT' => '100000',
        ],
        'MIN_WIDTH' => [
            'PARENT' => 'LIMITS',
            'NAME' => Loc::getMessage('TENT_CALC_MIN_WIDTH'),
            'TYPE' => 'STRING',
            'DEFAULT' => '600',
        ],
        'MAX_WIDTH' => [
            'PARENT' => 'LIMITS',
            'NAME' => Loc::getMessage('TENT_CALC_MAX_WIDTH'),
            'TYPE' => 'STRING',
            'DEFAULT' => '60000',
        ],
        
        // ??????: ???
        'INCLUDE_VAT' => [
            'PARENT' => 'VAT',
            'NAME' => Loc::getMessage('TENT_CALC_INCLUDE_VAT'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
            'REFRESH' => 'Y',
        ],
        'VAT_RATE' => [
            'PARENT' => 'VAT',
            'NAME' => Loc::getMessage('TENT_CALC_VAT_RATE'),
            'TYPE' => 'STRING',
            'DEFAULT' => '20',
        ],
        
        // ??????: ?????????????? ???????????
        'MIN_AREA' => [
            'PARENT' => 'RESTRICTIONS',
            'NAME' => Loc::getMessage('TENT_CALC_MIN_AREA'),
            'TYPE' => 'STRING',
            'DEFAULT' => '0',
        ],
        'MIN_PRICE' => [
            'PARENT' => 'RESTRICTIONS',
            'NAME' => Loc::getMessage('TENT_CALC_MIN_PRICE'),
            'TYPE' => 'STRING',
            'DEFAULT' => '0',
        ],
        
        // ???????????
        'CACHE_TIME' => [
            'DEFAULT' => 3600
        ],
    ],
];

// ???????? ???? ?????? ??? ?????? ???? ??? ???????
if ($arCurrentValues['INCLUDE_VAT'] !== 'Y') {
    unset($arComponentParameters['PARAMETERS']['VAT_RATE']);
}
