-- Esquema de base de datos (SQLite)

CREATE TABLE IF NOT EXISTS banners (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    kind          TEXT    NOT NULL DEFAULT 'hero',  -- hero | cafe
    title         TEXT,
    description   TEXT,
    bg_image      TEXT,
    video         TEXT,
    button1_title TEXT,
    button1_url   TEXT,
    button2_title TEXT,
    button2_url   TEXT,
    active        INTEGER NOT NULL DEFAULT 1,
    sort          INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS products (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    title       TEXT    NOT NULL,
    category    TEXT    DEFAULT '',
    price       REAL,
    description TEXT,
    in_stock    INTEGER NOT NULL DEFAULT 1,
    active      INTEGER NOT NULL DEFAULT 1,
    created_at  TEXT    DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS product_images (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL,
    path       TEXT    NOT NULL,
    sort       INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS courses (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    title       TEXT    NOT NULL,
    price       REAL,
    description TEXT,
    image       TEXT,
    active      INTEGER NOT NULL DEFAULT 1,
    created_at  TEXT    DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS benefits (
    id     INTEGER PRIMARY KEY AUTOINCREMENT,
    icon   TEXT,
    title  TEXT,
    "text" TEXT,
    image  TEXT,
    link   TEXT    DEFAULT '',
    active INTEGER NOT NULL DEFAULT 1,
    sort   INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS settings (
    key   TEXT PRIMARY KEY,
    value TEXT
);

CREATE INDEX IF NOT EXISTS idx_product_images_product ON product_images(product_id);
CREATE INDEX IF NOT EXISTS idx_banners_kind ON banners(kind);
