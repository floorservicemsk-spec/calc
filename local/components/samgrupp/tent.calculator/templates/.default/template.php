<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponentTemplate $this
 */

$componentId = 'tent-calculator-' . $this->randString();
?>

<div class="tent-calculator" id="<?= $componentId ?>" data-component-id="<?= $componentId ?>">
    <div class="tent-calculator__form">
        <div class="tent-calculator__inputs">
            <!-- ????: ????? -->
            <div class="tent-calculator__field">
                <label for="<?= $componentId ?>-length" class="tent-calculator__label">
                    <?= $arResult['LABELS']['LENGTH'] ?>
                    <span class="tent-calculator__unit">(??)</span>
                </label>
                <input 
                    type="number" 
                    id="<?= $componentId ?>-length" 
                    class="tent-calculator__input" 
                    name="length"
                    min="<?= $arResult['SETTINGS']['MIN_LENGTH'] ?>"
                    max="<?= $arResult['SETTINGS']['MAX_LENGTH'] ?>"
                    step="1"
                    placeholder="<?= $arResult['SETTINGS']['MIN_LENGTH'] ?>"
                    aria-describedby="<?= $componentId ?>-length-hint <?= $componentId ?>-length-error"
                    autocomplete="off"
                />
                <div id="<?= $componentId ?>-length-hint" class="tent-calculator__hint">
                    <?= $arResult['LABELS']['LENGTH_HINT'] ?>
                </div>
                <div id="<?= $componentId ?>-length-error" class="tent-calculator__error" role="alert" aria-live="polite"></div>
            </div>
            
            <!-- ????: ?????? -->
            <div class="tent-calculator__field">
                <label for="<?= $componentId ?>-width" class="tent-calculator__label">
                    <?= $arResult['LABELS']['WIDTH'] ?>
                    <span class="tent-calculator__unit">(??)</span>
                </label>
                <input 
                    type="number" 
                    id="<?= $componentId ?>-width" 
                    class="tent-calculator__input" 
                    name="width"
                    min="<?= $arResult['SETTINGS']['MIN_WIDTH'] ?>"
                    max="<?= $arResult['SETTINGS']['MAX_WIDTH'] ?>"
                    step="1"
                    placeholder="<?= $arResult['SETTINGS']['MIN_WIDTH'] ?>"
                    aria-describedby="<?= $componentId ?>-width-hint <?= $componentId ?>-width-error"
                    autocomplete="off"
                />
                <div id="<?= $componentId ?>-width-hint" class="tent-calculator__hint">
                    <?= $arResult['LABELS']['WIDTH_HINT'] ?>
                </div>
                <div id="<?= $componentId ?>-width-error" class="tent-calculator__error" role="alert" aria-live="polite"></div>
            </div>
        </div>
        
        <!-- ?????????? ??????? -->
        <div class="tent-calculator__results" id="<?= $componentId ?>-results" aria-live="polite" aria-atomic="true">
            <div class="tent-calculator__result-row">
                <span class="tent-calculator__result-label"><?= $arResult['LABELS']['AREA'] ?>:</span>
                <span class="tent-calculator__result-value" id="<?= $componentId ?>-area">?</span>
            </div>
            
            <div class="tent-calculator__result-row">
                <span class="tent-calculator__result-label"><?= $arResult['LABELS']['PRICE_PER_M2'] ?>:</span>
                <span class="tent-calculator__result-value">
                    <?= number_format($arResult['PRICE_PER_M2'], 2, ',', ' ') ?> ?
                </span>
            </div>
            
            <?php if ($arResult['SETTINGS']['INCLUDE_VAT'] === 'Y'): ?>
            <div class="tent-calculator__result-row tent-calculator__result-row--small">
                <span class="tent-calculator__result-label">??? ???:</span>
                <span class="tent-calculator__result-value" id="<?= $componentId ?>-subtotal">?</span>
            </div>
            
            <div class="tent-calculator__result-row tent-calculator__result-row--small">
                <span class="tent-calculator__result-label">??? (<?= $arResult['SETTINGS']['VAT_RATE'] ?>%):</span>
                <span class="tent-calculator__result-value" id="<?= $componentId ?>-vat">?</span>
            </div>
            <?php endif; ?>
            
            <div class="tent-calculator__result-row tent-calculator__result-row--total">
                <span class="tent-calculator__result-label"><?= $arResult['LABELS']['TOTAL'] ?>:</span>
                <span class="tent-calculator__result-value tent-calculator__result-value--total" id="<?= $componentId ?>-total">?</span>
            </div>
        </div>
        
        <!-- ?????? ???????? -->
        <div class="tent-calculator__actions">
            <button 
                type="button" 
                class="tent-calculator__button tent-calculator__button--primary" 
                id="<?= $componentId ?>-add-to-cart"
                disabled
            >
                <?= $arResult['LABELS']['ADD_TO_CART'] ?>
            </button>
            
            <button 
                type="button" 
                class="tent-calculator__button tent-calculator__button--secondary" 
                id="<?= $componentId ?>-save-pdf"
                disabled
            >
                <?= $arResult['LABELS']['SAVE_PDF'] ?>
            </button>
        </div>
        
        <!-- ????? ?????? -->
        <div id="<?= $componentId ?>-general-error" class="tent-calculator__general-error" role="alert" aria-live="assertive"></div>
    </div>
</div>

<script>
    BX.ready(function() {
        // ???????? ?????? ? JavaScript
        window.tentCalculatorData = window.tentCalculatorData || {};
        window.tentCalculatorData['<?= $componentId ?>'] = {
            componentId: '<?= $componentId ?>',
            pricePerM2: <?= $arResult['PRICE_PER_M2'] ?>,
            settings: <?= CUtil::PhpToJSObject($arResult['SETTINGS']) ?>,
            labels: <?= CUtil::PhpToJSObject($arResult['LABELS']) ?>,
            ajaxUrl: '<?= $this->GetFolder() ?>/ajax.php',
            sessid: '<?= bitrix_sessid() ?>'
        };
        
        // ????????????? ????????????
        if (typeof TentCalculator !== 'undefined') {
            new TentCalculator('<?= $componentId ?>');
        }
    });
</script>
