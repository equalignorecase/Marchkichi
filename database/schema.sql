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
    role           ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    password_hash  VARCHAR(255) NOT NULL,
    created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS user_addresses (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id        INT UNSIGNED NOT NULL,
    label          VARCHAR(50)  NOT NULL DEFAULT '',
    recipient      VARCHAR(150) NOT NULL,
    phone          VARCHAR(20)  NOT NULL,
    house_no       VARCHAR(50)  NOT NULL,
    building       VARCHAR(150) NOT NULL DEFAULT '',
    street         VARCHAR(150) NOT NULL DEFAULT '',
    subdistrict    VARCHAR(100) NOT NULL,
    district       VARCHAR(100) NOT NULL,
    province       VARCHAR(100) NOT NULL,
    postcode       CHAR(5)      NOT NULL,
    delivery_note  VARCHAR(200) NOT NULL DEFAULT '',
    is_default     BOOLEAN      NOT NULL DEFAULT FALSE,
    created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_addresses_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    INDEX idx_user_addresses_user (user_id, is_default, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Failed logins only, used to slow down password guessing.
CREATE TABLE IF NOT EXISTS login_attempts (
    id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    attempt_key   CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    attempted_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_attempts_key (attempt_key, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- The delivery status is not stored: the website works it out from confirmed_at and order_minutes in config/restaurant.php.
CREATE TABLE IF NOT EXISTS orders (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    reference       CHAR(10) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
    user_id         INT UNSIGNED NOT NULL,
    -- One value per checkout form, so sending the same form twice cannot make two orders.
    checkout_token  CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
    recipient       VARCHAR(150) NOT NULL,
    phone           VARCHAR(20)  NOT NULL,
    house_no        VARCHAR(50)  NOT NULL,
    building        VARCHAR(150) NOT NULL DEFAULT '',
    street          VARCHAR(150) NOT NULL DEFAULT '',
    subdistrict     VARCHAR(100) NOT NULL,
    district        VARCHAR(100) NOT NULL,
    province        VARCHAR(100) NOT NULL,
    postcode        CHAR(5)      NOT NULL,
    delivery_note   VARCHAR(200) NOT NULL DEFAULT '',
    subtotal        DECIMAL(10,2) NOT NULL,
    delivery_fee    DECIMAL(8,2)  NOT NULL,
    payment_method  ENUM('promptpay', 'cod') NOT NULL,
    payment_failed  BOOLEAN   NOT NULL DEFAULT FALSE,
    placed_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    qr_expires_at   TIMESTAMP NULL,
    paid_at         TIMESTAMP NULL,
    -- When the restaurant accepts the order: at once for cash, after payment for PromptPay.
    confirmed_at    TIMESTAMP NULL,
    -- 0..4 matching OrderRepository::STATUSES when managed by admin.
    status_step     TINYINT UNSIGNED NULL DEFAULT NULL,
    cancelled_at    TIMESTAMP NULL,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users (id),
    INDEX idx_orders_user (user_id, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Names and prices are copied, so an old order stays the same when the menu changes.
CREATE TABLE IF NOT EXISTS order_items (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    order_id      INT UNSIGNED NOT NULL,
    menu_item_id  INT UNSIGNED NULL,
    name_th       VARCHAR(150) NOT NULL,
    image         VARCHAR(100) NOT NULL,
    unit_price    DECIMAL(8,2) NOT NULL,
    quantity      SMALLINT UNSIGNED NOT NULL,
    note          VARCHAR(200) NOT NULL DEFAULT '',
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
    CONSTRAINT fk_order_items_menu_item FOREIGN KEY (menu_item_id) REFERENCES menu_items (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
