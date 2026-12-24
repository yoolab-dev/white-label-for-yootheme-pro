<?php

declare(strict_types=1);

defined('_JEXEC') or exit;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Joomla\Plugin\System\WhiteLabel\Extension\WhiteLabel;

// Here and not in the plugin's onAfterInitialise: when a request fails before that event, Joomla's error
// page still calls onBeforeCompileHead, and a missing class there would hide the original error.
require_once dirname(__DIR__) . '/vendor/autoload.php';

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(PluginInterface::class, function (Container $container) {
            $plugin = new WhiteLabel(
                $container->get(DispatcherInterface::class),
                (array) PluginHelper::getPlugin('system', 'whitelabel'),
            );
            $plugin->setApplication(Factory::getApplication());

            return $plugin;
        });
    }
};
