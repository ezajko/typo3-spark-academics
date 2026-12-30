-- Add clean URL slug field for StudyProgram records (per language).
-- Manual migration for www_ng (ext_tables.sql stays empty by project convention).
ALTER TABLE tx_academics_domain_model_studyprogram
    ADD COLUMN slug varchar(255) NOT NULL DEFAULT '' AFTER acronym,
    ADD KEY slug (slug);
