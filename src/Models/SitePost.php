<?php

namespace App\Models;
    /**
     * Class representing a SitePost entity.
     */
    class SitePost {
        private $ID;
        private $post_title;
        private $post_content;
        private $post_excerpt;
        private $post_type;
        private $post_status;
        private $menu_order;
        private $created_at;
        private $updated_at;

        public function __construct(
            int $id,
            string $postTitle,
            string $postContent,
            string $postExcerpt,
            string $postType,
            string $postStatus,
            int $menuOrder,
            datetime $createdAt,
            datetime $updatedAt
        ) {}
    }

?>