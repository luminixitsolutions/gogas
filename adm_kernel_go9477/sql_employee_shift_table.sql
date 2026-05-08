-- Employee Shift table structure for Confidence Control Panel
-- Run this SQL in your database (e.g. phpMyAdmin or MySQL) to create the table

CREATE TABLE IF NOT EXISTS `tbl_employee_shift` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ShiftName` varchar(100) NOT NULL,
  `StartTime` time NOT NULL,
  `EndTime` time NOT NULL,
  `Status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  PRIMARY KEY (`id`),
  KEY `Status` (`Status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Optional: Insert sample shifts
-- INSERT INTO tbl_employee_shift (ShiftName, StartTime, EndTime, Status) VALUES
-- ('Morning Shift', '09:00:00', '17:00:00', 1),
-- ('Evening Shift', '14:00:00', '22:00:00', 1),
-- ('Night Shift', '22:00:00', '06:00:00', 1);

-- Add Employee Shift column to tbl_users2 (for multi-select shift IDs, comma-separated)
ALTER TABLE `tbl_users2` ADD COLUMN `EmployeeShiftId` TEXT DEFAULT NULL COMMENT 'Comma-separated shift IDs from tbl_employee_shift';
