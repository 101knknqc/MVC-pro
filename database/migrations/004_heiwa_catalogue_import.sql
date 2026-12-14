-- CinéGo / HeiwaStream : stockage des métadonnées et des ETags d'export.
ALTER TABLE titles ADD COLUMN heiwa_metadata LONGTEXT NULL;
ALTER TABLE titles ADD COLUMN heiwa_last_seen_at DATETIME NULL;
ALTER TABLE episodes ADD COLUMN heiwa_metadata LONGTEXT NULL;

CREATE TABLE IF NOT EXISTS heiwa_sync_state (
  sync_key VARCHAR(40) NOT NULL PRIMARY KEY,
  etag VARCHAR(255) NULL,
  updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
