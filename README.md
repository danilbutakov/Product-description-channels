# Product Description Channels - Shopware 6 Plugin

Плагин для управления описаниями товаров по каналам продаж и языкам в Shopware 6.

## Описание

Этот плагин позволяет создавать альтернативные описания товаров для каждого сочетания "канал продаж / язык". В витрине будет отображаться соответствующее описание для текущего канала и языка, а при отсутствии альтернативного описания будет использоваться стандартное описание товара.

## Функциональность

- **Динамические custom fields**: Автоматическое создание полей для каждой комбинации канал/язык
- **Административный интерфейс**: Поля для редактирования описаний в админ-панели
- **Fallback механизм**: Использование стандартного описания при отсутствии альтернативного
- **Автоматическое обновление**: Поля обновляются при добавлении/удалении каналов

## Установка

1. Скопируйте папку плагина в `custom/plugins/ProductDescriptionChannels/`
2. Выполните команды:
   ```bash
   bin/console plugin:refresh
   bin/console plugin:install --activate ProductDescriptionChannels
   bin/console cache:clear
   ```

## Структура плагина

```
ProductDescriptionChannels/
├── composer.json
├── src/
│   ├── ProductDescriptionChannels.php          # Основной класс плагина
│   ├── Service/
│   │   └── CustomFieldService.php              # Сервис управления custom fields
│   ├── Subscriber/
│   │   ├── SalesChannelSubscriber.php          # Подписчик на события каналов
│   │   └── ProductPageSubscriber.php           # Подписчик на загрузку страницы товара
│   └── Resources/
│       ├── config/
│       │   └── services.xml                    # Конфигурация сервисов
│       └── views/
│           └── storefront/
│               └── page/
│                   └── product-detail/
│                       └── description.html.twig  # Шаблон описания
└── README.md
```

## Техническая реализация

### Custom Fields
- Создается CustomFieldSet с именем `product_description_channels`
- Для каждой комбинации канал/язык создается поле типа HTML
- Имена полей: `description_{salesChannelId}_{languageId}` (первые 8 символов ID)

### Event Subscribers
- **SalesChannelSubscriber**: Обновляет поля при изменении каналов
- **ProductPageSubscriber**: Подменяет описание товара на странице

### Storefront
- Расширение шаблона `description.html.twig`
- Проверка наличия custom field для текущего канала/языка
- Fallback на стандартное описание

## Использование

1. После установки плагина в админ-панели появятся новые поля в карточке товара
2. Заполните альтернативные описания для нужных каналов и языков
3. В витрине будет отображаться соответствующее описание
4. При отсутствии альтернативного описания используется стандартное

## Требования

- Shopware 6.4.0 или выше
- PHP 7.4 или выше

## Лицензия

MIT License