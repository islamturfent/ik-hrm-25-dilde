<?php
/**
 * App — Front Controller / Router
 * Matches HTTP method + URL path to controller methods.
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
class App
{
    /** @var array<string, array<string, array{controller:string,method:string,middleware:string[]}>> */
    private array $routes = [];

    /** Base path prefix (e.g. "/ik" when installed in a subdirectory) */
    private string $basePath = '';

    public function __construct()
    {
        // Detect sub-directory installation automatically
        $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $this->basePath = rtrim(dirname($script), '/\\');
        if ($this->basePath === '/') $this->basePath = '';
    }

    /** Register a GET route */
    public function get(string $route, string $controller, string $method, array $middleware = []): void
    {
        $this->addRoute('GET', $route, $controller, $method, $middleware);
    }

    /** Register a POST route */
    public function post(string $route, string $controller, string $method, array $middleware = []): void
    {
        $this->addRoute('POST', $route, $controller, $method, $middleware);
    }

    private function addRoute(string $httpMethod, string $route, string $controller, string $method, array $middleware): void
    {
        $this->routes[$httpMethod][$route] = [
            'controller' => $controller,
            'method'     => $method,
            'middleware' => $middleware,
        ];
    }

    /** Dispatch the current request */
    public function run(): void
    {
        $httpMethod = $_SERVER['REQUEST_METHOD'];
        if ($httpMethod === 'HEAD') {
            $httpMethod = 'GET';
        }
        $uri        = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        // Strip base path prefix
        if ($this->basePath !== '' && str_starts_with($uri, $this->basePath)) {
            $uri = substr($uri, strlen($this->basePath));
        }

        // Normalise
        $uri = '/' . trim($uri, '/');

        $routes = $this->routes[$httpMethod] ?? [];

        foreach ($routes as $route => $handler) {
            // Convert {param} placeholders to named capture groups
            $pattern = preg_replace('/\{([^}]+)\}/', '(?P<$1>[^/]+)', $route);
            $pattern = '#^' . $pattern . '$#u';

            if (preg_match($pattern, $uri, $matches)) {
                // Extract only named (string-keyed) captures
                $params = array_filter(
                    $matches,
                    fn($k) => is_string($k),
                    ARRAY_FILTER_USE_KEY
                );

                // Run middleware stack
                foreach ($handler['middleware'] as $mwClass) {
                    $mw = new $mwClass();
                    $mw->handle();
                }

                // Autoload controller
                $controllerFile = ROOT . '/app/controllers/' . $handler['controller'] . '.php';
                if (!file_exists($controllerFile)) {
                    $this->abort(500, 'Controller not found: ' . $handler['controller']);
                    return;
                }
                require_once $controllerFile;

                $ctrl   = new $handler['controller']();
                $action = $handler['method'];

                if (!method_exists($ctrl, $action)) {
                    $this->abort(500, 'Method not found: ' . $action);
                    return;
                }

                $ctrl->$action(...array_values($params));
                return;
            }
        }

        // No route matched
        $this->abort(404);
    }

    /** Render an HTTP error page */
    private function abort(int $code, string $message = ''): void
    {
        http_response_code($code);
        $errorFile = ROOT . '/views/errors/' . $code . '.php';
        if (file_exists($errorFile)) {
            require $errorFile;
        } else {
            echo "<h1>Error {$code}</h1><p>{$message}</p>";
        }
    }
}
