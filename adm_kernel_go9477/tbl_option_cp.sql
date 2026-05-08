-- tbl_option_cp: Options used in control panel sidebar menu only
-- Cleaned: removed options not used in admin-sidebar.php; fixed name typos; added Assets Management (130)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Table structure for table `tbl_option_cp`
--

CREATE TABLE IF NOT EXISTS `tbl_option_cp` (
  `id` int(11) NOT NULL,
  `Name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data: only options that appear in admin-sidebar.php
-- Names aligned with sidebar menu / permission purpose
--

INSERT INTO `tbl_option_cp` (`id`, `Name`) VALUES
(4, 'All Pending Expenses'),
(5, 'All Pending Petty Cash Request'),
(8, 'All Pending Attendance Request'),
(14, 'Add'),
(10, 'Edit'),
(11, 'Delete'),
(19, 'Cash Book'),
(26, 'Expense Report'),
(27, 'Expense Summary Report'),
(36, 'Advance Salary'),
(52, 'Zone'),
(53, 'Region'),
(54, 'Assign Pump To Zone'),
(55, 'Add/View Pump'),
(56, 'Employee'),
(63, 'Account/Admin Advance Request'),
(64, 'HR Resign Request'),
(65, 'HR Advance Request'),
(66, 'HR Attendance Request'),
(67, 'HR Leave Request'),
(74, 'Withdraw Amount Request'),
(75, 'Wallet'),
(77, 'Report'),
(79, 'Franchise Query Report'),
(80, 'Employee Pump Attendance Report'),
(81, 'Employee Attendance Report'),
(82, 'Employee Wallet Report'),
(83, 'Employee Wallet Outstanding'),
(84, 'Employee Wallet Outstanding 2'),
(85, 'Add Cash Book'),
(87, 'Cash Book Request'),
(89, 'All Approve Expenses'),
(90, 'All Approve Petty Cash Request'),
(93, 'All Approve Attendance Request'),
(94, 'Employee Scheme'),
(96, 'Daily MIS of Joining'),
(97, 'Daily MIS of Attrition (Exit)'),
(98, 'Employee Attendance Report Percentage Wise'),
(102, 'Cash Handover Report'),
(108, 'Company Dashboard'),
(109, 'Client Visit / HR Dashboard'),
(110, 'Account Dashboard'),
(111, 'Franchise Dashboard'),
(112, 'Project Dashboard'),
(113, 'Stock Dashboard'),
(114, 'Salary Slip'),
(115, 'Update Attendance'),
(120, 'Generate Salary Sheet'),
(130, 'Assets Management');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
