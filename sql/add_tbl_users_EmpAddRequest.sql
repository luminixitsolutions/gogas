-- Run once on your database.
-- Stored on tbl_users2 to avoid MySQL #1118 "Row size too large" on tbl_users (InnoDB row limit).
--
-- If you previously attempted to add this column on tbl_users and it failed, nothing to remove.
-- If EmpAddRequest exists on tbl_users from an older script, drop it first, e.g.:
--   ALTER TABLE `tbl_users` DROP COLUMN `EmpAddRequest`;

ALTER TABLE `tbl_users2`
ADD COLUMN `EmpAddRequest` TINYINT(1) NOT NULL DEFAULT 0
COMMENT '1=employee add request pending admin approval; 0=not pending';
