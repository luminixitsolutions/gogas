-- Add HO Employee menu options to option master (tbl_option_cp)
-- Run this once. If id 173/174 already exist, adjust or skip those INSERTs.

INSERT INTO `tbl_option_cp` (`id`, `Name`) VALUES
(173, 'Create HO Employee'),
(174, 'View HO Employee');

-- Add ho_emp column to tbl_users: 1 = HO employee, 0 = not
ALTER TABLE `tbl_users` ADD COLUMN `ho_emp` TINYINT(1) NOT NULL DEFAULT 0;

-- After running: assign options 173 and/or 174 to respective roles in tbl_users.Options2 (comma-separated option ids)
-- so that "Create HO Employee" and "View HO Employee" menus appear for those users.
