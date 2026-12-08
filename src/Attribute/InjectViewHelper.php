<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Attribute;

use Attribute;

#[Attribute(
    Attribute::TARGET_METHOD | Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE
)]
final class InjectViewHelper extends AbstractInjectPluginManager
{
    public const string PLUGIN_MANAGER = 'ViewHelperManager';
}
