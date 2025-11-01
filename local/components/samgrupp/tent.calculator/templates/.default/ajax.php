<?php
/**
 * AJAX ?????????? ??? ???????????? ?????
 * ???????????? ??????? ?? ?????????? ? ??????? ? ????????? PDF
 */

define('STOP_STATISTICS', true);
define('NO_KEEP_STATISTIC', 'Y');
define('NO_AGENT_STATISTIC','Y');
define('DisableEventsCheck', true);

require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

use Bitrix\Main\Loader;
use Bitrix\Main\Application;
use Bitrix\Main\Context;
use Bitrix\Sale\Basket;
use Bitrix\Sale\Fuser;

global $APPLICATION;

// ???????? ??????
if (!check_bitrix_sessid()) {
    echo json_encode(['success' => false, 'error' => 'Invalid session']);
    die();
}

// ????????? ??????????
$request = Context::getCurrent()->getRequest();
$action = $request->get('action');

// ??????????? ??????????? ???????
Loader::includeModule('catalog');
Loader::includeModule('sale');
Loader::includeModule('iblock');

/**
 * ?????????? ? ???????
 */
if ($action === 'add_to_cart') {
    $length = intval($request->get('length'));
    $width = intval($request->get('width'));
    $area = floatval($request->get('area'));
    $total = floatval($request->get('total'));
    $elementId = intval($request->get('element_id'));
    
    if (!$elementId || !$area || !$total) {
        echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
        die();
    }
    
    try {
        // ????????? ??? ???????? ???????
        $fUserId = Fuser::getId();
        $siteId = Context::getCurrent()->getSite();
        
        $basket = Basket::loadItemsForFUser($fUserId, $siteId);
        
        // ?????????? ?????? ? ???????
        $item = $basket->createItem('catalog', $elementId);
        $item->setFields([
            'QUANTITY' => $area,
            'CURRENCY' => 'RUB',
            'LID' => $siteId,
            'PRODUCT_PROVIDER_CLASS' => '\CCatalogProductProvider',
        ]);
        
        // ?????????? ??????? ??????? (???????)
        $propertyCollection = $item->getPropertyCollection();
        $propertyCollection->setProperty([
            'NAME' => '?????',
            'CODE' => 'LENGTH',
            'VALUE' => $length . ' ??',
        ]);
        $propertyCollection->setProperty([
            'NAME' => '??????',
            'CODE' => 'WIDTH',
            'VALUE' => $width . ' ??',
        ]);
        $propertyCollection->setProperty([
            'NAME' => '???????',
            'CODE' => 'AREA',
            'VALUE' => $area . ' ??',
        ]);
        
        // ?????????? ???????
        $result = $basket->save();
        
        if ($result->isSuccess()) {
            echo json_encode([
                'success' => true,
                'basketCount' => $basket->count(),
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => implode(', ', $result->getErrorMessages()),
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage(),
        ]);
    }
    
    die();
}

/**
 * ????????? PDF
 */
if ($action === 'pdf') {
    $length = intval($request->get('length'));
    $width = intval($request->get('width'));
    $area = floatval($request->get('area'));
    $total = floatval($request->get('total'));
    $pricePerM2 = floatval($request->get('pricePerM2'));
    
    if (!$area || !$total) {
        die('Invalid parameters');
    }
    
    // ??????? HTML-?????? ??? PDF (????? ????????????? ? ???????????? ???? TCPDF)
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>?????? ????????? ?????</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 20px; }
            h1 { color: #333; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
            th { background: #f5f5f5; }
            .total { font-size: 18px; font-weight: bold; color: #2196F3; }
        </style>
    </head>
    <body>
        <h1>?????? ????????? ?????</h1>
        <p>????: ' . date('d.m.Y H:i') . '</p>
        
        <table>
            <tr>
                <th>????????</th>
                <th>????????</th>
            </tr>
            <tr>
                <td>?????</td>
                <td>' . number_format($length, 0, ',', ' ') . ' ??</td>
            </tr>
            <tr>
                <td>??????</td>
                <td>' . number_format($width, 0, ',', ' ') . ' ??</td>
            </tr>
            <tr>
                <td>???????</td>
                <td>' . number_format($area, 2, ',', ' ') . ' ??</td>
            </tr>
            <tr>
                <td>???? ?? ??</td>
                <td>' . number_format($pricePerM2, 2, ',', ' ') . ' ?</td>
            </tr>
            <tr>
                <td class="total">?????</td>
                <td class="total">' . number_format($total, 2, ',', ' ') . ' ?</td>
            </tr>
        </table>
    </body>
    </html>
    ';
    
    // ????? HTML (??? ?????????? ? PDF ??????????? TCPDF ??? ???????? ??????????)
    header('Content-Type: text/html; charset=UTF-8');
    echo $html;
    die();
}

// ??????????? ????????
echo json_encode(['success' => false, 'error' => 'Unknown action']);
die();
