<?php

declare(strict_types=1);

namespace Custom\ProductDescriptionChannels\Service;

use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\System\CustomField\CustomFieldTypes;
use Shopware\Core\System\SalesChannel\SalesChannelEntity;
use Shopware\Core\System\Language\LanguageEntity;

/**
 * Сервис для управления пользовательскими полями описаний товаров
 */
class CustomFieldService
{
   private const CUSTOM_FIELD_SET_NAME = 'product_description_channels';

   private EntityRepository $customFieldSetRepository;
   private EntityRepository $salesChannelRepository;
   private EntityRepository $languageRepository;

   public function __construct(
      EntityRepository $customFieldSetRepository,
      EntityRepository $salesChannelRepository,
      EntityRepository $languageRepository
   ) {
      $this->customFieldSetRepository = $customFieldSetRepository;
      $this->salesChannelRepository = $salesChannelRepository;
      $this->languageRepository = $languageRepository;
   }

   /**
    * Создание пользовательских полей для всех комбинаций каналов и языков
    */
   public function createCustomFields(): void
   {
      $context = Context::createDefaultContext();

      $criteria = new Criteria();
      $criteria->addFilter(new EqualsFilter('name', self::CUSTOM_FIELD_SET_NAME));
      $existingSet = $this->customFieldSetRepository->search($criteria, $context)->first();

      if ($existingSet) {
         $this->updateCustomFieldSet($existingSet->getId(), $context);
      } else {
         $this->createCustomFieldSet($context);
      }
   }

   /**
    * Удаление всех пользовательских полей плагина
    */
   public function removeCustomFields(): void
   {
      $context = Context::createDefaultContext();

      $criteria = new Criteria();
      $criteria->addFilter(new EqualsFilter('name', self::CUSTOM_FIELD_SET_NAME));
      $customFieldSet = $this->customFieldSetRepository->search($criteria, $context)->first();

      if ($customFieldSet) {
         $this->customFieldSetRepository->delete([
            ['id' => $customFieldSet->getId()]
         ], $context);
      }
   }

   /**
    * Создание нового набора пользовательских полей
    */
   private function createCustomFieldSet(Context $context): void
   {
      $customFields = $this->generateCustomFields();

      $customFieldSetData = [
         'name' => self::CUSTOM_FIELD_SET_NAME,
         'config' => [
            'label' => [
               'en-GB' => 'Product Descriptions by Channels',
               'de-DE' => 'Produktbeschreibungen nach Kanälen'
            ]
         ],
         'customFields' => $customFields,
         'relations' => [
            [
               'entityName' => 'product'
            ]
         ]
      ];

      $this->customFieldSetRepository->create([$customFieldSetData], $context);
   }

   /**
    * Обновление существующего набора пользовательских полей
    */
   private function updateCustomFieldSet(string $setId, Context $context): void
   {
      $customFields = $this->generateCustomFields();

      $updateData = [
         'id' => $setId,
         'customFields' => $customFields
      ];

      $this->customFieldSetRepository->update([$updateData], $context);
   }

   /**
    * Генерация пользовательских полей для всех комбинаций каналов и языков
    */
   private function generateCustomFields(): array
   {
      $context = Context::createDefaultContext();
      $customFields = [];

      $salesChannels = $this->salesChannelRepository->search(new Criteria(), $context);

      $languages = $this->languageRepository->search(new Criteria(), $context);

      foreach ($salesChannels as $salesChannel) {
         foreach ($languages as $language) {
            $fieldName = $this->generateFieldName($salesChannel->getId(), $language->getId());

            // Создаем HTML поле для каждой комбинации канал-язык
            $customFields[] = [
               'name' => $fieldName,
               'type' => CustomFieldTypes::HTML,
               'config' => [
                  'label' => [
                     'en-GB' => sprintf(
                        'Description for %s (%s)',
                        $salesChannel->getName() ?? 'Channel',
                        $language->getName() ?? 'Language'
                     ),
                     'de-DE' => sprintf(
                        'Beschreibung für %s (%s)',
                        $salesChannel->getName() ?? 'Kanal',
                        $language->getName() ?? 'Sprache'
                     )
                  ],
                  'helpText' => [
                     'en-GB' => 'Alternative product description for this sales channel and language',
                     'de-DE' => 'Alternative Produktbeschreibung für diesen Verkaufskanal und diese Sprache'
                  ],
                  'componentName' => 'sw-text-editor',
                  'customFieldType' => 'textEditor'
               ]
            ];
         }
      }

      return $customFields;
   }

   /**
    * Генерация имени поля на основе ID канала продаж и языка
    */
   private function generateFieldName(string $salesChannelId, string $languageId): string
   {
      return sprintf(
         'description_%s_%s',
         substr($salesChannelId, 0, 8),
         substr($languageId, 0, 8)
      );
   }

   /**
    * Публичный метод для получения имени поля
    */
   public function getFieldName(string $salesChannelId, string $languageId): string
   {
      return $this->generateFieldName($salesChannelId, $languageId);
   }
}
