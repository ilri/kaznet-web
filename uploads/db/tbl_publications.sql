-- Stores the public Publications page content (Reports / Briefs / Datasets),
-- managed from Publications > Manage Publications by Product Admin users (role_id 1).
-- Run this once on each environment.

CREATE TABLE IF NOT EXISTS `tbl_publications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `category` enum('report','brief','dataset') NOT NULL DEFAULT 'report',
  `file_name` varchar(255) DEFAULT NULL,
  `external_url` varchar(500) DEFAULT NULL,
  `publish_date` date DEFAULT NULL,
  `added_by` int unsigned DEFAULT NULL,
  `added_datetime` datetime DEFAULT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Notes:
--   category        drives the badge color/filter tab on the public Publications page.
--   file_name       set when a PDF was uploaded (stored in uploads/publications/);
--                    the public page shows "Download PDF" for these.
--   external_url    used when there is no PDF (e.g. a request-access link for a
--                    dataset); shown as "Request access" (dataset) or "View" (report/brief).
--   added_by        tbl_users.user_id of the Product Admin who created it (no FK,
--                    matching this codebase's convention elsewhere).
--   status          1 = active, -1 = soft-deleted (Publications_model::delete()).
--                    get_active_for_homepage() only selects status = 1.
