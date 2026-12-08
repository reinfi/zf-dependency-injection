<?php

declare(strict_types=1);

namespace Reinfi\DependencyInjection\Annotation;

use Reinfi\DependencyInjection\Injection\ContainerTrait;

abstract class AbstractAnnotation implements AnnotationInterface
{
    use ContainerTrait;
}
