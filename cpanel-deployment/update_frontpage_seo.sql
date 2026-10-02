-- =========================================================================
-- ACAD-CSIRT Front Page Title & SEO Cleanup Query
-- Jalankan query ini di phpMyAdmin cPanel untuk membersihkan sisa title demo Inotek ("IT Solutions")
-- =========================================================================

-- 1. Update Judul Front Page (ID 509)
UPDATE wp_posts 
SET post_title = 'Beranda - ACAD-CSIRT Indonesia' 
WHERE ID = 509;

-- 2. Pastikan Site Title & Tagline Bersih
UPDATE wp_options 
SET option_value = 'ACAD-CSIRT Indonesia' 
WHERE option_name = 'blogname';

UPDATE wp_options 
SET option_value = 'Academic Computer Security Incident Response Team' 
WHERE option_name = 'blogdescription';

-- 3. Update Yoast SEO Meta jika terpasang
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) 
VALUES (509, '_yoast_wpseo_title', 'ACAD-CSIRT Indonesia | Academic Computer Security Incident Response Team')
ON DUPLICATE KEY UPDATE meta_value = 'ACAD-CSIRT Indonesia | Academic Computer Security Incident Response Team';

INSERT INTO wp_postmeta (post_id, meta_key, meta_value) 
VALUES (509, '_yoast_wpseo_metadesc', 'Portal resmi ACAD-CSIRT Indonesia (Academic Computer Security Incident Response Team). Wadah kolaborasi keamanan siber pendidikan tinggi, penanganan insiden, dan ketahanan digital nasional bersama BSSN.')
ON DUPLICATE KEY UPDATE meta_value = 'Portal resmi ACAD-CSIRT Indonesia (Academic Computer Security Incident Response Team). Wadah kolaborasi keamanan siber pendidikan tinggi, penanganan insiden, dan ketahanan digital nasional bersama BSSN.';
