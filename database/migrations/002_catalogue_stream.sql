-- À exécuter une seule fois sur la base cinego déjà créée.
USE cinego;
ALTER TABLE titles ADD COLUMN stream_url TEXT NULL AFTER backdrop;
