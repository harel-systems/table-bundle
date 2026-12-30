<?php

/*
 * This file is part of the TableBundle package.
 *
 * (c) Harel Systems
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Harel\TableBundle;

use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Harel\TableBundle\Column\EntityColumn;
use Harel\TableBundle\Service\Table;
use Harel\TableBundle\Service\TableBuilder;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_locator;

/**
 * @author Maxime Corteel <maxime.corteel@harelsystems.com>
 */
class TableBundle extends AbstractBundle
{
	public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->services()
            ->set('harel_table.column.entity', EntityColumn::class)
				->arg(0, service('doctrine.orm.entity_manager'))
				->arg(1, service(EventDispatcherInterface::class))
				->arg(2, service('translator'))
				->tag('table.column', array('key' => EntityColumn::class))
            ->set('harel_table.table_builder', TableBuilder::class)
				->arg(0, service('doctrine.orm.entity_manager'))
				->arg(1, tagged_locator('table.column', 'key'))
				->arg(2, tagged_locator('table.filter', 'key'))
            ->set('harel_table.table', Table::class)
				->call('setTableBuilder', [service('doctrine.orm.entity_manager')])
        ;
    }
}
