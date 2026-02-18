<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_controller_route_actions_reference_existing_methods(): void
    {
        $routes = Route::getRoutes();

        foreach ($routes as $route) {
            $action = (string) $route->getActionName();

            if ($action === 'Closure') {
                continue;
            }

            // Invokable controller action (e.g. EmailVerificationPromptController)
            if (! str_contains($action, '@')) {
                $class = $action;
                $method = '__invoke';

                $this->assertTrue(class_exists($class), "Route action class does not exist: {$class}");
                $this->assertTrue(method_exists($class, $method), "Route action method missing: {$class}@{$method}");
                continue;
            }

            [$class, $method] = explode('@', $action, 2);

            $this->assertTrue(class_exists($class), "Route action class does not exist: {$class}");
            $this->assertTrue(method_exists($class, $method), "Route action method missing: {$class}@{$method}");
        }
    }

    public function test_route_names_used_in_code_exist(): void
    {
        $defined = [];
        foreach (Route::getRoutes() as $route) {
            $name = $route->getName();
            if (is_string($name) && $name !== '') {
                $defined[$name] = true;
            }
        }

        $used = $this->scanForRouteNames();

        $missing = [];
        foreach ($used as $name => $_) {
            if (! isset($defined[$name])) {
                $missing[] = $name;
            }
        }

        sort($missing);

        $this->assertSame([], $missing, 'Missing route names: '.implode(', ', $missing));
    }

    /**
     * @return array<string, true>
     */
    private function scanForRouteNames(): array
    {
        $root = base_path();
        $directories = [
            $root.'/app',
            $root.'/resources/views',
            $root.'/routes',
        ];

        $names = [];
        // Only match:
        // - Global route() helper
        // - redirect()->route(...) usage
        //
        // Avoid false positives like:
        // - Notification::route('mail', ...)
        // - $request->route('token')
        $patterns = [
            "/(?<!->)(?<!::)(?<![A-Za-z0-9_])route\\(\\s*['\\\"]([^'\\\"]+)['\\\"]/m",
            "/redirect\\(\\)\\s*->\\s*route\\(\\s*['\\\"]([^'\\\"]+)['\\\"]/m",
        ];

        foreach ($directories as $dir) {
            if (! is_dir($dir)) {
                continue;
            }

            $it = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($it as $file) {
                /** @var \SplFileInfo $file */
                if (! $file->isFile()) {
                    continue;
                }

                $path = $file->getRealPath();
                if (! is_string($path)) {
                    continue;
                }

                // Only scan PHP/Blade files.
                if (! preg_match('/\\.(php|blade\\.php)$/', $path)) {
                    continue;
                }

                $contents = file_get_contents($path);
                if (! is_string($contents) || $contents === '') {
                    continue;
                }

                foreach ($patterns as $pattern) {
                    if (preg_match_all($pattern, $contents, $m) !== false) {
                        foreach ($m[1] as $name) {
                            $name = (string) $name;
                            if ($name === '') {
                                continue;
                            }
                            $names[$name] = true;
                        }
                    }
                }
            }
        }

        return $names;
    }
}
