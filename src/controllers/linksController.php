<?php
namespace Src\Controllers;
use system\StoredProcGateways;

class LinksController {
    private $storedProcGateways;
    private $db;
    private $requestMethod;

    public function __construct($dbConnection, $requestMethod, $userId) {
        $this->storedProcGateways = new StoredProcGateways($dbConnection);
        $this->requestMethod = $requestMethod;
    }

    public function processRequest() {
        switch ($this->requestMethod) {
            case 'GET':
                $response = $this->getLinks();
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }

        header($response['status_code_header']);
        if ($response['body']) {
            echo $response['body'];
        }
    }
    public function getLinks() {
        $result = $this->storedProcGateways->callProcedure('sp_get_links');
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode($result);
        return $response;
        
    }

    public function getLinkById($linkId) {
        $result = $this->storedProcGateways->callProcedure('sp_get_link_by_id', [$linkId]);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode($result);
        return $response;
    }

    public function getLinkByTitle($linkTitle) {
        $result = $this->storedProcGateways->callProcedure('sp_get_link_by_title', [$linkTitle]);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode($result);
        return $response;
    }

    private function notFoundResponse()
    {
        $response['status_code_header'] = 'HTTP/1.1 404 Not Found';
        $response['body'] = null;
        return $response;
    }
}

?>