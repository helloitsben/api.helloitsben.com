<?php
namespace App\Controllers;

use App\DatabaseUtil\StoredProcGateways;
use App\Models\Link;


class LinksController {
    private $storedProcGateways;

    public function __construct($dbConnection) {
        $this->storedProcGateways = new StoredProcGateways($dbConnection);
    }

    /**
     * Get all links from the database.
     *
     * @return array An array of Link objects representing the links.
     */
    public function getLinks() {
        $result = $this->storedProcGateways->callProcedure('sp_get_links');

        foreach ($result as $row) {
            $links[] = new Link($row['link_id'], $row['link_title'], $row['url']);            
        } 

        return $links;        
    }

    /**
     * Get a link by its ID from the database.
     *
     * @param int $linkId The ID of the link to retrieve.
     * @return Link|null The Link object if found, or null if not found.
     */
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

    /**
     * Get a link by its title from the database.
     *
     * @param string $linkTitle The title of the link to retrieve.
     * @return Link|null The Link object if found, or null if not found.
     */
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
