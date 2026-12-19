<?php

namespace App\Models;

    /**
     * Class representing a Link entity.
     */
    class Link {        
        public function __construct(
            public int $linkId,
            public string $linkTitle,
            public string $url
        ){}
    }
?>