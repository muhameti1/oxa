<?php
/**
 * Component discovery & registry.
 *
 * Components are discovered by convention: any folder under /components/
 * that contains a `schema.json` and `template.php` is registered.
 *
 * The registry is the canonical source of truth that AI providers
 * call against. No globals, no hidden registrations.
 *
 * @package Oxa
 */

declare(strict_types=1);

namespace Oxa\Theme;

if (!defined('ABSPATH')) {
    exit;
}

final class ComponentLoader
{
    /** @var array<string,array{name:string,dir:string,schema:array,template:string,styles:?string}>|null */
    private static ?array $cache = null;

    /**
     * Return every registered component, keyed by component name.
     *
     * @return array<string,array{name:string,dir:string,schema:array,template:string,styles:?string}>
     */
    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $components = [];

        if (!is_dir(OXA_COMPONENTS_DIR)) {
            return self::$cache = [];
        }

        $iterator = new \DirectoryIterator(OXA_COMPONENTS_DIR);
        foreach ($iterator as $entry) {
            if (!$entry->isDir() || $entry->isDot()) {
                continue;
            }
            $name        = $entry->getFilename();
            $dir         = $entry->getPathname() . DIRECTORY_SEPARATOR;
            $schemaFile  = $dir . 'schema.json';
            $templateFile = $dir . 'template.php';
            $stylesFile  = $dir . 'styles.css';

            if (!is_file($schemaFile) || !is_file($templateFile)) {
                continue;
            }

            $schema = self::readSchema($schemaFile);
            if ($schema === null) {
                continue;
            }

            $components[$name] = [
                'name'     => $name,
                'dir'      => $dir,
                'schema'   => $schema,
                'template' => $templateFile,
                'styles'   => is_file($stylesFile) ? $stylesFile : null,
            ];
        }

        ksort($components);
        return self::$cache = $components;
    }

    /**
     * Lookup a single component by name.
     *
     * @return array{name:string,dir:string,schema:array,template:string,styles:?string}|null
     */
    public static function get(string $name): ?array
    {
        $all = self::all();
        return $all[$name] ?? null;
    }

    /**
     * Return just the schemas, in a shape suitable for serialization
     * to JSON for AI consumption.
     *
     * @return array<string,array>
     */
    public static function schemas(): array
    {
        return array_map(
            static fn(array $component): array => $component['schema'],
            self::all()
        );
    }

    /**
     * Reset the in-memory cache. Useful for tests.
     */
    public static function reset(): void
    {
        self::$cache = null;
    }

    private static function readSchema(string $file): ?array
    {
        $contents = file_get_contents($file);
        if ($contents === false) {
            return null;
        }
        $decoded = json_decode($contents, true);
        if (!is_array($decoded)) {
            return null;
        }
        return $decoded;
    }
}
