<?php

namespace src\models;

/**
 * Class representing a Link entity.
 */
    class Link {
        private $link_id;
        private $link_title;
        private $url;

        public function __construct($link_id, $link_title, $url) {
            $this->link_id = $link_id;
            $this->link_title = $link_title;
            $this->url = $url;
        }

        public function getLinkId() {
            return $this->link_id;
        }

        public function getLinkTitle() {
            return $this->link_title;
        }

        public function getUrl() {
            return $this->url;
        }
    }

    /*
    * Class representing a SitePostMeta entity.
    */
    class SitePostMeta {
        private $meta_id;
        private $post_id;
        private $meta_key;
        private $meta_value;

        public function __construct($meta_id, $post_id, $meta_key, $meta_value) {
            $this->meta_id = $meta_id;
            $this->post_id = $post_id;
            $this->meta_key = $meta_key;
            $this->meta_value = $meta_value;
        }

        public function getMetaId() {
            return $this->meta_id;
        }

        public function getPostId() {
            return $this->post_id;
        }

        public function getMetaKey() {
            return $this->meta_key;
        }

        public function getMetaValue() {
            return $this->meta_value;
        }
    }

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

        public function __construct($ID, $post_title, $post_content, $post_excerpt, $post_type, $post_status, $menu_order, $created_at, $updated_at) {
            $this->ID = $ID;
            $this->post_title = $post_title;
            $this->post_content = $post_content;
            $this->post_excerpt = $post_excerpt;
            $this->post_type = $post_type;
            $this->post_status = $post_status;
            $this->menu_order = $menu_order;
            $this->created_at = $created_at;
            $this->updated_at = $updated_at;
        }

        public function getID() {
            return $this->ID;
        }

        public function getPostTitle() {
            return $this->post_title;
        }

        public function getPostContent() {
            return $this->post_content;
        }

        public function getPostExcerpt() {
            return $this->post_excerpt;
        }

        public function getPostType() {
            return $this->post_type;
        }

        public function getPostStatus() {
            return $this->post_status;
        }

        public function getMenuOrder() {
            return $this->menu_order;
        }

        public function getCreatedAt() {
            return $this->created_at;
        }

        public function getUpdatedAt() {
            return $this->updated_at;
        }
    }

?>