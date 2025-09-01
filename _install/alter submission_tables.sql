-- Make health facility name unique in geographies table
ALTER TABLE geographies ADD UNIQUE (hfacility_name);

-- Add foreign key constraints to all submission tables
ALTER TABLE submissions_dtw ADD CONSTRAINT fk_dtw_hf FOREIGN KEY (health_facility) REFERENCES geographies(hfacility_name) ON UPDATE CASCADE;
ALTER TABLE submissions_ifa ADD CONSTRAINT fk_ifa_hf FOREIGN KEY (health_facility_name) REFERENCES geographies(hfacility_name) ON UPDATE CASCADE;
ALTER TABLE submissions_stock ADD CONSTRAINT fk_stock_hf FOREIGN KEY (health_facility_name) REFERENCES geographies(hfacility_name) ON UPDATE CASCADE;