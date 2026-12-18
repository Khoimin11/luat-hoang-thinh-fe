<?php

function localized_route(string $name, array $parameters = [], bool $absolute = true): string
{
    return route((app()->isLocale('en') ? 'en.' : '').$name, $parameters, $absolute);
}
