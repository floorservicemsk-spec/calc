<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Catalog\Product\Price;

Loc::loadMessages(__FILE__);

/**
 * ????????? "??????????? ???? ?????"
 */
class TentCalculatorComponent extends \CBitrixComponent
{
    /**
     * ??????????? ? ???????????? ???????? ?? ?????????
     */
    const DEFAULT_MIN_LENGTH = 300;      // ??
    const DEFAULT_MAX_LENGTH = 100000;   // ??
    const DEFAULT_MIN_WIDTH = 600;       // ??
    const DEFAULT_MAX_WIDTH = 60000;     // ??
    const DEFAULT_VAT_RATE = 20;         // %
    
    /**
     * ???????? ??????????? ??????????? ???????
     */
    protected function checkModules()
    {
        if (!Loader::includeModule('iblock')) {
            $this->abortResultCache();
            ShowError(Loc::getMessage('TENT_CALC_IBLOCK_MODULE_NOT_INSTALLED'));
            return false;
        }
        
        if (!Loader::includeModule('catalog')) {
            $this->abortResultCache();
            ShowError(Loc::getMessage('TENT_CALC_CATALOG_MODULE_NOT_INSTALLED'));
            return false;
        }
        
        return true;
    }
    
    /**
     * ????????? ???? ?????? ?? ??
     */
    protected function getPricePerM2()
    {
        $elementId = intval($this->arParams['ELEMENT_ID']);
        
        if (!$elementId) {
            return 0;
        }
        
        // ??????? ???????? ???? ?? ???????? PRICE_PER_M2
        if (!empty($this->arParams['PRICE_PROPERTY_CODE'])) {
            $dbElement = \CIBlockElement::GetList(
                [],
                ['ID' => $elementId, 'IBLOCK_ID' => $this->arParams['IBLOCK_ID']],
                false,
                false,
                ['ID', 'IBLOCK_ID', 'PROPERTY_' . $this->arParams['PRICE_PROPERTY_CODE']]
            );
            
            if ($arElement = $dbElement->Fetch()) {
                $price = floatval($arElement['PROPERTY_' . $this->arParams['PRICE_PROPERTY_CODE'] . '_VALUE']);
                if ($price > 0) {
                    return $price;
                }
            }
        }
        
        // ?????????????: ???????? ???? ?? ?????? ????????
        $dbPrices = \CPrice::GetList(
            [],
            [
                'PRODUCT_ID' => $elementId,
                'CATALOG_GROUP_ID' => 1 // ??????? ????
            ]
        );
        
        if ($arPrice = $dbPrices->Fetch()) {
            return floatval($arPrice['PRICE']);
        }
        
        return 0;
    }
    
    /**
     * ?????? ???????? ????????? ?? ???????
     */
    protected function calculatePrice($lengthMm, $widthMm)
    {
        // ????????? ??????? ??????
        $lengthMm = intval($lengthMm);
        $widthMm = intval($widthMm);
        
        $minLength = intval($this->arParams['MIN_LENGTH']) ?: self::DEFAULT_MIN_LENGTH;
        $maxLength = intval($this->arParams['MAX_LENGTH']) ?: self::DEFAULT_MAX_LENGTH;
        $minWidth = intval($this->arParams['MIN_WIDTH']) ?: self::DEFAULT_MIN_WIDTH;
        $maxWidth = intval($this->arParams['MAX_WIDTH']) ?: self::DEFAULT_MAX_WIDTH;
        
        $errors = [];
        
        if ($lengthMm < $minLength || $lengthMm > $maxLength) {
            $errors[] = sprintf(
                Loc::getMessage('TENT_CALC_LENGTH_ERROR'),
                number_format($minLength, 0, ',', ' '),
                number_format($maxLength, 0, ',', ' ')
            );
        }
        
        if ($widthMm < $minWidth || $widthMm > $maxWidth) {
            $errors[] = sprintf(
                Loc::getMessage('TENT_CALC_WIDTH_ERROR'),
                number_format($minWidth, 0, ',', ' '),
                number_format($maxWidth, 0, ',', ' ')
            );
        }
        
        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }
        
        // ?????? ???????
        $lengthM = $lengthMm / 1000;
        $widthM = $widthMm / 1000;
        $areaM2 = round($lengthM * $widthM, 2);
        
        // ???????? ??????????? ???????
        $minArea = floatval($this->arParams['MIN_AREA']);
        if ($minArea > 0 && $areaM2 < $minArea) {
            return [
                'success' => false,
                'errors' => [sprintf(Loc::getMessage('TENT_CALC_MIN_AREA_ERROR'), $minArea)]
            ];
        }
        
        // ????????? ???? ?? ??
        $pricePerM2 = $this->getPricePerM2();
        
        if ($pricePerM2 <= 0) {
            return [
                'success' => false,
                'errors' => [Loc::getMessage('TENT_CALC_PRICE_NOT_FOUND')]
            ];
        }
        
        // ?????? ???????? ?????????
        $subtotal = $areaM2 * $pricePerM2;
        
        // ?????????? ???
        $includeVat = ($this->arParams['INCLUDE_VAT'] === 'Y');
        $vatRate = floatval($this->arParams['VAT_RATE']) ?: self::DEFAULT_VAT_RATE;
        
        if ($includeVat) {
            $vatAmount = $subtotal * ($vatRate / 100);
            $total = $subtotal + $vatAmount;
        } else {
            $vatAmount = 0;
            $total = $subtotal;
        }
        
        // ???????? ??????????? ?????????
        $minPrice = floatval($this->arParams['MIN_PRICE']);
        if ($minPrice > 0 && $total < $minPrice) {
            $total = $minPrice;
        }
        
        // ??????????
        $total = round($total, 2);
        
        return [
            'success' => true,
            'area' => $areaM2,
            'pricePerM2' => $pricePerM2,
            'subtotal' => round($subtotal, 2),
            'vatAmount' => round($vatAmount, 2),
            'total' => $total,
            'includeVat' => $includeVat,
            'vatRate' => $vatRate
        ];
    }
    
    /**
     * ????????? AJAX-????????
     */
    protected function processAjax()
    {
        if (!check_bitrix_sessid()) {
            return [
                'success' => false,
                'errors' => ['Invalid session']
            ];
        }
        
        $lengthMm = $_REQUEST['length'] ?? 0;
        $widthMm = $_REQUEST['width'] ?? 0;
        
        return $this->calculatePrice($lengthMm, $widthMm);
    }
    
    /**
     * ?????????? ?????????? ??????????
     */
    public function onPrepareComponentParams($arParams)
    {
        $arParams['ELEMENT_ID'] = intval($arParams['ELEMENT_ID']);
        $arParams['IBLOCK_ID'] = intval($arParams['IBLOCK_ID']);
        
        $arParams['MIN_LENGTH'] = intval($arParams['MIN_LENGTH']) ?: self::DEFAULT_MIN_LENGTH;
        $arParams['MAX_LENGTH'] = intval($arParams['MAX_LENGTH']) ?: self::DEFAULT_MAX_LENGTH;
        $arParams['MIN_WIDTH'] = intval($arParams['MIN_WIDTH']) ?: self::DEFAULT_MIN_WIDTH;
        $arParams['MAX_WIDTH'] = intval($arParams['MAX_WIDTH']) ?: self::DEFAULT_MAX_WIDTH;
        
        $arParams['INCLUDE_VAT'] = ($arParams['INCLUDE_VAT'] === 'Y') ? 'Y' : 'N';
        $arParams['VAT_RATE'] = floatval($arParams['VAT_RATE']) ?: self::DEFAULT_VAT_RATE;
        
        $arParams['MIN_AREA'] = floatval($arParams['MIN_AREA']);
        $arParams['MIN_PRICE'] = floatval($arParams['MIN_PRICE']);
        
        $arParams['PRICE_PROPERTY_CODE'] = trim($arParams['PRICE_PROPERTY_CODE']) ?: 'PRICE_PER_M2';
        
        $arParams['CACHE_TIME'] = intval($arParams['CACHE_TIME']) ?: 3600;
        
        return $arParams;
    }
    
    /**
     * ????? ????? ? ?????????
     */
    public function executeComponent()
    {
        // ????????? AJAX-????????
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_REQUEST['action']) && $_REQUEST['action'] === 'calculate') {
            global $APPLICATION;
            $APPLICATION->RestartBuffer();
            
            header('Content-Type: application/json');
            echo json_encode($this->processAjax());
            
            \CMain::FinalActions();
            die();
        }
        
        // ???????? ???????
        if (!$this->checkModules()) {
            return;
        }
        
        // ???????????
        if ($this->startResultCache()) {
            // ????????? ???? ?? ??
            $this->arResult['PRICE_PER_M2'] = $this->getPricePerM2();
            
            // ?????????
            $this->arResult['SETTINGS'] = [
                'MIN_LENGTH' => $this->arParams['MIN_LENGTH'],
                'MAX_LENGTH' => $this->arParams['MAX_LENGTH'],
                'MIN_WIDTH' => $this->arParams['MIN_WIDTH'],
                'MAX_WIDTH' => $this->arParams['MAX_WIDTH'],
                'INCLUDE_VAT' => $this->arParams['INCLUDE_VAT'],
                'VAT_RATE' => $this->arParams['VAT_RATE'],
                'MIN_AREA' => $this->arParams['MIN_AREA'],
                'MIN_PRICE' => $this->arParams['MIN_PRICE'],
            ];
            
            // ????????? ?????
            $this->arResult['LABELS'] = [
                'LENGTH' => Loc::getMessage('TENT_CALC_LENGTH_LABEL'),
                'WIDTH' => Loc::getMessage('TENT_CALC_WIDTH_LABEL'),
                'AREA' => Loc::getMessage('TENT_CALC_AREA_LABEL'),
                'PRICE_PER_M2' => Loc::getMessage('TENT_CALC_PRICE_PER_M2_LABEL'),
                'TOTAL' => Loc::getMessage('TENT_CALC_TOTAL_LABEL'),
                'ADD_TO_CART' => Loc::getMessage('TENT_CALC_ADD_TO_CART'),
                'SAVE_PDF' => Loc::getMessage('TENT_CALC_SAVE_PDF'),
                'LENGTH_HINT' => sprintf(
                    Loc::getMessage('TENT_CALC_LENGTH_HINT'),
                    number_format($this->arParams['MIN_LENGTH'], 0, ',', ' '),
                    number_format($this->arParams['MAX_LENGTH'], 0, ',', ' ')
                ),
                'WIDTH_HINT' => sprintf(
                    Loc::getMessage('TENT_CALC_WIDTH_HINT'),
                    number_format($this->arParams['MIN_WIDTH'], 0, ',', ' '),
                    number_format($this->arParams['MAX_WIDTH'], 0, ',', ' ')
                ),
            ];
            
            $this->includeComponentTemplate();
        }
    }
}
