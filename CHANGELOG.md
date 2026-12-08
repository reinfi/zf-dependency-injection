## Changelog
### v8.0.0
- added support for PHP 8.5 and 8.6
- removed deprecated YAML support, use attributes or autowiring instead
- removed deprecated annotation support, use attributes instead (migration via provided rector set)
- removed archived laminas-mvc: the cache warmup script now boots a plain service manager from the given config file
- added injection attributes for (promoted) constructor parameters
- `laminas/laminas-config` is now a direct dependency (was pulled in transitively by laminas-mvc); support for `Laminas\Config\Config` values in `InjectConfig` is deprecated and will be removed in 9.0.0
- upgraded dev tooling: PHPUnit 13, rector 2.9, ecs 13.3, code modernization pass

### v7.1.0
- added rector set to upgrade from annotations to attributes
### v7.0.0
- minimum required PHP version 8.3, support for PHP 8.4
- annotations will be deprecated, use attributes instead
- YAML configuration will be deprecated, use attributes or autowiring instead
### v6.0.0
- minimum required PHP version 8.1
- added return types where possible
### v5.5.0
- extractor configuration can now contain an array of extractors 
### v5.0.0
- deprecated PHP 7.3
- add PHP 8.1
- add type hints
- increase PHPStan level 
### v4.3.0
- support PHP8
- removed dependency of laminas/laminas-cache
- cache requires now PSR-16 interface
- changed cache key configuration to be retrieved from container or callable
