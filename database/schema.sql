CREATE TABLE IF NOT EXISTS categories (
    id          SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    slug        VARCHAR(50)  NOT NULL UNIQUE,
    name_th     VARCHAR(100) NOT NULL,
    image       VARCHAR(100) NOT NULL,
    sort_order  SMALLINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS menu_items (
    id                 INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    category_id        SMALLINT UNSIGNED NOT NULL,
    slug               VARCHAR(80)   NOT NULL UNIQUE,
    name_th            VARCHAR(150)  NOT NULL,
    name_en            VARCHAR(150)  NOT NULL DEFAULT '',
    description_th     VARCHAR(500)  NOT NULL DEFAULT '',
    price              DECIMAL(8,2)  NOT NULL,
    image              VARCHAR(100)  NOT NULL,
    is_available       BOOLEAN       NOT NULL DEFAULT TRUE,
    sort_order         SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    -- NULL means the item is not shown in that Home Page section.
    recommended_order  SMALLINT UNSIGNED NULL,
    popular_order      SMALLINT UNSIGNED NULL,
    CONSTRAINT fk_menu_items_category FOREIGN KEY (category_id) REFERENCES categories (id),
    CONSTRAINT chk_menu_items_price CHECK (price >= 0),
    INDEX idx_menu_items_category (category_id, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS users (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(150) NOT NULL,
    -- Emails are ASCII and compared without case, so one address cannot have two accounts.
    email          VARCHAR(254) CHARACTER SET ascii COLLATE ascii_general_ci NOT NULL UNIQUE,
    phone          VARCHAR(20)  NULL,
    password_hash  VARCHAR(255) NOT NULL,
    created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Failed logins only, used to slow down password guessing.
CREATE TABLE IF NOT EXISTS login_attempts (
    id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    attempt_key   CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    attempted_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_attempts_key (attempt_key, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
