<?php

namespace App\Factory;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use Dotenv\Dotenv;

use App\Controllers\LinksController;
use App\Controllers\SitePostController;
use App\DatabaseUtil\DatabaseConnector;
use App\DatabaseUtil\StoredProcGateways;
use App\Models\Link;
use App\Models\SitePost;


class Api{
    public function __construct() {}

    public function run(): void
    {
        // Application boot logic

        // Load environment variables
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
        $dotenv->safeLoad();

        //load database connection
        $dbConnection = (new DatabaseConnector($_ENV['DB_HOST'], $_ENV['DB_PORT'], $_ENV['DB_NAME'], $_ENV['DB_USER'], $_ENV['DB_PW']))->getConnection();

        //slim framework entrypoint
        $app = AppFactory::create();

        //setup error handling middleware
        $app->addRoutingMiddleware();


        //register default default ack route
        $app->get('/', function (Request $request, Response $response, $args) {
            $response->getBody()->write("Ack");
            return $response;
        });

        //register api routes
        $app = $this->registerSitePostRoutes($app, $dbConnection);
        $app = $this->registerLinkRoutes($app, $dbConnection);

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

    }

    /**
     * Register routes for links.
     *
     * @param \Slim\App $app The Slim application instance.
     * @param \PDO $dbConnection The database connection instance.
     */
    private function registerLinkRoutes($app, $dbConnection) {
         // Register routes for links
        $app->get('/links', function (Request $request, Response $response, $args) use ($dbConnection) {
            $links = [];

            try {
                $linksController = new LinksController($dbConnection);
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
                $linksController = new LinksController($dbConnection);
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
                $linksController = new LinksController($dbConnection);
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

        return $app;
    }

    /**
     * Register routes for site posts.
     *
     * @param \Slim\App $app The Slim application instance.
     * @param \PDO $dbConnection The database connection instance.
     */
    private function registerSitePostRoutes($app, $dbConnection) {
        //register routes for site posts
        $app->get('/about', function (Request $request, Response $response, $args) use ($dbConnection) {
            $sitePosts = [];
            try {
                $sitePostController = new SitePostController($dbConnection);
                $sitePosts = $sitePostController->getSitePostsByType('about');
            } catch (Throwable $e) {
                $response->getBody()->write(json_encode(['error' => 'Unable to retrieve site post']));
                return $response
                    ->withStatus(404)
                    ->withHeader('Content-Type', 'application/json');
            }

            $response->getBody()->write(json_encode($sitePosts));

            return $response->withHeader('Content-Type', 'application/json');
        });

        $app->get('/experience', function (Request $request, Response $response, $args) use ($dbConnection) {
            $sitePosts = [];
            try {
                $sitePostController = new SitePostController($dbConnection);
                $sitePosts = $sitePostController->getSitePostsByType('experience');
            } catch (Throwable $e) {
                $response->getBody()->write(json_encode(['error' => 'Unable to retrieve site post']));
                return $response
                    ->withStatus(404)
                    ->withHeader('Content-Type', 'application/json');
            }

            $response->getBody()->write(json_encode($sitePosts));

            return $response->withHeader('Content-Type', 'application/json');
        });

        $app->get('/hobby', function (Request $request, Response $response, $args) use ($dbConnection) {
            $sitePosts = [];
            try {
                $sitePostController = new SitePostController($dbConnection);
                $sitePosts = $sitePostController->getSitePostsByType('hobby');
            } catch (Throwable $e) {
                $response->getBody()->write(json_encode(['error' => 'Unable to retrieve site post']));
                return $response
                    ->withStatus(404)
                    ->withHeader('Content-Type', 'application/json');
            }

            $response->getBody()->write(json_encode($sitePosts));

            return $response->withHeader('Content-Type', 'application/json');
        });

        return $app;
    }

}
?>