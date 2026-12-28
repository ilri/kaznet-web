-- Stores the public Blog page content, managed from Blog > Manage Blog Posts
-- by Product Admin users (role_id 1). Run this once on each environment.

CREATE TABLE IF NOT EXISTS `tbl_blog` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `excerpt` text,
  `external_url` varchar(500) DEFAULT NULL,
  `image_name` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `publish_date` date DEFAULT NULL,
  `added_by` int unsigned DEFAULT NULL,
  `added_datetime` datetime DEFAULT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- For environments that already created the table with the old `read_minutes`
-- column (before the Read Time field was dropped from the Blog admin form),
-- run this instead of the CREATE TABLE above:
-- ALTER TABLE `tbl_blog` DROP COLUMN `read_minutes`;

-- Notes:
--   category        fixed editorial label picked from a dropdown in the admin form:
--                    Field Notes, Product, Rangeland, Community, Market. Shown as the
--                    small caps tag on each card.
--   excerpt         only rendered on the featured card (matches the original design,
--                    which only shows a summary paragraph on the large tile).
--   external_url    optional "Read more" link; when empty the card is not clickable.
--   image_name      optional uploaded thumbnail (stored in uploads/blog/); when empty
--                    the homepage falls back to one of five brand gradients, cycled
--                    by card position, same as the original static design.
--   is_featured     marks the post shown as the large tile. The homepage picks the
--                    most recent post with is_featured = 1, falling back to the most
--                    recent active post overall if none is flagged.
--   added_by        tbl_users.user_id of the Product Admin who created it (no FK,
--                    matching this codebase's convention elsewhere).
--   status          1 = active, -1 = soft-deleted (Blog_model::delete()).
--                    get_active_for_homepage() only selects status = 1.
