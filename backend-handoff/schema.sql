-- Give Back Festival App — MySQL schema (for Eleven2 cPanel MySQL hosting)

CREATE TABLE contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  role VARCHAR(160) NOT NULL,
  radio_channel VARCHAR(20),
  phone VARCHAR(30) NOT NULL,
  sort_order INT DEFAULT 0
);

CREATE TABLE schedule_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  day VARCHAR(10) NOT NULL,          -- 'Fri' | 'Sat'
  time_label VARCHAR(40),            -- e.g. "4:00–5:00 PM"
  title VARCHAR(255) NOT NULL,
  stage VARCHAR(40) NOT NULL,        -- 'Amphitheatre' | 'Germantown'
  sort_order INT DEFAULT 0
);

CREATE TABLE vendors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  category VARCHAR(40) NOT NULL,     -- 'Food' | 'Resource'
  booth VARCHAR(10),
  load_in VARCHAR(40),               -- 'Both days' | 'Aug 7 only' | 'Aug 8 only' | 'TBD'
  contact_name VARCHAR(120),
  checked_in TINYINT(1) NOT NULL DEFAULT 0,
  checked_in_at DATETIME NULL
);

CREATE TABLE map_zones (
  id VARCHAR(40) PRIMARY KEY,        -- e.g. 'stage', 'ballin', 'youth'
  label VARCHAR(160) NOT NULL,
  kind VARCHAR(20) NOT NULL,         -- 'stage' | 'facility' | 'vendor' | 'activity' | 'entrance'
  note TEXT,
  left_pct DECIMAL(5,2) NOT NULL,
  top_pct DECIMAL(5,2) NOT NULL,
  width_pct DECIMAL(5,2) NOT NULL,
  height_pct DECIMAL(5,2) NOT NULL,
  rotate_deg INT DEFAULT 0,
  shape VARCHAR(20) DEFAULT NULL     -- NULL for rect, 'oval' for playground etc.
);

CREATE TABLE app_settings (
  setting_key VARCHAR(60) PRIMARY KEY,
  setting_value TEXT
);
-- seed rows: ('alert_banner', ''), ('main_stage_label','A · Stage'),
-- ('amphitheater_label','E · Ballin for Peace'), ('youth_area_label','G · Youth Activities'),
-- ('hospitality_label','D · Hospitality Tent'), ('main_stage_note','...'),
-- ('show_teen_summit','0')
