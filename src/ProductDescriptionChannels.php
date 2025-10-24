<?php declare(strict_types=1);

namespace Custom\ProductDescriptionChannels;

use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\Framework\Plugin\Context\ActivateContext;
use Shopware\Core\Framework\Plugin\Context\DeactivateContext;
use Custom\ProductDescriptionChannels\Service\CustomFieldService;

/**
 * Плагин для управления описаниями товаров по каналам продаж и языкам
 */
class ProductDescriptionChannels extends Plugin
{
    /**
     * Установка плагина - создание пользовательских полей
     */
    public function install(InstallContext $installContext): void
    {
        parent::install($installContext);
        
        $customFieldService = $this->container->get(CustomFieldService::class);
        $customFieldService->createCustomFields();
    }

    /**
     * Удаление плагина - очистка пользовательских полей
     */
    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);
        
        if ($uninstallContext->keepUserData()) {
            return;
        }
        
        $customFieldService = $this->container->get(CustomFieldService::class);
        $customFieldService->removeCustomFields();
    }

    /**
     * Активация плагина - пересоздание пользовательских полей
     */
    public function activate(ActivateContext $activateContext): void
    {
        parent::activate($activateContext);
        
        $customFieldService = $this->container->get(CustomFieldService::class);
        $customFieldService->createCustomFields();
    }

    /**
     * Деактивация плагина - дополнительная логика не требуется
     */
    public function deactivate(DeactivateContext $deactivateContext): void
    {
        parent::deactivate($deactivateContext);
    }
}