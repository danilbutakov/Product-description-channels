<?php

declare(strict_types=1);

namespace Custom\ProductDescriptionChannels\Subscriber;

use Custom\ProductDescriptionChannels\Service\CustomFieldService;
use Shopware\Core\Framework\DataAbstractionLayer\Event\EntityWrittenEvent;
use Shopware\Core\Framework\DataAbstractionLayer\Event\EntityDeletedEvent;
use Shopware\Core\System\SalesChannel\SalesChannelEvents;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Подписчик на события каналов продаж
 */
class SalesChannelSubscriber implements EventSubscriberInterface
{
   private CustomFieldService $customFieldService;

   public function __construct(CustomFieldService $customFieldService)
   {
      $this->customFieldService = $customFieldService;
   }

   /**
    * Регистрация событий для отслеживания
    */
   public static function getSubscribedEvents(): array
   {
      return [
         SalesChannelEvents::SALES_CHANNEL_WRITTEN => 'onSalesChannelWritten',
         SalesChannelEvents::SALES_CHANNEL_DELETED => 'onSalesChannelDeleted',
      ];
   }

   /**
    * Обработчик создания/обновления канала продаж
    */
   public function onSalesChannelWritten(EntityWrittenEvent $event): void
   {
      $this->customFieldService->createCustomFields();
   }

   /**
    * Обработчик удаления канала продаж
    */
   public function onSalesChannelDeleted(EntityDeletedEvent $event): void
   {
      $this->customFieldService->createCustomFields();
   }
}
