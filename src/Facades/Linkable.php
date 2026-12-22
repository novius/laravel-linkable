<?php

namespace Novius\LaravelLinkable\Facades;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Facade;
use Novius\LaravelLinkable\Service\LinkableService;

/**
 * @method static Collection<int, class-string<Model>> models()
 * @method static void addModels(array<int, class-string<Model>> $classes)
 * @method static void addRoutes(array<string, string> $routes)
 * @method static Collection<int|string, string> groups(array<int, string> $classes = [])
 * @method static Collection<int, array{id: mixed, type: string, group: string, label: mixed}> links(array<int, string> $classes = [], ?string $locale = null, ?string $search = null)
 * @method static string|null getLink(string $key)
 * @method static array{id: mixed, type: string, group: string, label: mixed}|null getLinkOption(string $key)
 * @method static void setRouteCallback(Closure $callback)
 * @method static string|null route(string $name, array<string, mixed> $parameters = [], ?string $locale = null)
 * @method static void setHasRouteCallback(Closure $callback)
 * @method static bool hasRoute(string $name, ?string $locale = null)
 * @method static string|null getModelLocaleColumn(Model|string $model)
 * @method static string|null getModelLocale(Model|string $model)
 *
 * @mixin  LinkableService
 */
class Linkable extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return LinkableService::class;
    }
}
