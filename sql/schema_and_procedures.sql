-- 1. Create WordPress-style Core Content Table
-- Stores pages ('about'), resume items ('experience'), and hobbies ('hobby')
CREATE TABLE IF NOT EXISTS site_posts (
    ID BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_title VARCHAR(255) NOT NULL,
    post_content LONGTEXT NOT NULL,
    post_excerpt TEXT,
    post_type VARCHAR(20) NOT NULL DEFAULT 'page', -- 'about', 'experience', 'hobby'
    post_status VARCHAR(20) NOT NULL DEFAULT 'publish',
    menu_order INT NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_type_status (post_type, post_status, menu_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Create WordPress-style Key-Value Metadata Table
-- Stores custom fields like 'headline', 'email', 'organization', 'date_range', 'tag', etc.
CREATE TABLE IF NOT EXISTS site_postmeta (
    meta_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id BIGINT UNSIGNED NOT NULL,
    meta_key VARCHAR(255) NOT NULL,
    meta_value LONGTEXT,
    INDEX idx_post_id (post_id),
    INDEX idx_meta_key (meta_key(191)),
    CONSTRAINT fk_postmeta_post FOREIGN KEY (post_id) 
        REFERENCES site_posts(ID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Create a table for saved URLs
CREATE TABLE IF NOT EXISTS links (
    link_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    link_title VARCHAR(255) NOT NULL,
    url VARCHAR(2048) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Stored Procedures to Retrieve Data
DELIMITER $$

-- Procedure A: Fetch published posts by post_type along with flattened common meta keys
DROP PROCEDURE IF EXISTS sp_get_posts_by_type$$
CREATE PROCEDURE sp_get_posts_by_type(IN p_post_type VARCHAR(20))
BEGIN
    SELECT 
        p.ID,
        p.post_title,
        p.post_content,
        p.post_excerpt,
        p.menu_order,
        MAX(CASE WHEN pm.meta_key = 'headline' THEN pm.meta_value END) AS headline
    FROM site_posts p
    LEFT JOIN site_postmeta pm ON p.ID = pm.post_id
    WHERE p.post_type = p_post_type 
      AND p.post_status = 'publish'
    GROUP BY p.ID, p.post_title, p.post_content, p.post_excerpt, p.menu_order
    ORDER BY p.menu_order ASC, p.ID DESC;
END$$

-- Procedure B: Fetch a single post and all its raw key-value metadata by ID
DROP PROCEDURE IF EXISTS sp_get_post_detail$$
CREATE PROCEDURE sp_get_post_detail(IN p_post_id BIGINT UNSIGNED)
BEGIN
    SELECT ID, post_title, post_content, post_excerpt, post_type
    FROM site_posts
    WHERE ID = p_post_id AND post_status = 'publish';

    SELECT meta_key, meta_value
    FROM site_postmeta
    WHERE post_id = p_post_id;
END$$

-- Procedure C: Fetch all saved URLs
DROP PROCEDURE IF EXISTS sp_get_links$$
CREATE PROCEDURE sp_get_links()
BEGIN
    SELECT link_id, link_title, url
    FROM links
    ORDER BY link_id;
END$$

-- Procedure D: Fetch one saved URL by ID
DROP PROCEDURE IF EXISTS sp_get_link_by_id$$
CREATE PROCEDURE sp_get_link_by_id(IN p_link_id BIGINT UNSIGNED)
BEGIN
    SELECT link_id, link_title, url
    FROM links
    WHERE link_id = p_link_id;
END$$

DROP PROCEDURE IF EXISTS sp_get_link_by_title$$
CREATE PROCEDURE sp_get_link_by_title(IN p_link_title VARCHAR(255))
BEGIN
    SELECT link_id, link_title, url
    FROM links
    WHERE link_title = p_link_title;
END$$


