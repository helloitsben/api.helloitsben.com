<?php

namespace App\Models;
    /**
     * Class representing a SitePost entity.
     */
    class SitePost {
        public function __construct(
            public int $id,
            public string $postTitle,
            public string $postContent,
            public string $postExcerpt,
            public int $menuOrder,
            public string $headline           
        ) {}
    }

?>