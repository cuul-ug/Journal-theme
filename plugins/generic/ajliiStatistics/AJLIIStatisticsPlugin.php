<?php

use PKP\plugins\GenericPlugin;
use PKP\plugins\Hook;

class AJLIIStatisticsPlugin extends GenericPlugin
{
    public function register($category, $path, $mainContextId = null)
    {
        $success = parent::register($category, $path, $mainContextId);
        if ($success && $this->getEnabled($mainContextId)) {
            Hook::add('LoadHandler', [$this, 'setPageHandler']);
        }
        return $success;
    }

    public function getDisplayName()
    {
        return __('plugins.generic.ajliiStatistics.displayName');
    }

    public function getDescription()
    {
        return __('plugins.generic.ajliiStatistics.description');
    }

    public function setPageHandler($hookName, $args)
    {
        $page = &$args[0];
        $handler = &$args[3];
        if ($page !== 'statistics') {
            return false;
        }

        $handlerFile = dirname(__DIR__, 2) . '/themes/ajlii/StatisticsHandler.inc.php';
        if (!is_file($handlerFile)) {
            throw new \RuntimeException('The AJLII statistics handler is missing from the installed theme.');
        }

        require_once $handlerFile;
        $handler = new AJLIIStatisticsHandler();
        return true;
    }
}
