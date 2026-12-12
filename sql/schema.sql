-- ---------------------------------------------------------------------------
-- Sky Mentors Academy - database schema
--
-- Import this once through Hostinger's phpMyAdmin (or locally) before the
-- first run. It is safe to re-import: every statement uses IF NOT EXISTS.
--
-- Collation is utf8mb4 throughout so names, quotes and emoji survive intact.
-- ---------------------------------------------------------------------------

SET NAMES utf8mb4;
SET time_zone = '+05:30';

-- ---------------------------------------------------------------------------
-- Admin users
--
-- password_hash holds a bcrypt/argon hash from PHP's password_hash().
-- Never store a plain password here.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_users (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name            VARCHAR(120)  NOT NULL,
  email           VARCHAR(190)  NOT NULL,
  password_hash   VARCHAR(255)  NOT NULL,
  role            ENUM('admin','editor') NOT NULL DEFAULT 'editor',
  is_active       TINYINT(1)    NOT NULL DEFAULT 1,
  last_login_at   DATETIME      DEFAULT NULL,
  -- brute force throttling, reset on a good login
  failed_attempts INT UNSIGNED  NOT NULL DEFAULT 0,
  locked_until    DATETIME      DEFAULT NULL,
  created_at      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Authors
--
-- Kept separate from admin_users because the by-line on a post is a public
-- identity with a bio and photo, while an admin user is a login. The site
-- already has /author/<slug>/ pages, so slug must match those folders.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS authors (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug        VARCHAR(160)  NOT NULL,
  name        VARCHAR(160)  NOT NULL,
  role_title  VARCHAR(190)  DEFAULT NULL,
  bio         TEXT          DEFAULT NULL,
  photo       VARCHAR(255)  DEFAULT NULL,
  created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_author_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Blog categories
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug       VARCHAR(160) NOT NULL,
  name       VARCHAR(160) NOT NULL,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_category_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Blog posts
--
-- The SEO columns mirror what the hand-built pages already emit, so a migrated
-- post renders byte-for-byte equivalent meta tags and keeps its rankings.
-- Anything left NULL falls back to a sensible derived value at render time.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS posts (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug             VARCHAR(190)  NOT NULL,
  title            VARCHAR(255)  NOT NULL,
  excerpt          TEXT          DEFAULT NULL,   -- card summary on /blog/
  body             MEDIUMTEXT    DEFAULT NULL,   -- article HTML
  -- media
  hero_image       VARCHAR(255)  DEFAULT NULL,
  hero_alt         VARCHAR(255)  DEFAULT NULL,
  -- relations (SET NULL so deleting an author never deletes the article)
  author_id        INT UNSIGNED  DEFAULT NULL,
  category_id      INT UNSIGNED  DEFAULT NULL,
  -- SEO
  meta_title       VARCHAR(255)  DEFAULT NULL,
  meta_description VARCHAR(320)  DEFAULT NULL,
  meta_keywords    VARCHAR(320)  DEFAULT NULL,
  canonical_url    VARCHAR(255)  DEFAULT NULL,
  og_image         VARCHAR(255)  DEFAULT NULL,
  noindex          TINYINT(1)    NOT NULL DEFAULT 0,
  -- presentation
  read_minutes     SMALLINT UNSIGNED DEFAULT NULL,
  is_featured      TINYINT(1)    NOT NULL DEFAULT 0,
  -- workflow
  status           ENUM('draft','published') NOT NULL DEFAULT 'draft',
  published_at     DATETIME      DEFAULT NULL,
  created_at       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_post_slug (slug),
  KEY idx_post_status_date (status, published_at),
  KEY idx_post_category (category_id),
  KEY idx_post_author (author_id),
  CONSTRAINT fk_post_author   FOREIGN KEY (author_id)   REFERENCES authors(id)    ON DELETE SET NULL,
  CONSTRAINT fk_post_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Enquiries
--
-- One row per website form submission. source records which form it came
-- from so marketing can tell the homepage CTA from the contact page.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS enquiries (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(160)  NOT NULL,
  phone         VARCHAR(40)   NOT NULL,
  email         VARCHAR(190)  DEFAULT NULL,
  course        VARCHAR(160)  DEFAULT NULL,
  state         VARCHAR(80)   DEFAULT NULL,
  city          VARCHAR(80)   DEFAULT NULL,
  qualification VARCHAR(160)  DEFAULT NULL,
  message       TEXT          DEFAULT NULL,
  -- records that the visitor ticked the SMS/WhatsApp consent box
  consent       TINYINT(1)    NOT NULL DEFAULT 0,
  source        VARCHAR(80)   DEFAULT NULL,   -- e.g. "homepage", "contact-us"
  page_url      VARCHAR(255)  DEFAULT NULL,
  status        ENUM('new','contacted','converted','closed') NOT NULL DEFAULT 'new',
  admin_notes   TEXT          DEFAULT NULL,
  ip_address    VARCHAR(45)   DEFAULT NULL,   -- 45 chars fits IPv6
  user_agent    VARCHAR(255)  DEFAULT NULL,
  created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_enq_status_date (status, created_at),
  KEY idx_enq_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Rate limiting for public form posts
--
-- Counts submissions per IP per window so a script cannot flood the table.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS form_throttle (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ip_address  VARCHAR(45) NOT NULL,
  created_at  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_throttle_ip_time (ip_address, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Seed data: categories and authors already used by the live site
-- ---------------------------------------------------------------------------
INSERT IGNORE INTO categories (slug, name) VALUES
  ('career-guide',  'Career guide'),
  ('dgca-exams',    'DGCA exams'),
  ('costs',         'Costs'),
  ('cadet-programs','Cadet programs'),
  ('medicals',      'Medicals'),
  ('career-advice', 'Career advice');

INSERT IGNORE INTO authors (slug, name, role_title, bio) VALUES
  ('siddharth-sharma', 'Senior Commander Siddharth Sharma', 'Chief Mentor, Sky Mentors Academy',
   'Senior Commander with extensive airline experience, leading mentorship and training at Sky Mentors Academy.'),
  ('chhavi-sharma', 'Chhavi Sharma', 'Director, Sky Mentors Academy',
   'Director at Sky Mentors Academy, focused on student progression and airline preparation.');
