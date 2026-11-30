<?php
namespace Coins;

use Omeka\Module\AbstractModule;
use Laminas\EventManager\Event;
use Laminas\EventManager\SharedEventManagerInterface;

/**
 * COinS
 *
 * @copyright Copyright 2007-2012 Roy Rosenzweig Center for History and New Media
 * @license http://www.gnu.org/licenses/gpl-3.0.txt GNU GPLv3
 */

/**
 * The COinS module.
 */
class Module extends AbstractModule
{
    public function getConfig()
    {
        return include __DIR__ . '/config/module.config.php';
    }

    public function attachListeners(SharedEventManagerInterface $sharedEventManager)
    {
        // The controllers of DigitalObject are attached even when the module is
        // not installed: the identifiers are never triggered then.
        $controllers = [
            'Omeka\Controller\Site\Item',
            'Omeka\Controller\Admin\Item',
            'DigitalObject\Controller\Site\DigitalObject',
            'DigitalObject\Controller\Admin\DigitalObject',
        ];
        foreach ($controllers as $controller) {
            $sharedEventManager->attach(
                $controller,
                'view.show.after',
                [$this, 'displayCoinsShow']
            );
            $sharedEventManager->attach(
                $controller,
                'view.browse.after',
                [$this, 'displayCoinsBrowse']
            );
        }
    }

    public function displayCoinsShow(Event $event)
    {
        $view = $event->getTarget();
        $resource = $view->resource ?: $view->item;
        if ($resource) {
            echo $view->coins($resource);
        }
    }

    public function displayCoinsBrowse(Event $event)
    {
        $view = $event->getTarget();
        echo $view->coins($view->resources ?: ($view->items ?: []));
    }
}
