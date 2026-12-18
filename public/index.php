<?php
require __DIR__ . '/../vendor/autoload.php';

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use App\DatabaseUtil\DatabaseConnector;
use App\DatabaseUtil\StoredProcGateways;
use App\Models\Link;
use App\Models\SitePost;


// Load environment variables from .env file
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

//load database connection
$dbConnection = (new DatabaseConnector($_ENV['DB_HOST'], $_ENV['DB_PORT'], $_ENV['DB_NAME'], $_ENV['DB_USER'], $_ENV['DB_PW']))->getConnection();

//slim framework entrypoint
$app = AppFactory::create();

//setup error handling middleware
$app->addRoutingMiddleware();

//default ack route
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

$app->get('/link/{id}', function (Request $request, Response $response, $args) use ($dbConnection) {
    $link = [];

    try {
        $linksController = new App\Controllers\LinksController($dbConnection);
        $link = $linksController->getLinkById($args['id']);
    } catch (Throwable $e) {
        $response->getBody()->write(json_encode(['error' => 'Unable to retrieve link']));
        return $response
            ->withStatus(500)
            ->withHeader('Content-Type', 'application/json');
    }

    $response->getBody()->write(json_encode($link));

    return $response->withHeader('Content-Type', 'application/json');
});

$app->get('/link/title/{name}', function (Request $request, Response $response, $args) use ($dbConnection) {
    $link = [];

    try {
        $linksController = new App\Controllers\LinksController($dbConnection);
        $link = $linksController->getLinkByTitle($args['name']);
    } catch (Throwable $e) {
        $response->getBody()->write(json_encode(['error' => 'Unable to retrieve link']));
        return $response
            ->withStatus(500)
            ->withHeader('Content-Type', 'application/json');
    }

    $response->getBody()->write(json_encode($link));

    return $response->withHeader('Content-Type', 'application/json');
});

//register routes for site posts
$app->get('/about', function (Request $request, Response $response, $args) use ($dbConnection) {
    $sitePosts = [];
    try {
        $sitePostController = new App\Controllers\SitePostController($dbConnection);
        $sitePosts = $sitePostController->getSitePostsByType('about');
    } catch (Throwable $e) {
        $response->getBody()->write(json_encode(['error' => 'Unable to retrieve site post']));
        return $response
            ->withStatus(500)
            ->withHeader('Content-Type', 'application/json');
    }

    $response->getBody()->write(json_encode($sitePosts));

    return $response->withHeader('Content-Type', 'application/json');
});

$app->get('/experience', function (Request $request, Response $response, $args) use ($dbConnection) {
    $sitePosts = [];
    try {
        $sitePostController = new App\Controllers\SitePostController($dbConnection);
        $sitePosts = $sitePostController->getSitePostsByType('experience');
    } catch (Throwable $e) {
        $response->getBody()->write(json_encode(['error' => 'Unable to retrieve site post']));
        return $response
            ->withStatus(500)
            ->withHeader('Content-Type', 'application/json');
    }

    $response->getBody()->write(json_encode($sitePosts));

    return $response->withHeader('Content-Type', 'application/json');
});

$app->get('/hobby', function (Request $request, Response $response, $args) use ($dbConnection) {
    $sitePosts = [];
    try {
        $sitePostController = new App\Controllers\SitePostController($dbConnection);
        $sitePosts = $sitePostController->getSitePostsByType('hobby');
    } catch (Throwable $e) {
        $response->getBody()->write(json_encode(['error' => 'Unable to retrieve site post']));
        return $response
            ->withStatus(500)
            ->withHeader('Content-Type', 'application/json');
    }

    $response->getBody()->write(json_encode($sitePosts));

    return $response->withHeader('Content-Type', 'application/json');
});

/**
 * Add Error Middleware
 *
 * @param bool                  $displayErrorDetails -> Should be set to false in production
 * @param bool                  $logErrors -> Parameter is passed to the default ErrorHandler
 * @param bool                  $logErrorDetails -> Display error details in error log
 * @param LoggerInterface|null  $logger -> Optional PSR-3 Logger  
 *
 * Note: This middleware should be added last. It will not handle any exceptions/errors
 * for middleware added after it.
 */
$errorMiddleware = $app->addErrorMiddleware(false, true, true);

// start the Slim application
$app->run();
?>