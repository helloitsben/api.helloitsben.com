<?php
require __DIR__ . '/../vendor/autoload.php';

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use App\DatabaseUtil\DatabaseConnector;
use App\DatabaseUtil\StoredProcGateways;
use App\Models\Link;


// Load environment variables from .env file
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

//load database connection
$dbConnection = (new DatabaseConnector($_ENV['DB_HOST'], $_ENV['DB_PORT'], $_ENV['DB_NAME'], $_ENV['DB_USER'], $_ENV['DB_PW']))->getConnection();

//slim framework entrypoint
$app = AppFactory::create();

//default hello world route
$app->get('/', function (Request $request, Response $response, $args) {
    $response->getBody()->write("Ack");
    return $response;
});

// Register routes for links
$app->get('/links', function (Request $request, Response $response, $args) use ($dbConnection) {
    $links = [];

    try {
        $linksController = new App\Controllers\LinksController($dbConnection);
        $links = $linksController->getLinks();
    } catch (Throwable $e) {
        $response->getBody()->write(json_encode(['error' => 'Unable to retrieve links']));
        return $response
            ->withStatus(500)
            ->withHeader('Content-Type', 'application/json');
    }

    $response->getBody()->write(json_encode($links));

    return $response->withHeader('Content-Type', 'application/json');
});

// start the Slim application
$app->run();
?>