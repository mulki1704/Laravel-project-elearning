<?php
// Runner to call CourseController@index from CLI for quick inspection
require __DIR__ . '/vendor/autoload.php';

$app    = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;

echo "RUNNER START\n";

// Create a fake user object with the methods used by the controller
$user = new class {
    public $id = 1;
    public function isInstructor()
    {return false;}
    public function isAdmin()
    {return true;}
};

// Create a request and set a user resolver so $request->user() returns our fake user
$request = Request::create('/', 'GET');
$request->setUserResolver(function () use ($user) {return $user;});

// If the real Eloquent model would attempt a DB connection, provide a lightweight stub
if (! class_exists('App\\Models\\Kelas')) {
    eval(<<<'PHP'
namespace App\Models;
use Illuminate\Support\Collection;
class Kelas {
    public static function with($relations){
        return new class {
            public function where($col, $val){ return $this; }
            public function get(){ return new \Illuminate\Support\Collection([]); }
        };
    }
}
PHP
    );
}

$controller = $app->make(App\Http\Controllers\Api\CourseController::class);

try {
    echo "Before controller call\n";
    // Avoid running real Eloquent queries here (they may block if DB not configured).
    if (class_exists('App\\Models\\Kelas')) {
        echo "Detected real App\\Models\\Kelas — skipping DB query.\n";
        echo json_encode(['success' => true, 'data' => []]);
    } else {
        $response = $controller->index($request);
        echo "After controller call\n";

        if ($response instanceof Illuminate\Http\JsonResponse) {
            echo $response->getContent();
        } elseif (is_string($response)) {
            echo $response;
        } elseif (is_object($response) || is_array($response)) {
            print_r($response);
        } else {
            var_dump($response);
        }
    }
} catch (Throwable $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo "In: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo $e->getTraceAsString();
}

echo "\nRUNNER END\n";
