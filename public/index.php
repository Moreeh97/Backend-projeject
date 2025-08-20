<?php
// Simple PSR-4-ish autoloader for App\*
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) === 0) {
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file = __DIR__ . '/../app/' . $relative . '.php';
        if (file_exists($file)) require $file;
    }
});

// Create router and include all routes
$router = new App\Core\Router();
require __DIR__ . '/../routes/web.php';


// Dispatch current request
$uri = str_replace('/mvc_project', '', $_SERVER['REQUEST_URI']);
$router->dispatch($_SERVER['REQUEST_METHOD'], $uri);




// require_once __DIR__ . '/../app/config/config.php';
// require_once __DIR__ . '/../app/core/app.php';
// require_once __DIR__ . '/../app/core/Response.php';
// require_once __DIR__ . '/../app/core/Helpers.php';

// Helpers::cors(); // CORS لكل الطلبات

// $db = Database::connection();

// require_once __DIR__ . '/../app/controllers/EmployeeController.php';
// require_once __DIR__ . '/../app/controllers/LeaveController.php';
// require_once __DIR__ . '/../app/controllers/HealthController.php';

// $method = $_SERVER['REQUEST_METHOD'];
// $uri = strtok($_SERVER['REQUEST_URI'], '?'); // بدون query string
// // توقع أن الـ API تحت /api/*
// $base = rtrim(BASE_URL, '/'); // /api
// $path = preg_replace('#^' . preg_quote($base, '#') . '#', '', $uri);
// $path = '/' . ltrim($path, '/');

// if ($path === '/' || $path === '') {
//   Response::json(['name'=>'Employee API', 'version'=>'1.0']);
// }

// try {
//   // Health
//   if ($method === 'GET' && $path === '/health') {
//     (new HealthController())->ping();
//   }

//   // Employees
//   if ($path === '/employees' && $method === 'GET') {
//     (new EmployeeController($db))->index();
//   }
//   if (preg_match('#^/employees/(\d+)$#', $path, $m) && $method === 'GET') {
//     (new EmployeeController($db))->show((int)$m[1]);
//   }
//   if ($path === '/employees' && $method === 'POST') {
//     (new EmployeeController($db))->store();
//   }
//   if (preg_match('#^/employees/(\d+)$#', $path, $m) && in_array($method, ['PUT','PATCH'])) {
//     (new EmployeeController($db))->update((int)$m[1]);
//   }
//   if (preg_match('#^/employees/(\d+)/restore$#', $path, $m) && $method === 'PATCH') {
//     (new EmployeeController($db))->restore((int)$m[1]);
//   }
//   if (preg_match('#^/employees/(\d+)$#', $path, $m) && $method === 'DELETE') {
//     (new EmployeeController($db))->softDelete((int)$m[1]);
//   }
//   if (preg_match('#^/employees/(\d+)/force$#', $path, $m) && $method === 'DELETE') {
//     (new EmployeeController($db))->forceDelete((int)$m[1]);
//   }
//   if ($path === '/trash' && $method === 'GET') {
//     (new EmployeeController($db))->trash();
//   }
//   if ($path === '/summary' && $method === 'GET') {
//     (new EmployeeController($db))->summary();
//   }

//   // Leaves
//   if ($path === '/leaves' && $method === 'GET') {
//     (new LeaveController($db))->index();
//   }
//   if ($path === '/leaves' && $method === 'POST') {
//     (new LeaveController($db))->store();
//   }
//   if (preg_match('#^/leaves/(\d+)$#', $path, $m) && $method === 'DELETE') {
//     (new LeaveController($db))->delete((int)$m[1]);
//   }
//   if (preg_match('#^/leaves/(\d+)/status$#', $path, $m) && $method === 'PATCH') {
//     (new LeaveController($db))->setStatus((int)$m[1]);
//   }

//   Response::error('Endpoint not found: ' . $path, 404);

// } catch (Throwable $e) {
//   if (APP_DEBUG) {
//     Response::error($e->getMessage(), 500);
//   } else {
//     Response::error('Server error', 500);
//   }
// }
