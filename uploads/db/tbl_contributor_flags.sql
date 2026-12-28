-- Stores per-contributor flags toggled from Users > Manage User > Contributors tab
-- ("Multiple Transact", "Multiple Submit", and any future contributor-level flags).
-- One row per contributor (user_id is unique): 1 = checked, 0 = unchecked.
-- Run this once on each environment.

CREATE TABLE IF NOT EXISTS `tbl_contributor_flags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `is_multiple_transact` tinyint(1) NOT NULL DEFAULT 0,
  `is_multiple_submit` tinyint(1) NOT NULL DEFAULT 0,
  `added_by` int(11) DEFAULT NULL,
  `added_date` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_contributor_flags_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- For environments that already created the old `tbl_contributor_multiple_transact`
-- table (before it was generalized to hold more than one flag), run this instead of
-- the CREATE TABLE above. Check with `DESCRIBE tbl_contributor_multiple_transact;`
-- first and skip the ADD COLUMN line if `is_multiple_submit` is already there:
-- RENAME TABLE `tbl_contributor_multiple_transact` TO `tbl_contributor_flags`;
-- ALTER TABLE `tbl_contributor_flags`
--   ADD COLUMN `is_multiple_submit` tinyint(1) NOT NULL DEFAULT 0 AFTER `is_multiple_transact`;

-- For environments that already have this table with the older `is_multiple_market`
-- column name (before it was renamed to `is_multiple_submit`), run this instead:
-- ALTER TABLE `tbl_contributor_flags`
--   CHANGE COLUMN `is_multiple_market` `is_multiple_submit` tinyint(1) NOT NULL DEFAULT 0;
