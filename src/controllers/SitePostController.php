<?php
namespace App\Controllers;

use App\DatabaseUtil\StoredProcGateways;
use App\Controllers\LinksController;
use App\Models\SitePost;
use App\Models\SitePostMeta;
use App\Models\Link;

class SitePostController {
    private $storedProcGateways;
    private $db;
    public function __construct($dbConnection) {
        $this->db = $dbConnection;
        $this->storedProcGateways = new StoredProcGateways($dbConnection);
    }

    /**
     * Get a site post by its type.
     *
     * @param string $postType The type of the post to retrieve.
     * @return SitePost|null The SitePost object if found, or null if not found.
     *
     * @throws Exception If an error occurs while retrieving the post.
     */

    public function getSitePostsByType($postType) {
        
        $posts = [];
        $linksCache = [];
        
        // Call the stored procedure to get posts by type
        $result = $this->storedProcGateways->callProcedure('sp_get_posts_by_type', [$postType]);

        //get the links cache
        $linksCache = $this->getLinkCache();

        if (count($result) > 0) {
            
            foreach ($result as $row) {
                $posts[] = new SitePost($row['ID'], 
                    $row['post_title'] ?? '', 
                    $this->replaceLinkPlaceholders($row['post_content'] ?? '', $linksCache),
                    $row['post_excerpt'] ?? '', 
                    $row['menu_order'] ?? 0, 
                    $row['headline'] ?? '');
            }
            
        } else {
            return null; // Return null if no post found
        }
        
        return $posts;
    }

    /**
     * Get the cached links from the database.
     *
     * @return array An array of Link objects representing the cached links.
     */
    private function getLinkCache() {
        $linksCache;
        $linksController = new LinksController($this->db);
        $linksCache = $linksController->getLinks();

        return $linksCache;
    }

    /**
     * Replace link placeholders in the content with actual URLs from the links cache.
     *
     * @param string $content The content containing link placeholders.
     * @param array $linksCache An array of Link objects representing the cached links.
     * @return string The content with link placeholders replaced by actual URLs.
     */
    private function replaceLinkPlaceholders($content, $linksCache) {

        if($linksCache === null || empty($linksCache) || empty($content) ) {
            return $content; // Return original content if no links are available
        }

        // Replace link placeholders in the content with actual URLs
        foreach ($linksCache as $link) {
            $placeholder = '{{' . $link->linkTitle . '}}';
            $formattedLink = '<a href="' . $link->url . '" target="_blank">' . $link->linkTitle . '</a>';

            $content = str_replace($placeholder, $formattedLink, $content);
        }

        return $content;
    }
}

?>
