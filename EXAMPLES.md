# Примеры использования калькулятора тента

## Пример 1: Базовое использование

Самая простая конфигурация с параметрами по умолчанию:

```php
<?php
$APPLICATION->IncludeComponent(
    'samgrupp:tent.calculator',
    '.default',
    [
        'ELEMENT_ID' => $arResult['ID'],
        'IBLOCK_ID' => $arResult['IBLOCK_ID'],
        'PRICE_PROPERTY_CODE' => 'PRICE_PER_M2',
    ]
);
?>
```

Результат:
- Длина: 300-100 000 мм
- Ширина: 600-60 000 мм
- НДС: выключен
- Без минимальных ограничений

---

## Пример 2: С включенным НДС

Для компаний, работающих с НДС:

```php
<?php
$APPLICATION->IncludeComponent(
    'samgrupp:tent.calculator',
    '.default',
    [
        'ELEMENT_ID' => $arResult['ID'],
        'IBLOCK_ID' => $arResult['IBLOCK_ID'],
        'PRICE_PROPERTY_CODE' => 'PRICE_PER_M2',
        
        // НДС 20%
        'INCLUDE_VAT' => 'Y',
        'VAT_RATE' => 20,
    ]
);
?>
```

Расчет:
```
Длина: 10 000 мм (10 м)
Ширина: 5 000 мм (5 м)
Цена: 1 000 руб./м²

Площадь: 50 м²
Без НДС: 50 000 руб.
НДС (20%): 10 000 руб.
Итого: 60 000 руб.
```

---

## Пример 3: Малогабаритные тенты

Для небольших тентов с ограниченными размерами:

```php
<?php
$APPLICATION->IncludeComponent(
    'samgrupp:tent.calculator',
    '.default',
    [
        'ELEMENT_ID' => $arResult['ID'],
        'IBLOCK_ID' => $arResult['IBLOCK_ID'],
        'PRICE_PROPERTY_CODE' => 'PRICE_PER_M2',
        
        // Ограниченные размеры
        'MIN_LENGTH' => 500,
        'MAX_LENGTH' => 10000,   // максимум 10 метров
        'MIN_WIDTH' => 500,
        'MAX_WIDTH' => 5000,     // максимум 5 метров
    ]
);
?>
```

Использование:
- Подходит для небольших изделий
- Ограничивает возможность заказа слишком больших размеров

---

## Пример 4: Крупногабаритные тенты

Для производства больших промышленных тентов:

```php
<?php
$APPLICATION->IncludeComponent(
    'samgrupp:tent.calculator',
    '.default',
    [
        'ELEMENT_ID' => $arResult['ID'],
        'IBLOCK_ID' => $arResult['IBLOCK_ID'],
        'PRICE_PROPERTY_CODE' => 'PRICE_PER_M2',
        
        // Большие размеры
        'MIN_LENGTH' => 5000,      // минимум 5 метров
        'MAX_LENGTH' => 200000,    // максимум 200 метров
        'MIN_WIDTH' => 3000,       // минимум 3 метра
        'MAX_WIDTH' => 100000,     // максимум 100 метров
        
        // Минимальный заказ
        'MIN_AREA' => 15,          // минимум 15 м²
    ]
);
?>
```

Использование:
- Для промышленных заказов
- Ограничивает мелкие заказы через MIN_AREA

---

## Пример 5: С минимальной стоимостью заказа

Для установки минимального чека:

```php
<?php
$APPLICATION->IncludeComponent(
    'samgrupp:tent.calculator',
    '.default',
    [
        'ELEMENT_ID' => $arResult['ID'],
        'IBLOCK_ID' => $arResult['IBLOCK_ID'],
        'PRICE_PROPERTY_CODE' => 'PRICE_PER_M2',
        
        // Минимальный заказ 5000 рублей
        'MIN_PRICE' => 5000,
    ]
);
?>
```

Поведение:
```
Если расчетная стоимость < 5000 руб.,
то итоговая стоимость = 5000 руб.
```

---

## Пример 6: Комбинированные ограничения

Полная конфигурация со всеми ограничениями:

```php
<?php
$APPLICATION->IncludeComponent(
    'samgrupp:tent.calculator',
    '.default',
    [
        'ELEMENT_ID' => $arResult['ID'],
        'IBLOCK_ID' => $arResult['IBLOCK_ID'],
        'PRICE_PROPERTY_CODE' => 'PRICE_PER_M2',
        
        // Размеры
        'MIN_LENGTH' => 1000,
        'MAX_LENGTH' => 50000,
        'MIN_WIDTH' => 1000,
        'MAX_WIDTH' => 30000,
        
        // НДС
        'INCLUDE_VAT' => 'Y',
        'VAT_RATE' => 20,
        
        // Ограничения
        'MIN_AREA' => 1,
        'MIN_PRICE' => 1000,
        
        // Кеширование
        'CACHE_TYPE' => 'A',
        'CACHE_TIME' => 7200,
    ]
);
?>
```

---

## Пример 7: На отдельной странице калькулятора

Создание отдельной страницы-калькулятора:

```php
<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Калькулятор стоимости тента");
?>

<div class="container">
    <h1>Рассчитайте стоимость вашего тента</h1>
    <p>Введите размеры и узнайте цену прямо сейчас</p>
    
    <?php
    // ID товара по умолчанию
    $defaultElementId = 123;
    
    $APPLICATION->IncludeComponent(
        'samgrupp:tent.calculator',
        '.default',
        [
            'ELEMENT_ID' => $defaultElementId,
            'IBLOCK_ID' => 2,
            'PRICE_PROPERTY_CODE' => 'PRICE_PER_M2',
        ]
    );
    ?>
</div>

<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>
```

---

## Пример 8: Множественные калькуляторы на странице

Несколько калькуляторов для разных типов тентов:

```php
<div class="tent-types">
    <div class="tent-type">
        <h3>ПВХ тент (650 г/м²)</h3>
        <?php
        $APPLICATION->IncludeComponent(
            'samgrupp:tent.calculator',
            '.default',
            [
                'ELEMENT_ID' => 100,  // ID товара "ПВХ 650"
                'IBLOCK_ID' => $arResult['IBLOCK_ID'],
                'PRICE_PROPERTY_CODE' => 'PRICE_PER_M2',
            ]
        );
        ?>
    </div>
    
    <div class="tent-type">
        <h3>ПВХ тент (900 г/м²)</h3>
        <?php
        $APPLICATION->IncludeComponent(
            'samgrupp:tent.calculator',
            '.default',
            [
                'ELEMENT_ID' => 101,  // ID товара "ПВХ 900"
                'IBLOCK_ID' => $arResult['IBLOCK_ID'],
                'PRICE_PROPERTY_CODE' => 'PRICE_PER_M2',
            ]
        );
        ?>
    </div>
</div>
```

---

## Пример 9: Интеграция с условиями

Только для определенных товаров:

```php
<?php
// Показываем калькулятор только если у товара есть свойство PRICE_PER_M2
if (!empty($arResult['PROPERTIES']['PRICE_PER_M2']['VALUE'])) {
    ?>
    <div class="product-calculator-section">
        <h3>Индивидуальный расчет</h3>
        <p>Укажите нужные размеры и получите точную стоимость</p>
        
        <?php
        $APPLICATION->IncludeComponent(
            'samgrupp:tent.calculator',
            '.default',
            [
                'ELEMENT_ID' => $arResult['ID'],
                'IBLOCK_ID' => $arResult['IBLOCK_ID'],
                'PRICE_PROPERTY_CODE' => 'PRICE_PER_M2',
            ],
            false
        );
        ?>
    </div>
    <?php
}
?>
```

---

## Пример 10: В таб-переключателе

Калькулятор как одна из вкладок:

```php
<div class="product-tabs">
    <ul class="nav nav-tabs">
        <li class="active"><a href="#description" data-toggle="tab">Описание</a></li>
        <li><a href="#specifications" data-toggle="tab">Характеристики</a></li>
        <li><a href="#calculator" data-toggle="tab">Калькулятор</a></li>
    </ul>
    
    <div class="tab-content">
        <div class="tab-pane active" id="description">
            <?= $arResult['DETAIL_TEXT'] ?>
        </div>
        
        <div class="tab-pane" id="specifications">
            <!-- Характеристики -->
        </div>
        
        <div class="tab-pane" id="calculator">
            <?php
            $APPLICATION->IncludeComponent(
                'samgrupp:tent.calculator',
                '.default',
                [
                    'ELEMENT_ID' => $arResult['ID'],
                    'IBLOCK_ID' => $arResult['IBLOCK_ID'],
                    'PRICE_PROPERTY_CODE' => 'PRICE_PER_M2',
                ],
                false
            );
            ?>
        </div>
    </div>
</div>
```

---

## Пример 11: Кастомный шаблон с брендированием

Создание шаблона с корпоративными цветами:

1. Скопируйте .default в branded
2. Измените style.css:

```css
/* /local/components/samgrupp/tent.calculator/templates/branded/style.css */

.tent-calculator {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
}

.tent-calculator__button--primary {
    background: #ffd700;
    color: #333;
}

.tent-calculator__result-value--total {
    color: #ffd700;
}
```

3. Используйте шаблон:

```php
$APPLICATION->IncludeComponent(
    'samgrupp:tent.calculator',
    'branded',
    [...]
);
```

---

## Пример 12: С валидацией по бизнес-правилам

Дополнительная валидация на стороне клиента:

```javascript
// Добавьте в свой JS файл
document.addEventListener('DOMContentLoaded', function() {
    const calculator = document.querySelector('.tent-calculator');
    
    if (calculator) {
        // Дополнительная проверка: длина должна быть больше ширины
        calculator.addEventListener('change', function() {
            const length = parseInt(document.querySelector('input[name="length"]').value);
            const width = parseInt(document.querySelector('input[name="width"]').value);
            
            if (length < width) {
                alert('Внимание: обычно длина больше ширины. Проверьте правильность ввода.');
            }
        });
    }
});
```

---

## Советы по использованию

### Оптимизация производительности

```php
// Увеличьте время кеширования для статичных данных
'CACHE_TYPE' => 'A',
'CACHE_TIME' => 86400,  // 24 часа
```

### Адаптация под мобильные

```css
@media (max-width: 480px) {
    .tent-calculator__button--secondary {
        display: none;  /* Скрыть кнопку PDF на мобильных */
    }
}
```

---

Дополнительные материалы:
- Полная документация: README.md
- Руководство по установке: INSTALLATION_GUIDE.md
