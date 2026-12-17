<?php
namespace App\Controllers;

use App\DatabaseUtil\StoredProcGateways;
use App\Models\Link;


class LinksController {
    private $storedProcGateways;
    private $db;
    private $requestMethod;

    public function __construct($dbConnection) {
        $this->storedProcGateways = new StoredProcGateways($dbConnection);
    }

    public function getLinks() {
        $result = $this->storedProcGateways->callProcedure('sp_get_links');

        foreach ($result as $row) {
            $links[] = new Link($row['link_id'], $row['link_title'], $row['url']);            
        } 

        return $links;        
    }

    public function getLinkById($linkId) {
        $result = $this->storedProcGateways->callProcedure('sp_get_link_by_id', [$linkId]);
         
        foreach ($result as $row) {
            $links[] = new Link($row['link_id'], $row['link_title'], $row['url']);
        }
        
        if($links) {
            return $links[0]; // Return the first link if found
        } else {
            return null; // Return null if no link found
        }
    }

    public function getLinkByTitle($linkTitle) {
        $result = $this->storedProcGateways->callProcedure('sp_get_link_by_title', [$linkTitle]);

        foreach ($result as $row) { 
            $links[] = new Link($row['link_id'], $row['link_title'], $row['url']);
        }

       if($links) {
            return $links[0]; // Return the first link if found
        } else {
            return null; // Return null if no link found
        }
    }
}

?>