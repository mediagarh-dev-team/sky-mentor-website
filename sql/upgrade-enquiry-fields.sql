-- ---------------------------------------------------------------------------
-- Adds the location and consent columns used by the redesigned popup form.
--
-- Run this only if you imported schema.sql BEFORE these columns existed.
-- A fresh schema.sql import already includes them.
-- ---------------------------------------------------------------------------

ALTER TABLE enquiries
  ADD COLUMN state        VARCHAR(80)  DEFAULT NULL AFTER course,
  ADD COLUMN city         VARCHAR(80)  DEFAULT NULL AFTER state,
  ADD COLUMN consent      TINYINT(1)   NOT NULL DEFAULT 0 AFTER message;
