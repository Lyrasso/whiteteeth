USE dentacare_db;
ALTER TABLE users ADD COLUMN address VARCHAR(255) NULL AFTER gender;
