<?php declare(strict_types=1);

namespace Custom\ProductDescriptionChannels\Subscriber;

use Custom\ProductDescriptionChannels\Service\CustomFieldService;

class ProductPageSubscriber
{
    private CustomFieldService $customFieldService;

    public function __construct(CustomFieldService $customFieldService)
    {
        $this->customFieldService = $customFieldService;
    }

    public function onProductPageLoaded($event): void
    {
        $product = $event->getPage()->getProduct();
        $salesChannelContext = $event->getSalesChannelContext();
        
        $salesChannelId = $salesChannelContext->getSalesChannel()->getId();
        $languageId = $salesChannelContext->getLanguageId();
        
        $fieldName = $this->customFieldService->getFieldName($salesChannelId, $languageId);
        
        $customFields = $product->getCustomFields();
        
        if ($customFields && isset($customFields[$fieldName]) && !empty($customFields[$fieldName])) {
            $product->addExtension('customDescription', $customFields[$fieldName]);
        }
    }
}