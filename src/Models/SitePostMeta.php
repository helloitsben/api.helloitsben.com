<?php

namespace App\Models;

    /*
    * Class representing a SitePostMeta entity.
    */
    class SitePostMeta {
        public function __construct(
            int $metaId,
            int $postId,
            string $metaKey,
            string $metaValue
        ) {}
    }  

?>