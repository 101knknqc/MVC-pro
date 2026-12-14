-- CinéGo — identifiant TMDB utilisé pour construire les URLs du lecteur HeiwaStream.
-- À exécuter une seule fois sur une base existante.
ALTER TABLE titles ADD COLUMN tmdb_id BIGINT UNSIGNED NULL AFTER type;
CREATE INDEX idx_titles_tmdb_id ON titles (tmdb_id);
