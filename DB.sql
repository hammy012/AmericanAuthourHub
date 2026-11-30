-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table american_db.admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table american_db.admins: ~0 rows (approximately)
INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
	(1, 'Site Admin', 'admin@admin.com', '$2y$12$jJiMeBMsAaua6ZmFGrJCO.FyGfTqmFo4BlvsEDXjUMBInaVqX/D1e', '2026-08-26 05:39:22', '2026-08-26 05:39:22');

-- Dumping structure for table american_db.blogs
CREATE TABLE IF NOT EXISTS `blogs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `images` json DEFAULT NULL,
  `date` date DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `tags` json DEFAULT NULL,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blogs_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table american_db.blogs: ~6 rows (approximately)
INSERT INTO `blogs` (`id`, `title`, `slug`, `thumbnail`, `images`, `date`, `description`, `tags`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES
	(1, 'The Ultimate Guide to Self-Publishing on Amazon KDP in 2026', 'ultimate-guide-self-publishing-amazon-kdp', 'assets/imgs/blogs/kdp-guide.png', '["assets/imgs/blogs/kdp-guide.png"]', '2026-07-23', '<h3>Introduction</h3>\r\n<p>Self-publishing has revolutionized the literary world, giving authors complete creative control and direct access to global audiences. At the heart of this revolution is Amazon Kindle Direct Publishing (KDP). In 2026, KDP remains the most dominant and accessible self-publishing platform in the world. Whether you are a first-time writer or an experienced novelist, this guide provides a step-by-step blueprint to successfully publish your book on Amazon KDP.</p>\r\n<h3>1. Preparing Your Manuscript for KDP</h3>\r\n<p>Before uploading your manuscript, formatting is critical. Amazon KDP supports various formats, but EPUB is the industry standard for eBooks, while a print-ready PDF is required for paperback and hardcover editions. Make sure your layout, page numbers, margins, and gutter settings are professionally aligned to ensure a flawless reading experience.</p>\r\n<blockquote>"A professionally formatted book is the first step in earning your reader\'s trust."</blockquote>\r\n<h3>2. Designing an Eye-Catching Cover</h3>\r\n<p>Your book cover is your most important marketing asset. It must be professionally designed, high-resolution, and optimized to look great even at thumbnail size in search results. Ensure the typography is legible and the imagery matches your genre conventions.</p>\r\n<h3>3. Keyword & Category Research (The SEO Secret)</h3>\r\n<p>To help readers discover your book naturally, you must optimize your metadata. KDP allows you to choose 7 backend search keywords and select primary categories. Use tools like Publisher Rocket or search autocompletes to find high-volume, low-competition keywords like <em>"self-publishing guide"</em> or <em>"Amazon KDP publishing"</em>.</p>\r\n<h3>4. Setting Up Your KDP Listing</h3>\r\n<ul>\r\n  <li><strong>Book Title & Subtitle:</strong> Make them descriptive and keyword-rich.</li>\r\n  <li><strong>Book Description:</strong> Write a compelling blurb using HTML headers and bullet points to entice buyers.</li>\r\n  <li><strong>Pricing Strategy:</strong> Choose between the 35% and 70% royalty options depending on your book price and target markets.</li>\r\n</ul>\r\n<h3>Conclusion</h3>\r\n<p>Launching a book on KDP is an exciting journey. By following this blueprint, you will be well on your way to becoming a published author. Need help with professional editing, cover design, or KDP setup? Contact the experts at American Author Hub today!</p>', '["Amazon KDP", "Self-Publishing", "Book Launch", "Author Tips", "American Author Hub"]', 'The Ultimate Guide to Self-Publishing on Amazon KDP (2026)', 'Learn how to self-publish your book on Amazon KDP. A complete step-by-step guide from formatting to launching successfully in 2026.', '2026-08-27 06:15:32', '2026-08-27 06:15:32'),
	(2, 'How to Choose the Right Ghostwriting Service for Your Book', 'how-to-choose-right-ghostwriting-service', 'assets/imgs/blogs/ghostwriting.png', '["assets/imgs/blogs/ghostwriting.png"]', '2026-07-22', '<h3>Introduction</h3>\r\n<p>Many people have incredible stories to tell, but they lack the time or professional writing expertise to put them on paper. That is where a ghostwriter comes in. Hiring a ghostwriting service is a common practice among busy professionals, celebrities, and aspiring authors. However, choosing the right partner can determine the success or failure of your book. Here is how to make the right choice.</p>\r\n<h3>1. Define Your Goals and Style</h3>\r\n<p>Before looking for a ghostwriting agency, clarify what you want to achieve. Are you writing an autobiography, a self-help guide, or a fantasy novel? Knowing your target audience and the desired tone of your book will help you find a writer who specializes in your specific genre.</p>\r\n<h3>2. Assess Portfolios and Writing Samples</h3>\r\n<p>Always review the samples provided by ghostwriting services. Check for clarity, emotional resonance, and consistency in voice. A professional ghostwriter should be a chameleon, able to write in different tones and styles seamlessly.</p>\r\n<blockquote>"A great ghostwriter doesn\'t impose their voice; they amplify yours."</blockquote>\r\n<h3>3. Evaluate the Collaboration Process</h3>\r\n<p>Writing a book is a collaborative effort. Ask how the ghostwriting service handles interviews, feedback, and revisions. A robust process usually involves regular voice interviews, outline approvals, and chapter-by-chapter reviews to keep you in control.</p>\r\n<h3>4. Ensure Confidentiality & Rights Ownership</h3>\r\n<p>This is crucial: verify that the ghostwriting agreement guarantees 100% rights ownership to you. A reputable agency like American Author Hub ensures all intellectual property remains solely yours upon completion, with complete confidentiality.</p>\r\n<h3>Conclusion</h3>\r\n<p>Choosing the right ghostwriter is a huge milestone. Take your time, ask the right questions, and partner with a team that values your voice. At American Author Hub, our elite ghostwriters are ready to make your dream book a reality.</p>', '["Ghostwriting", "Book Writing", "Hire a Writer", "Creative Writing", "American Author Hub"]', 'How to Choose the Best Ghostwriting Service for Your Book', 'Thinking of hiring a ghostwriter? Here is how to evaluate ghostwriting services and find the perfect writer to bring your story to life.', '2026-08-27 06:15:32', '2026-08-27 06:15:32'),
	(3, '5 Essential Book Marketing Strategies to Drive Bestseller Sales', 'book-marketing-strategies-bestseller-sales', 'assets/imgs/blogs/book-marketing.png', '["assets/imgs/blogs/book-marketing.png"]', '2026-07-21', '<h3>Introduction</h3>\r\n<p>Writing a book is only half the battle; the other half is getting it into the hands of readers. In today\'s crowded digital marketplace, a passive approach won\'t cut it. To drive bestseller sales, you need a dynamic, proactive marketing strategy. Here are 5 essential book marketing tactics used by top authors to build buzz and climb the charts.</p>\r\n<h3>1. Build an Email List Early</h3>\r\n<p>Your email list is your most powerful marketing tool. Unlike social media algorithms, your email list gives you direct access to your readers. Start building a list months before your launch by offering a "lead magnet," such as a free prequel novella or a helpful guide related to your book.</p>\r\n<h3>2. Leverage a Launch Team (ARC Readers)</h3>\r\n<p>A launch team is a dedicated group of readers who receive an Advanced Reader Copy (ARC) of your book in exchange for an honest review on release day. Reviews are the lifeblood of Amazon’s algorithm, helping to improve visibility and conversion rates.</p>\r\n<blockquote>"Social proof is the single most powerful driver of online book sales."</blockquote>\r\n<h3>3. Optimize Your Amazon KDP Product Page</h3>\r\n<p>Ensure your book listing is conversion-ready. This includes a captivating book description, keyword-rich metadata, an eye-catching cover, and clean formatting. If readers land on your page but don\'t buy, your advertising efforts will go to waste.</p>\r\n<h3>4. Run Targeted Ads (Amazon and Meta Ads)</h3>\r\n<p>Targeted paid ads are a fast way to reach your exact target audience. Amazon Ads allow you to target readers looking for similar books or authors, while Facebook/Instagram ads help build brand awareness and interest.</p>\r\n<h3>5. Utilize Digital Content & Book Trailers</h3>\r\n<p>Visual storytelling is incredibly engaging. A professional book trailer or eye-catching social media graphics can capture attention instantly. Share behind-the-scenes content, teasers, and author interviews to build an emotional connection with your audience.</p>\r\n<h3>Conclusion</h3>\r\n<p>Successful book marketing is about consistency and planning. Start early, build your author platform, and test different channels. For professional book promotion services and tailored launch plans, contact the experts at American Author Hub.</p>', '["Book Marketing", "Book Promotion", "Bestseller Tips", "Author Branding", "American Author Hub"]', '5 Book Marketing Strategies for Bestseller Sales | American Author Hub', 'Discover 5 proven book marketing strategies used by bestselling authors to build buzz, drive sales, and reach global audiences.', '2026-08-27 06:15:32', '2026-08-27 06:15:32'),
	(4, 'The Art of Book Editing: Why Professional Editing is Non-Negotiable', 'art-of-book-editing-why-it-is-non-negotiable', 'assets/imgs/blogs/editing.png', '["assets/imgs/blogs/editing.png"]', '2026-07-20', '<h3>Introduction</h3>\r\n<p>You have spent months, perhaps years, putting your heart and soul into your manuscript. But before you press "publish," there is one critical step you cannot afford to skip: editing. No matter how talented a writer you are, a raw manuscript needs polishing. Professional editing is the difference between a self-published book that looks amateur and one that competes with traditional bestsellers.</p>\r\n<h3>1. The Different Types of Book Editing</h3>\r\n<p>Editing is not a single, one-size-fits-all process. A comprehensive edit involves multiple stages:</p>\r\n<ul>\r\n  <li><strong>Developmental Editing:</strong> Focuses on the big picture — plot holes, character arcs, pacing, and overall structure.</li>\r\n  <li><strong>Copyediting:</strong> Refines grammar, style, sentence structure, and flow while keeping the author\'s voice intact.</li>\r\n  <li><strong>Proofreading:</strong> The final line of defense, fixing typos, punctuation, spelling, and formatting errors.</li>\r\n</ul>\r\n<h3>2. Self-Editing vs. Professional Editing</h3>\r\n<p>While self-editing is a great first step, it is impossible to edit your own work objectively. Your brain naturally fills in missing words and ignores minor typos because you know what the sentence is *supposed* to say. A professional editor brings fresh, objective eyes and years of market experience.</p>\r\n<blockquote>"Even the best writers in the world have editors. Writing is an art, but editing is a science."</blockquote>\r\n<h3>3. Enhancing Reader Retention and Reviews</h3>\r\n<p>Nothing pulls a reader out of a story faster than a spelling mistake or a confusing plot hole. Negative reviews frequently cite poor editing, which can destroy your book\'s sales ranking. Investing in a professional editor builds trust and guarantees a smooth reading experience.</p>\r\n<h3>Conclusion</h3>\r\n<p>Do not let typos tarnish your reputation. Professional editing is an investment in your success as an author. At American Author Hub, we provide elite editing services to transform your manuscript into a polished masterpiece.</p>', '["Book Editing", "Manuscript Polish", "Writing Process", "Publishing Quality", "American Author Hub"]', 'Why Professional Book Editing Services are Non-Negotiable', 'Don\'t let typos ruin your manuscript. Understand the different types of book editing and why hiring a professional editor guarantees success.', '2026-08-27 06:15:32', '2026-08-27 06:15:32'),
	(5, 'Building an Author Website: Your Digital Headquarters', 'building-author-website-digital-headquarters', 'assets/imgs/blogs/author-website.png', '["assets/imgs/blogs/author-website.png"]', '2026-07-19', '<h3>Introduction</h3>\r\n<p>As an author, your books are available on platforms like Amazon, Barnes & Noble, and Apple Books. However, you do not own those platforms. If their policies change, you could lose touch with your readers. That is why every serious writer needs a professional author website — a digital headquarters that you own and control completely.</p>\r\n<h3>1. Why an Author Website is Essential</h3>\r\n<p>Your website is the central hub for your brand. It is where readers go to learn more about you, buy your books, read your blog, and join your newsletter. It establishes your professionalism and builds long-term credibility in the publishing industry.</p>\r\n<h3>2. Essential Pages for Your Website</h3>\r\n<ul>\r\n  <li><strong>Home Page:</strong> Needs a clear hook, a prominent image of your latest book, and an obvious call to action (like a newsletter signup).</li>\r\n  <li><strong>Books Page:</strong> Displays all your titles with covers, synopses, and purchase links.</li>\r\n  <li><strong>About Page:</strong> Tells your story as an author, helping readers connect with you on a personal level.</li>\r\n  <li><strong>Contact Page:</strong> Provides a form for media inquiries, partnerships, and fan mail.</li>\r\n</ul>\r\n<blockquote>"Your website is the only piece of digital real estate that belongs entirely to you."</blockquote>\r\n<h3>3. Capturing Lead Generation (Newsletters)</h3>\r\n<p>The primary goal of your website should be collecting email addresses. Offer a free chapter or a newsletter-exclusive story to encourage readers to sign up. A strong newsletter allows you to launch future books directly to a warm audience of fans.</p>\r\n<h3>Conclusion</h3>\r\n<p>A professional website is non-negotiable for modern author branding. If you want to stand out, you need a site that is mobile-friendly, fast, and visually stunning. Need help building your author platform? Contact American Author Hub to design your custom website today.</p>', '["Author Website", "Author Branding", "Digital Marketing", "Platform Building", "American Author Hub"]', 'How to Build a Professional Author Website | Branding Guide', 'An author website is your brand\'s digital hub. Learn what key pages and features every successful author website needs to convert visitors into fans.', '2026-08-27 06:15:32', '2026-08-27 06:15:32'),
	(6, 'Fiction vs. Non-Fiction: Designing a Cover that Sells', 'fiction-vs-non-fiction-book-cover-design', 'assets/imgs/blogs/cover-design.png', '["assets/imgs/blogs/cover-design.png"]', '2026-07-18', '<h3>Introduction</h3>\r\n<p>The old saying "don\'t judge a book by its cover" is completely ignored by readers. In the digital age, your cover is the single most important factor in whether a reader clicks on your book. However, cover design principles vary drastically depending on whether you are publishing fiction or non-fiction. Understanding these differences is key to capturing the right audience.</p>\r\n<h3>1. Fiction Cover Design: Emotional and Atmospheric</h3>\r\n<p>Fiction covers are about mood, emotion, and storytelling. They should transport the reader into your world. Best practices include:</p>\r\n<ul>\r\n  <li><strong>Imagery:</strong> Show characters, atmospheric landscapes, or symbolic objects that hint at the plot.</li>\r\n  <li><strong>Typography:</strong> Font styles are highly genre-specific (e.g., elegant scripts for romance, distressed sans-serifs for thrillers, or glowing serif fonts for fantasy).</li>\r\n  <li><strong>Colors:</strong> Rely on rich gradients and high contrast to set the mood (e.g., dark blues/purples for mystery, bright warm colors for romance).</li>\r\n</ul>\r\n<h3>2. Non-Fiction Cover Design: Clear and Benefit-Driven</h3>\r\n<p>Non-fiction covers are about solutions, clarity, and authority. The reader wants to know exactly what they will learn. Key elements include:</p>\r\n<ul>\r\n  <li><strong>Typography:</strong> Big, bold, clean, and highly readable fonts. The title should dominate the cover.</li>\r\n  <li><strong>Imagery:</strong> Minimalist graphics, clean lines, or professional portraits of the author. Avoid complex or cluttered designs.</li>\r\n  <li><strong>Colors:</strong> Corporate and trust-building tones (navy blue, solid white, bold red/yellow accents).</li>\r\n</ul>\r\n<blockquote>"A fiction cover sells a dream; a non-fiction cover sells a solution."</blockquote>\r\n<h3>Conclusion</h3>\r\n<p>Whether you write sci-fi thrillers or business guides, your cover must align with reader expectations in your genre. Partnering with a professional designer is key. At American Author Hub, our award-winning designers create covers that hook readers and drive sales.</p>', '["Book Cover Design", "Publishing Tips", "Visual Marketing", "Book Sales", "American Author Hub"]', 'Book Cover Design: Fiction vs Non-Fiction Best Practices', 'A great cover sells books. Explore the key differences in cover design principles for fiction and non-fiction books to attract your target readers.', '2026-08-27 06:15:32', '2026-08-27 06:15:32');

-- Dumping structure for table american_db.business_settings
CREATE TABLE IF NOT EXISTS `business_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ceo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `basic_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '199',
  `standard_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '450',
  `premium_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '1299',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table american_db.business_settings: ~0 rows (approximately)
INSERT INTO `business_settings` (`id`, `company_name`, `email`, `phone`, `ceo`, `basic_price`, `standard_price`, `premium_price`, `created_at`, `updated_at`) VALUES
	(1, 'American Author Hub', 'noblebookspublishing@gmail.com', '+1 (346) 347-6046', 'Hammad', '199', '450', '1199', '2026-09-15 18:58:38', '2026-09-15 19:05:58');

-- Dumping structure for table american_db.contacts
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `policy_check` tinyint(1) DEFAULT NULL,
  `terms_policy` tinyint(1) DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `region` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `timezone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lat` decimal(10,0) DEFAULT NULL,
  `lon` decimal(10,0) DEFAULT NULL,
  `isp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table american_db.contacts: ~3 rows (approximately)
INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `service`, `message`, `policy_check`, `terms_policy`, `ip_address`, `user_agent`, `city`, `region`, `country`, `country_code`, `timezone`, `lat`, `lon`, `isp`, `created_at`, `updated_at`) VALUES
	(1, 'Alexander Wright', 'alexander.wright.books@gmail.com', '(212) 555-0199', 'Chat Lead: Publishing my completed manuscript, Editing and proofreading', '=== CONVERSATIONAL LEAD FORM SUBMISSION ===\n• Book Stage: I have a finished manuscript\n• Book Genre: Fiction\n• Services Requested: Publishing my completed manuscript, Editing and proofreading\n• Privacy Consent: Confirmed on Mon, Oct 19, 2026 8:35 PM', 1, 1, '127.0.0.1', 'Symfony', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-20 03:35:44', '2026-10-20 03:35:44'),
	(2, 'test test', 'test@gmail.com', '8932740239', 'Chat Lead: Cover design and formatting, Ghostwriting or completing my manuscript', '=== CONVERSATIONAL LEAD FORM SUBMISSION ===\n• Book Stage: I have a finished manuscript\n• Book Genre: Fiction\n• Services Requested: Cover design and formatting, Ghostwriting or completing my manuscript\n• Privacy Consent: Confirmed on Mon, Oct 19, 2026 8:39 PM', 1, 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-20 03:39:21', '2026-10-20 03:39:21'),
	(3, 'hammad khan', 'khan@gmail.com', '0932483209', 'Chat Lead: Publishing my completed manuscript, Editing and proofreading, Cover design and formatting', '=== CONVERSATIONAL PUBLISHING CONSULTATION INQUIRY ===\n• Book Stage: I have a finished manuscript\n• Book Genre: Fiction\n• Services Requested: Publishing my completed manuscript, Editing and proofreading, Cover design and formatting\n• Considering Paid Service ($349+): Yes, I’m ready to get started\n• Preferred Callback Time: Morning (9 AM - 12 PM)\n• Timezone: Central Time (CT)\n• Privacy Consent: Confirmed on Mon, Oct 19, 2026 10:04 PM', 1, 1, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', NULL, NULL, NULL, NULL, 'Central Time (CT)', NULL, NULL, NULL, '2026-10-20 05:04:27', '2026-10-20 05:04:27'),
	(4, 'test doe', 'test@gmail.com', '320948234', 'Publishing my completed manuscript, Editing and proofreading, Cover design and formatting', '1. Book Stage: I have a finished manuscript\n2. Book Type: Nonfiction / Memoir\n3. Help Needed: Publishing my completed manuscript, Editing and proofreading, Cover design and formatting', 1, 1, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-01 03:54:50', '2026-12-01 03:54:50');

-- Dumping structure for table american_db.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table american_db.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table american_db.faqs
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `topic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table american_db.faqs: ~6 rows (approximately)
INSERT INTO `faqs` (`id`, `topic`, `question`, `answer`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Pricing & Packages', 'How much does it cost to publish with American Author Hub?', 'The Basic publishing package starts at $349. The Standard package is $450 and adds services such as cover design and listing preparation. The Premium package is $1,299. Your proposal identifies the services, formats, and support included for your manuscript.', 1, '2026-08-27 06:24:18', '2026-12-01 03:59:55'),
	(2, 'Ghostwriting', 'Can I work with you if I only have an idea?', 'Yes. A rough outline, voice notes, or a conversation can be a starting point for <a href="/service/ghostwriting" class="text-danger fw-semibold">book ghostwriting</a>. Tell us what the book is about, who you imagine reading it, and how much material you already have.', 1, '2026-08-27 06:24:18', '2026-12-01 03:59:55'),
	(3, 'Royalties & Ownership', 'Who owns my book and receives the royalties?', 'You retain ownership of your book. American Author Hub takes no percentage of your author royalties. The amount paid on each sale depends on the terms of the retailer or distributor you use.', 1, '2026-08-27 06:24:18', '2026-12-01 03:59:55'),
	(4, 'Editing & Proofreading', 'Do I need editing, proofreading, or both?', 'Editing helps when you are still improving the writing, structure, or clarity. Proofreading works best after revisions, when you want a final check of spelling, punctuation, and consistency. If you’re unsure, describe the state of the draft and the changes you still expect to make.', 1, '2026-08-27 06:24:18', '2026-12-01 03:59:55'),
	(5, 'Self-Publishing', 'Can you help me publish on Amazon KDP?', 'Yes. Our <a href="/service/publishing" class="text-danger fw-semibold">self-publishing services</a> include help preparing files and setting up your book for the agreed formats and channels. Tell us if you already have an account or an existing edition so we can plan around it.', 1, '2026-08-27 06:24:18', '2026-12-01 03:59:55'),
	(6, 'Timelines', 'How long will my project take?', 'Timing depends on word count, the work involved, and the number of review stages. If you have a launch or signing date, share it before booking so the schedule can account for revisions, platform review, and printed copies where needed.', 1, '2026-08-27 06:24:18', '2026-12-01 03:59:55');

-- Dumping structure for table american_db.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table american_db.migrations: ~0 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2025_11_05_173806_create_admins_table', 1),
	(6, '2025_11_06_000000_create_contacts_table', 1),
	(7, '2025_11_07_153224_create_services_table', 1),
	(8, '2025_11_07_154741_create_faqs_table', 1),
	(9, '2025_11_07_162437_create_blogs_table', 1),
	(10, '2026_07_24_195105_add_service_to_contacts_table', 1),
	(11, '2026_09_15_000000_create_or_update_business_settings_table', 2);

-- Dumping structure for table american_db.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table american_db.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table american_db.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table american_db.personal_access_tokens: ~0 rows (approximately)

-- Dumping structure for table american_db.services
CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sub_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_desc` text COLLATE utf8mb4_unicode_ci,
  `sec_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table american_db.services: ~12 rows (approximately)
INSERT INTO `services` (`id`, `sub_title`, `title`, `short_desc`, `sec_title`, `description`, `image`, `icon_image`, `created_at`, `updated_at`) VALUES
	(6, 'BOOK MARKETING SERVICES', 'Book Promotion', 'Plan book promotion around your genre, readers, and release date.', 'Give the campaign a concrete goal', '<p>A cookbook author announcing a local signing needs a different campaign from a novelist introducing the first book in a series. We start with who you want to reach, where your book is available, and what you want a reader to do after discovering it.</p><p>For a new release, that might mean introducing the premise and sending readers to the book page. For a backlist title, it might mean refreshing the description and giving an existing audience a reason to return. Depending on your goals, your plan can include author branding, social content, search-focused website copy, and publicity outreach.</p><p>Bring your retailer links, release date, and any promotion you’ve already tried. We’ll discuss the audience, deliverables, and channels that make sense for your budget.</p>', 'services/book_promotion.png', 'services/icons/1762810000_icons8-promotion-100.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55'),
	(7, 'AUDIOBOOK PRODUCTION', 'Audio Book', 'Turn your published book into an audiobook with narration samples, pronunciation guidance, and distribution options.', 'Hear a sample before choosing a voice', '<p>Your narrator has to carry the quiet passages as well as the dramatic ones. A memoir may need the intimacy of a conversation. A practical guide needs a voice listeners can follow while they take in an unfamiliar idea. We start with your manuscript and a discussion about how it should sound.</p><p>Choose a passage that gives the narrator something to do. Dialogue, a change in pace, or a hard-to-pronounce name will tell you more than a title page. Share your preferences on accent, delivery, and pronunciation before full production begins.</p><h3 class="h5 fw-bold text-dark mt-4 mb-2">Plan your audio release</h3><p>Audiobook production and publishing packages start at $1,200. Tell us your word count and preferred listening platforms. We’ll confirm the narration method, production scope, and distribution options for your edition, including whether Spotify, Apple Books, or Kobo fits your release.</p>', 'services/audio_book.png', 'services/icons/1762881825_icons8-audio-book-100.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55'),
	(8, 'BOOK FORMATTING SERVICES', 'Book Formatting', 'Prepare a readable paperback interior and a navigable eBook.', 'A print interior that fits your book', '<p>A paperback has fixed pages. An eBook reader can change the type size halfway through a chapter. We format your manuscript for the way people will read each edition, from the opening title page to the last acknowledgment.</p><p>Trim size, margins, and line spacing work together. A compact novel needs different treatment from a workbook with space for handwritten answers. We discuss the reading experience before laying out chapters, page numbers, illustrations, and front matter.</p><h3 class="h5 fw-bold text-dark mt-4 mb-2">An eBook readers can move through easily</h3><p>For a text-led eBook, we prepare headings, chapter breaks, and navigation that make sense as the text reflows. Send the final manuscript and flag tables, footnotes, or image-heavy pages so we can plan for them early.</p>', 'services/book_formatting.png', 'services/icons/1762882535_icons8-align-vertically-90.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55'),
	(9, 'EBOOK WRITING SERVICES', 'E-book Writing', 'Turn your expertise, notes, or workshop material into a focused eBook.', 'Give each chapter a job', '<p>A good digital guide answers a question its reader already has. If you teach a workshop, advise clients, or explain the same process every week, you may already have the material for one. We help you narrow the subject and shape it into an eBook readers can use.</p><p>Start with what the reader should understand or be able to do by the end. We build an outline around that outcome, then use examples and explanations from your material to draft the chapters. You review the language, accuracy, and tone.</p><p>Share your source material and tell us where the finished eBook will be read or sold. If you’ve already written it, go straight to <a href="/service/book-formatting" class="text-danger fw-semibold">eBook formatting</a>.</p>', 'services/ebook_writing.png', 'services/icons/1762883234_icons8-writing-80.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55'),
	(10, 'AUTHOR WEBSITE DESIGN', 'Author Website', 'Create an author website where readers can browse your books, find the next title in a series, and choose where to buy.', 'Build around the reader’s next question', '<p>When someone searches for you after finishing a book, what should they find? An author website gives readers one place to see your other titles, find the order of a series, or learn when you’ll be appearing at an event.</p><p>For a debut, start with a strong book page, a short author biography, and clear retailer links. For a growing catalog, give each title its own page and organize related books in reading order. If you speak, teach, or visit book clubs, a dedicated inquiry page makes the invitation easier.</p><p>Send your covers, descriptions, author photo, and current website if you have one. We’ll discuss what visitors should be able to do and which pages your site needs.</p>', 'services/author_website.png', 'services/icons/1762883524_icons8-website-analytics-64.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55'),
	(11, 'BOOK GHOSTWRITING SERVICES', 'Ghostwriting', 'Turn interviews, notes, or an outline into a book in your voice.', 'From the first interview to the final chapter', '<p>Sometimes the clearest version of a story comes out when you tell it to someone. Our ghostwriting process starts there. Tell us about the summer your memoir turns on, the problem your business book solves, or the character you can already hear speaking. Your writer uses those conversations to shape an outline you can review.</p><p>We agree on the audience, point of view, and chapter order before drafting. You review the work chapter by chapter, with room to flag a phrase you’d never use, add a memory, or change the emphasis while the manuscript is taking shape.</p><p>A few pages, voice notes, or a rough timeline can help us get started. If you already have a complete draft, our <a href="/service/book-editing" class="text-danger fw-semibold">manuscript editing service</a> may be a better fit.</p>', 'services/ghostwriting.png', 'services/icons/1762885741_icons8-writing-100.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55'),
	(12, 'BOOK EDITING SERVICES', 'Book Editing', 'Get editorial help with chapter structure, pacing, clarity, and sentence flow.', 'Choose the right depth of edit', '<p>Perhaps your novel takes three chapters to reach the scene readers came for. Perhaps your nonfiction draft makes a strong point twice and skips the example that would prove it. An editor helps you see what a reader encounters on the page and decide what to revise.</p><p>If chapters need moving or a storyline loses momentum, ask about a structural review. If the chapters work but individual passages feel uneven, tell us you need help with sentence flow, repetition, or consistency. Share your genre, word count, and a passage that concerns you so we can discuss the right scope.</p><p>You decide which changes feel true to your voice. Once the wording is settled, <a href="/service/proofreading" class="text-danger fw-semibold">book proofreading</a> provides a final pass for smaller errors before publication.</p>', 'services/book_editing.jpg', 'services/icons/1762885995_icons8-video-editing-96.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55'),
	(13, 'CUSTOM BOOK COVER DESIGN', 'Book Cover', 'Commission a custom book cover for your genre, including front cover, spine, back cover, and eBook artwork.', 'What goes into a cover brief?', '<p>A reader browsing a bookstore sees the spine first. A reader scrolling on a phone may see only a thumbnail. We design around those encounters, giving your title, author name, and central image a clear place on the cover.</p><p>Tell us the genre, the mood of the book, and the reader you picture picking it up. A quiet family memoir and a political thriller might both feature a house on the cover, but the lettering, light, and framing should tell different stories. Reference covers help explain your taste.</p><p>For print, the back-cover copy, trim size, and final page count shape the full wrap. If the interior is still in progress, we can discuss the front-cover direction while <a href="/service/book-formatting" class="text-danger fw-semibold">book formatting</a> is underway.</p>', 'services/book_cover.jpg', 'services/icons/1762886194_icons8-wordbook-100.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55'),
	(14, 'BOOK TRAILER PRODUCTION', 'Book Video Trailer', 'Introduce your book with a short video trailer for a launch, author website, or social campaign.', 'From book premise to a short video', '<p>What is the one question a reader should be asking when the trailer ends? For a mystery, it might be why a witness vanished. For a memoir, it might be what a single decision cost the author. We build the trailer around that point of curiosity.</p><p>Share your cover, synopsis, and a scene or passage that captures the tone. We discuss the opening hook, visual direction, and closing invitation. Where the trailer will appear matters too. A launch-event screen gives viewers a different experience from a phone with the sound turned down.</p><p>If the trailer is part of a wider launch, explore <a href="/service/book-promotion" class="text-danger fw-semibold">book promotion services</a> to plan where readers will see it.</p>', 'services/book_video_trailer.jpg', 'services/icons/1762886413_icons8-video-trimming-100.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55'),
	(15, 'BOOK PROOFREADING SERVICES', 'Proofreading', 'Prepare your final manuscript for publication with a proofreading pass for spelling, punctuation, grammar, and consistency.', 'When to schedule a proofread', '<p>A character’s surname changes by one letter. A closing quotation mark disappears. A heading uses a different spelling from the table of contents. These are easy details to miss after you’ve read your own book a dozen times.</p><p>Send your manuscript once the chapter order and wording are settled. We check the text for spelling, punctuation, grammar, and consistency. Tell us about invented names, regional spellings, dialogue choices, or specialist vocabulary you want preserved.</p><p>If you’re reviewing a laid-out proof, mention the format when you inquire so we can agree on how to mark corrections. If you’re still rewriting chapters, start with <a href="/service/book-editing" class="text-danger fw-semibold">book editing</a>.</p>', 'services/proofreading.jpg', 'services/icons/1762887035_icons8-proofreading-96.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55'),
	(16, 'BOOK PRINTING SERVICES', 'Book Printing', 'Plan printed copies for a launch, signing, or author event.', 'What to include in a print quote request', '<p>If you need books for a signing, start with two details: how many copies you need and when they must arrive. Those answers help narrow the print options before you spend time comparing finishes or changing the layout.</p><p>Send the quantity, delivery location, page count, preferred size, and whether the interior uses color. Tell us if you want a paperback or hardcover and whether you have a print-ready interior and matching cover. We’ll use those details to discuss production options and timing.</p><p>A proof copy gives you a chance to check type size, image placement, and how the cover looks in your hands. If you still have a Word manuscript, explore <a href="/service/book-formatting" class="text-danger fw-semibold">interior formatting</a> before placing a print order.</p>', 'services/book_printing.jpg', 'services/icons/1762887312_icons8-book-printing-64.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55'),
	(17, 'SELF-PUBLISHING SERVICES', 'Publishing', 'Prepare your book and set up publication through channels such as Amazon KDP and IngramSpark.', 'What happens between the final draft and the listing?', '<p>Finishing the writing leaves a different set of decisions. Which edition should launch first? What goes in the book description? Who uploads the files? American Author Hub helps independent authors prepare their books and set up publication through channels such as Amazon KDP and IngramSpark.</p><p>We start with the manuscript, cover, and publishing accounts you already have. Together we confirm the editions you want and identify any files that still need work. For a paperback, that can mean matching the cover to the final page count. For an eBook, it can mean checking the chapter navigation before upload.</p><p>Next, we work through the listing details readers will see, including your author name, description, and edition information. You review the setup and approve the book for submission. Your written package outlines the channels and services included.</p><h3 class="h5 fw-bold text-dark mt-4 mb-2">How much help do you need?</h3><p>Publishing packages start at $349. If your cover is finished, say so when you contact us. If you need both a paperback and an eBook, ask about the Standard package and its print-ready and digital files.</p>', 'services/publishing.jpg', 'services/icons/1762887482_icons8-publishing-64.png', '2026-08-26 05:39:22', '2026-12-01 03:59:55');

-- Dumping structure for table american_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table american_db.users: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
