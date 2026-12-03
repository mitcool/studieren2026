-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2021 at 11:04 AM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 7.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `promotions`
--

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`) VALUES
(1, 'Berlin'),
(2, 'Frankfurt'),
(3, 'Munich');

-- --------------------------------------------------------

--
-- Table structure for table `custom_routes`
--

CREATE TABLE `custom_routes` (
  `id` int(11) NOT NULL,
  `url_en` varchar(191) NOT NULL,
  `url_de` varchar(191) NOT NULL,
  `name_en` varchar(191) NOT NULL,
  `name_de` varchar(191) NOT NULL,
  `action` varchar(191) NOT NULL,
  `type` varchar(191) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `custom_routes`
--

INSERT INTO `custom_routes` (`id`, `url_en`, `url_de`, `name_en`, `name_de`, `action`, `type`) VALUES
(1, '/calculator', '/calculator-de', 'calculator', 'calculator-de', 'CalculatorController@showCalculator', 'regular'),
(2, '/blog', '/blog-de', 'news', 'news-de', 'MainController@showNews', 'regular'),
(3, '/faq', '/faq-de', 'faq', 'faq-de', 'MainController@showFaq', 'regular'),
(4, '/calculator-result', '/calculator-result-de', 'calculator-result', 'calculator-result-de', 'CalculatorController@showCalcultorResult', 'regular'),
(5, '/professorship', '/professorship-de', 'professorship', 'professorship-de', 'MainController@showProfessorship', 'regular'),
(6, '/legal', '/legal-de', 'legal', 'legal-de', 'MainController@showLegal', 'regular'),
(7, '/imprint', '/imprint-de', 'imprint', 'imprint-de', 'MainController@showImprint', 'regular'),
(8, '/privacy-policy', '/privacy-policy-de', 'privacy-policy', 'privacy-policy-de', 'MainController@showPrivacyPolicy', 'regular'),
(9, '/terms-of-use', '/terms-of-use-de', 'terms-of-use', 'terms-of-use-de', 'MainController@showTermsOfUse', 'regular'),
(10, '/blog/{slug}', '/blog-de/{slug}', 'single-news', 'single-news-de', 'MainController@showSingleNews', 'slugable'),
(11, '/program/{slug}', '/program-de/{slug}', 'program', 'program-de', 'MainController@showSingleProgram', 'slugable'),
(12, '/doctoral-programs', '/doktortitel', 'programs', 'programs-de', 'MainController@showAllPrograms', 'regular');

-- --------------------------------------------------------

--
-- Table structure for table `degrees`
--

CREATE TABLE `degrees` (
  `id` int(10) UNSIGNED NOT NULL,
  `name_en` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_de` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `output_id` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `degrees`
--

INSERT INTO `degrees` (`id`, `name_en`, `name_de`, `output_id`) VALUES
(1, 'High school degree', 'Abitur', 0),
(2, 'Bachelor\'s degree', 'Bachelor-Abschluss', 2),
(3, 'Master\'s degree', 'Master-Abschluss', 1),
(4, 'State examination', 'Staatsexamen', 1),
(5, 'Diploma of university', 'Universitätsdiplom', 1),
(6, 'Diploma of university of applied science', 'Diplom der Fachhochschule', 2),
(7, 'Diploma of university of cooperative education', 'Diplom der Berufsakademie', 2),
(8, 'Aptitude test for doctorates', 'Eignungsfeststellungspüfung für Promotion', 1);

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question_en` text NOT NULL,
  `question_de` text NOT NULL,
  `answer_en` text NOT NULL,
  `answer_de` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question_en`, `question_de`, `answer_en`, `answer_de`) VALUES
(1, 'яаьо', 'аьяояьоя', 'аоаьяо', 'аьяоьяа'),
(2, 'яаьо', 'аьяояьоя', 'аоаьяо', 'аьяоьяа'),
(3, 'яаьо', 'аьяояьоя', 'аоаьяо', 'аьяоьяа'),
(4, 'яаьо', 'аьяояьоя', 'аоаьяо', 'аьяоьяа'),
(5, 'asdfadsf', 'sadfa', 'dsfasdfasd', 'fasfas'),
(6, 'adfas', 'dfasdfa', 'sdfasdfas', 'fadsf');

-- --------------------------------------------------------

--
-- Table structure for table `meta`
--

CREATE TABLE `meta` (
  `id` int(11) NOT NULL,
  `title` text DEFAULT NULL,
  `title_de` text DEFAULT NULL,
  `keywords` text DEFAULT NULL,
  `keywords_de` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_de` text DEFAULT NULL,
  `page` varchar(191) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `meta`
--

INSERT INTO `meta` (`id`, `title`, `title_de`, `keywords`, `keywords_de`, `description`, `description_de`, `page`) VALUES
(1, 'PhD programs & Postgraduate doctorates at a glance | Promotionsberatung.net', 'Alle Doktortitel und Doktorgrade im Überblick | Promotionsberatung.net', 'Test', 'Test', 'Test', 'Test', 'homepage'),
(2, 'Do a doctorate: Yes or No? Check your chances and possibilities | Promotionsberatung.net', 'Promovieren: Ja oder Nein? Checke Deine Chancen und Möglichkeiten | Promotionsberatung.net', NULL, NULL, NULL, NULL, 'calculator'),
(3, 'How to become a professor at a university? | Promotionsberatung.net', 'Wie werde ich Professor an der Universität? | Promotionsberatung.net', NULL, NULL, NULL, NULL, 'professorship'),
(4, 'Recognition of foreign doctoral degrees in Germany, Austria and Switzerland | Promotionsberatung.net', 'Anerkennung von ausländischen Doktortiteln in Deutschland, Österreich und der Schweiz | Promotionsberatung.net', NULL, NULL, NULL, NULL, 'legal'),
(5, 'Terms of use | Promotionsberatung.net', 'Nutzungsbedingungen | Promotionsberatung.net', NULL, NULL, NULL, NULL, 'terms'),
(6, 'Imprint | Promotionsberatung.net', 'Impressum | Promotionsberatung.net', NULL, NULL, NULL, NULL, 'imprint'),
(8, 'Privacy Policy | Promotionsberatung.net', 'Datenschutzrichtlinie | Promotionsberatung.net', NULL, NULL, NULL, NULL, 'privacy'),
(9, 'PhD & Postgraduate doctorates: Information about different doctoral degrees | Promotionsberatung.net', 'Promovieren: Informationen rund um den Doktortitel | Promotionsberatung.net', NULL, NULL, NULL, NULL, 'blog'),
(10, 'Questions and answers around the doctorate | Promotionsberatung.net', 'Fragen und Antworten rund um die Promotion | Promotionsberatung.net', NULL, NULL, NULL, NULL, 'faq');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2018_08_14_140743_create_news_table', 1),
(4, '2018_08_14_144755_create_appointments_table', 1),
(5, '2018_08_14_150148_create_free_hours_table', 1),
(6, '2018_08_14_150517_create_status_table', 1),
(7, '2018_08_15_074340_create_cities_table', 1),
(8, '2018_08_15_075240_create_subjects_table', 1),
(9, '2018_08_15_081359_create_guarantees_table', 1),
(10, '2018_08_15_101550_update_news_table', 1),
(11, '2018_08_16_084403_update_appointments_table', 1),
(12, '2018_08_16_084430_update_free_hours_table', 1),
(13, '2018_08_20_134623_create_degrees_table', 1),
(14, '2018_08_20_134647_create_programs_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(10) UNSIGNED NOT NULL,
  `title_en` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_de` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_en` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_de` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `picture` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug_de` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title_en`, `title_de`, `content_en`, `content_de`, `category_id`, `created_at`, `updated_at`, `picture`, `slug`, `slug_de`) VALUES
(1, 'test_enasdfasdf', 'test_deasdfas', '<p>content_ensadfsadasdfsad</p>', '<p>content_deasfdsfas</p>', 2, '2021-11-15 09:34:56', '2021-11-15 09:34:56', 'stev_1636622193.jpg', 'test-enasdfasdf', 'test-enasdfasdf-de'),
(2, 'asdfdasf', 'fsadfasdf', '<p>asdfadsfsadf</p>', '<p>sdafasdfsadf</p>', 1, '2021-11-24 10:51:23', NULL, 'ONSITES-enhances-the-attractiveness-of-its-employer-brand-with-new-benefits-and-incentives_1636635730.jpg', 'asdfdasf', 'asdfdasf-de');

-- --------------------------------------------------------

--
-- Table structure for table `news_categories`
--

CREATE TABLE `news_categories` (
  `id` int(11) NOT NULL,
  `name_en` varchar(191) NOT NULL,
  `name_de` varchar(191) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `news_categories`
--

INSERT INTO `news_categories` (`id`, `name_en`, `name_de`) VALUES
(1, 'Career', 'Career'),
(2, 'Education', 'Education'),
(6, 'safadsf', 'adsfasd');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(10) UNSIGNED NOT NULL,
  `name_en` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_de` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description_en` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description_de` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `long_description_en` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `long_description_de` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `picture` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug_de` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `text_position` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `name_en`, `name_de`, `short_description_en`, `short_description_de`, `long_description_en`, `long_description_de`, `picture`, `slug`, `slug_de`, `text_position`) VALUES
(14, 'Doctor of Business Administration (DBA)', 'Doctor of Business Administration (DBA)', 'A DBA, or Doctor of Business Administration, is usually structured for business professionals with significant experience to advance their careers into leadership and executive positions, or to teach at a university level. DBA programs are available on a full-time or part-time basis, requiring MBA, MSc, or similar master’s degrees, unless otherwise qualified in the field as determined by the admissions department.', 'A DBA, or Doctor of Business Administration, is usually structured for business professionals with significant experience to advance their careers into leadership and executive positions, or to teach at a university level. DBA programs are available on a full-time or part-time basis, requiring MBA, MSc, or similar master’s degrees, unless otherwise qualified in the field as determined by the admissions department.', '<p>A DBA is a research driven degree designed for the development of independent research skills for business practice. DBA candidates, whether in a traditional classroom setting or online, utilize applied research and are required to have advanced skills and competence in theory and its application to practice. DBA candidates also develop advanced leadership skills in strategic decision making and the ability to manage change. Aspects of the interconnected international business market and economy are examined, including globalization, ethics, social responsibility, and stakeholder relationships. Candidates of DBA programs can choose specialization areas such as marketing, leadership, entrepreneurship, global supply chain management, social impact management, and international business, among other options. DBA programs require a dissertation that must be defended in front of a panel of experts. The dissertation should impact and help elucidate the strategic issues faced in relevant professions and practices.</p>\r\n\r\n<p><strong>How DBA is different to a PhD in Business Administration?</strong></p>\r\n\r\n<p>Although both are focused on business, a DBA degree and a PhD in Business Administration are quite different. A PhD in Business Administration is a research-oriented doctoral degree ideal for those interested in pursuing a career in academia and contributing to business scholarship. A DBA degree focuses on theoretical knowledge that can be applied to the practice of business and business management.</p>\r\n\r\n<p><strong>Why get a DBA degree?</strong></p>\r\n\r\n<p>Whether you pursue a DBA degree on campus or online, DBA programs focus on providing students with real-world, business-oriented critical thinking and problem-solving skills. Earning a doctorate in business administration will equip you with working knowledge based on the latest business research, theories, and trends. This education not only identifies you as an expert in your field, but results in a tangible set of management and decision-making skills that may qualify you for senior-level leadership positions and new career opportunities. It also prepares you with advanced skills that are necessary for conducting real-world quantitative and qualitative research and publishing in research publications. With a Doctor of Business Administration, you are also set apart from those that concluded their graduate-level business education with a Master of Business Administration (MBA). &ldquo;Once an exclusive credential that signified C-suite executive material, MBAs are becoming increasingly ubiquitous,&rdquo; states US News &amp; World Report, diluting what was once a rare and highly prized degree.</p>\r\n\r\n<p>&nbsp;</p>', '<p>A DBA, or Doctor of Business Administration, is usually structured for business professionals with significant experience to advance their careers into leadership and executive positions, or to teach at a university level. DBA programs are available on a full-time or part-time basis, requiring MBA, MSc, or similar master&rsquo;s degrees, unless otherwise qualified in the field as determined by the admissions department.</p>', '1636979837.png', 'doctor-of-business-administration-dba', 'doctor-of-business-administration-dba-de', 'left');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(191) NOT NULL,
  `position` varchar(191) NOT NULL,
  `content` varchar(191) NOT NULL,
  `picture` varchar(191) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `position`, `content`, `picture`) VALUES
(2, 'John Doe', 'CEO', 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor', 'doe.png'),
(3, 'Alice Young', 'CFO', 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor', 'young.png');

-- --------------------------------------------------------

--
-- Table structure for table `texts`
--

CREATE TABLE `texts` (
  `id` int(11) NOT NULL,
  `text_en` text NOT NULL,
  `text_de` text NOT NULL,
  `name_en` varchar(191) NOT NULL,
  `name_de` varchar(191) NOT NULL,
  `page` varchar(191) NOT NULL,
  `type` varchar(191) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `texts`
--

INSERT INTO `texts` (`id`, `text_en`, `text_de`, `name_en`, `name_de`, `page`, `type`) VALUES
(1, 'Professorship', 'Professur', 'Title (EN)', 'Title (DE)', 'professorship', 'short'),
(2, 'If you would like to become a professor at a German university, you have to use the time after completing your doctorate to attain “eligibility for professorship”. Depending on your subject, research focus and academic interest, this postdoctoral qualification phase can differ considerably.', 'If you would like to become a professor at a German university, you have to use the time after completing your doctorate to attain “eligibility for professorship”. Depending on your subject, research focus and academic interest, this postdoctoral qualification phase can differ considerably.', 'Short description (EN)', 'Short description (DE)', 'professorship', 'short'),
(3, 'Professor (commonly abbreviated as Prof.) is an academic rank at universities and other post-secondary education and research institutions in most countries. Literally, professor derives from Latin as a \"person who professes\". Professors are usually experts in their field and teachers of the highest rank. In most systems of academic ranks, \"professor\" as an unqualified title refers only to the most senior academic position, sometimes informally known as \"full professor\". In some countries and institutions, the word \"professor\" is also used in titles of lower ranks such as associate professor and assistant professor; this is particularly the case in the United States, where the unqualified word is also used colloquially to refer to associate and assistant professors as well. This usage would be considered incorrect among other academic communities. However, the unqualified title \"Professor\" designated with a capital letter nearly always refers to a full professor.', 'Professor (üblicherweise abgekürzt als Prof.) ist ein akademischer Rang an Universitäten und anderen postsekundären Bildungs- und Forschungseinrichtungen in den meisten Ländern. Der Begriff Professor stammt aus dem Lateinischen und bedeutet so viel wie \"jemand, der sich bekennt\". Professoren sind in der Regel Experten auf ihrem Gebiet und Lehrer der höchsten Stufe. In den meisten Systemen akademischer Ränge bezieht sich \"Professor\" als unqualifizierter Titel nur auf die höchste akademische Position, die manchmal informell als \"ordentlicher Professor\" bezeichnet wird. In einigen Ländern und Institutionen wird das Wort \"Professor\" auch in Titeln niedrigerer Ränge wie \"Associate Professor\" und \"Assistant Professor\" verwendet; dies ist insbesondere in den Vereinigten Staaten der Fall, wo das unqualifizierte Wort umgangssprachlich auch für Associate und Assistant Professors verwendet wird. In anderen akademischen Gemeinschaften würde diese Verwendung als nicht korrekt angesehen werden. Der unqualifizierte Titel \"Professor\", der mit einem Großbuchstaben gekennzeichnet ist, bezieht sich jedoch fast immer auf einen ordentlichen Professor.', 'Body (EN)', 'Body (DE)', 'professorship', 'long'),
(4, 'Don’t Step into Doctoral', 'Don’t Step into Doctoral', 'first-section-heading-2', 'first-section-heading-2', 'homepage', 'short'),
(5, 'Studies Unprepared', 'Studies Unprepared', 'first-section-subheading-1', 'first-section-subheading-1', 'homepage', 'short'),
(6, 'Help is on the way below', 'Help is on the way below', 'first-section-subheading-2', 'first-section-subheading-2', 'homepage', 'short'),
(7, 'Just hit the button', 'Just hit the button', 'first-section-heading', 'first-section-heading', 'homepage', 'short'),
(12, 'Contact Us', 'Contact Us', 'Contact Button Text (En)', 'Contact Button Text (De)', 'homepage', 'short'),
(13, 'Just a few reasons to hire us\r\n', 'Just a few reasons to hire us\r\n', 'Reasons to hire us heading(EN)', 'Reasons to hire us heading(DE)', 'homepage', 'short'),
(14, 'Personal', 'Personal', 'First Reason Heading(En)', 'First Reason Heading(De)', 'homepage', 'short'),
(15, 'Its all about you', 'Its all about you', 'First Reason Description(En)', 'First Reason Description(De)', 'homepage', 'short'),
(16, 'Commitment', 'Commitment', 'Second Reason Heading (EN)', 'Second Reason Heading (DE)', 'homepage', 'short'),
(17, 'We will do whatever has to be done', 'We will do whatever has to be done', 'Second Reason Content(EN)', 'Second Reason Content(DE)', 'homepage', 'short'),
(18, 'Professionalism', 'Professionalism', 'Third Reason Heading(EN)', 'Third Reason Heading(DE)', 'homepage', 'short'),
(19, 'Over 20 years of experience in the field of Postgraduate Education', 'Over 20 years of experience in the field of Postgraduate Education', 'Third Reason Content(EN)', 'Third Reason Content(DE)', 'homepage', 'short'),
(20, 'Flexibility', 'Flexibility', 'Fourth Reason Heading(EN)', 'Fourth Reason Heading(DE)', 'homepage', 'short'),
(21, 'Whatever is your agenda we can work it out', 'Whatever is your agenda we can work it out', 'Fourth Reason Content(EN)', 'Fourth Reason Content(DE)', 'homepage', 'short'),
(22, 'Network', 'Network', 'Fifth Reason Heading(EN)', 'Fifth Reason Heading(DE)', 'homepage', 'short'),
(23, 'Academic partners across the whole world', 'Academic partners across the whole world', 'Fifth Reason Content(EN)', 'Fifth Reason Content(DE)', 'homepage', 'short'),
(24, 'Feature Title', 'Feature Title', 'Sixth Reason Heading(EN)', 'Sixth Reason Heading(DE)', 'homepage', 'short'),
(25, 'Describe Feature in a Sentence', 'Describe Feature in a Sentence', 'Sixth Reason Content(EN)', 'Sixth Reason Content(DE)', 'homepage', 'short'),
(26, 'With Promotionsberatung to your doctorate', 'With Promotionsberatung to your doctorate', 'Doctotrate section heading(EN)', 'Doctotrate section heading(DE)', 'homepage', 'short'),
(27, 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est.', 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est.', 'Doctorate section description(EN)', 'Doctorate section description(DE)', 'homepage', 'short'),
(28, 'Check your chances', 'Check your chances', 'Check Your Chances Button(EN)', 'Check Your Chances Button(DE)', 'homepage', 'short'),
(29, 'High status', 'High status', 'Doctorate Info-1 Heading(EN)', 'Doctorate Info-1 Heading(DE)', 'homepage', 'short'),
(30, 'Increase your social standing and be respected professional\r\n\r\n', 'Increase your social standing and be respected professional\r\n\r\n', 'Doctorate Info-1 Content(EN)', 'Doctorate Info-1 Content(DE)', 'homepage', 'short'),
(31, 'Professional Growth', 'Professional Growth', 'Doctorate Info-2 Heading(EN)', 'Doctorate Info-2 Heading(EN)', 'homepage', 'short'),
(32, 'Advance your career and earn higher salary', 'Advance your career and earn higher salary', 'Doctorate Info-2 Content(EN)', 'Doctorate Info-2 Content(EN)', 'homepage', 'short'),
(33, 'Networking', 'Networking', 'Doctorate-info-3 Heading(EN)', 'Doctorate-info-3 Heading(DE)', 'homepage', 'short'),
(34, 'Access new networks and build mutually beneficial relationship', 'Access new networks and build mutually beneficial relationship', 'Doctorate-info-3 Content(EN)', 'Doctorate-info-3 Content(DE)', 'homepage', 'short'),
(35, 'Doctoral Programs', 'Doctoral Programs', 'Programs Section Heading(EN)', 'Programs Section Heading(EN)', 'homepage', 'short'),
(36, 'Promotionsberatung\'s Guarantees', 'Promotionsberatung\'s Guarantees', 'Guarantees Section Heading(EN)', 'Guarantees Section Heading(DE)', 'homepage', 'short'),
(37, 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor', 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor', 'Guarantees Section Content(EN)', 'Guarantees Section Content(DE)', 'homepage', 'short'),
(38, 'Accredited universities', 'Guarantees Info-1 Heading(DE)', 'Accredited universities', 'Guarantees Info-1 Heading(EN)', 'homepage', 'short'),
(39, 'lorem ipsum dolor sit amet lorem, consectetur adipisicing elit', 'lorem ipsum dolor sit amet lorem, consectetur adipisicing elit', 'Guarantees Info-1 Content(DE)', 'Guarantees Info-1 Content(DE)', 'homepage', 'short'),
(40, 'Focus on your education', 'Focus on your education', 'Guarantees Info-2 Heading(EN)', 'Guarantees Info-2 Heading(DE)', 'homepage', 'short'),
(41, 'lorem ipsum dolor sit amet lorem, consectetur adipisicing elit', 'lorem ipsum dolor sit amet lorem, consectetur adipisicing elit', 'Guarantees Info-2 Content(EN)', 'Guarantees Info-2 Content(DE)', 'homepage', 'short'),
(42, 'Always 100% Online', 'Always 100% Online', 'Guarantees Info-3 Heading(EN)', 'Guarantees Info-3 Heading(DE)', 'homepage', 'short'),
(43, 'lorem ipsum dolor sit amet lorem, consectetur adipisicing elit', 'lorem ipsum dolor sit amet lorem, consectetur adipisicing elit', 'Guarantees Info-3 Content(DE)', 'Guarantees Info-3 Content(DE)', 'homepage', 'short'),
(44, 'What our Customers Say', 'What our Customers Say', 'Testimonials Section Heading(EN)', 'Testimonials Section Heading(DE)', 'homepage', 'short'),
(45, 'Legal Situation', 'Legal Situation', 'Page Heading(EN)', 'Page Heading(DE)', 'legal', 'short'),
(46, 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna.', 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna.', 'Germany-Legal-Content(EN)', 'Germany-Legal-Content(DE)', 'legal', 'long'),
(47, 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna.', 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna.', 'Austria-Legal-Content(EN)', 'Austria-Legal-Content(DE)', 'legal', 'long'),
(48, 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna.', 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna.', 'Switzerland-Legal-Content(EN)', 'Switzerland-Legal-Content(DE)', 'legal', 'long'),
(49, '<p>Imprint (EN)Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet</p>', '<p>Imprint (DE) Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet</p>', 'Imprint(EN)', 'Imprint(DE)', 'imprint', 'long'),
(50, '<p>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet</p>', '<p>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet</p>', 'Terms of use(EN)', 'Terms of use(DE)', 'terms', 'long'),
(51, '<p>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet</p>', '<p>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit ametLorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet</p>', 'Privacy policy (EN)', 'Privacy policy (DE)', 'privacy', 'long'),
(52, 'DOCTORAL PROGRAMS', 'DOCTORAL PROGRAMS', 'PROGRAMS HEADER AND FOOTER LINK(EN)', 'PROGRAMS HEADER AND FOOTER LINK(DE)', 'footer', 'short'),
(53, 'CHANCES CALCULATOR', 'CHANCES CALCULATOR', 'CALCULATOR HEADER AND FOOTER LINK (EN)', 'CALCULATOR HEADER AND FOOTER LINK (DE)', 'footer', 'short'),
(54, 'PROFESSORSHIP', 'PROFESSORSHIP', 'PROFESSORSHIP HEADER AND FOOTER(EN)', 'PROFESSORSHIP HEADER AND FOOTER(DE)', 'footer', 'short'),
(55, 'LEGAL SITUATION', 'LEGAL SITUATION', 'LEGAL HEADER AND FOOTER(EN)', 'LEGAL HEADER AND FOOTER(DE)', 'footer', 'short'),
(56, 'BLOG', 'BLOG', 'BLOG HEADER AND FOOTER(EN)', 'BLOG HEADER AND FOOTER(DE)', 'footer', 'short'),
(57, 'FAQ', 'FAQ', 'FAQ HEADER AND FOOTER(EN)', 'FAQ HEADER AND FOOTER(DE)', 'footer', 'short'),
(58, 'Copyright 2021 - All right Reserved. Various trademarks held by their respective owners.', 'Copyright 2021 - All right Reserved. Various trademarks held by their respective owners.', 'COPYRIGHT TEXT(EN)', 'COPYRIGHT TEXT(DE)', 'footer', 'short'),
(59, 'Terms of Use', 'Terms of Use', 'TERMS OF USE LINK FOOTER(EN)', 'TERMS OF USE LINK FOOTER(DE)', 'footer', 'short'),
(60, 'Privacy Policy', 'Privacy Policy', 'PRIVACY LINK FOOTER (EN)', 'PRIVACY LINK FOOTER (DE)', 'footer', 'short'),
(61, 'Imprint', 'Imprint', 'IMPRINT(EN)', 'IMPRINT(DE)', 'footer', 'short'),
(62, 'Cookies', 'Cookies', 'COOKIES LINK FOOTER(EN)', 'COOKIES LINK FOOTER(DE)', 'footer', 'short'),
(63, 'Get in touch', 'Get in touch', 'Contact Modal Heading(EN)', 'Contact Modal Heading(DE)', 'footer', 'short'),
(64, 'Fill in the form below so we can provide you a free advisory service and discuss your steps towards doctoral studies.', 'Fill in the form below so we can provide you a free advisory service and discuss your steps towards doctoral studies.', 'Contact Modal CONTENT(EN)', 'Contact Modal CONTENT(DE)', 'footer', 'short'),
(65, 'First Name', 'First Name', 'Contact Modal First Name(EN)', 'Contact Modal First Name(DE)', 'footer', 'short'),
(66, 'Last name', 'Last name', 'Contact Modal Last Name(En)', 'Contact Modal Last Name(DE)', 'footer', 'short'),
(67, 'Email Address', 'Email Address', 'Contact Modal Email(EN)', 'Contact Modal Email(DE)', 'footer', 'short'),
(68, 'Phone number (optional)', 'Phone number (optional)', 'Contact Modal Phone(EN)', 'Contact Modal Phone(DE)', 'footer', 'short'),
(69, 'Message', 'Message', 'Contact Modal Message(EN)', 'Contact Modal Message(DE)', 'footer', 'short'),
(70, 'Send Message', 'Send Message', 'Contact Modal Send Button(EN)', 'Contact Modal Send Button(DE)', 'footer', 'short'),
(71, 'FAQ', 'FAQ', 'FAQ HEADER AND FOOTER(EN)', 'FAQ HEADER AND FOOTER(DE)', 'header', 'short'),
(72, 'BLOG', 'BLOG', 'BLOG HEADER AND FOOTER(EN)', 'BLOG HEADER AND FOOTER(DE)', 'header', 'short'),
(73, 'LEGAL SITUATION', 'LEGAL SITUATION', 'LEGAL HEADER AND FOOTER(EN)', 'LEGAL HEADER AND FOOTER(DE)', 'header', 'short'),
(74, 'PROFESSORSHIP', 'PROFESSORSHIP', 'PROFESSORSHIP HEADER AND FOOTER(EN)', 'PROFESSORSHIP HEADER AND FOOTER(DE)', 'header', 'short'),
(75, 'CHANCES CALCULATOR', 'CHANCES CALCULATOR', 'CALCULATOR HEADER AND FOOTER LINK (EN)', 'CALCULATOR HEADER AND FOOTER LINK (DE)', 'header', 'short'),
(76, 'DOCTORAL PROGRAMS', 'DOCTORAL PROGRAMS', 'PROGRAMS HEADER LINK(EN)', 'PROGRAMS HEADER AND FOOTER LINK(DE)', 'header', 'short'),
(77, 'Contact Us', 'Kontakt uns', 'CONTACT BUTTON HEADER(EN)', 'CONTACT BUTTON HEADER(DE)', 'header', 'short'),
(78, 'Click on your degrees?', 'Click on your degrees?', 'Calculator main heading (EN)', 'Calculator main heading (DE)', 'calculator', 'short'),
(79, 'English', 'Englisch', 'English word(EN)', 'English word(DE)', 'calculator', 'short'),
(80, 'German', 'Deutsch', 'German word(EN)', 'German word(DE)', 'calculator', 'short'),
(81, 'Neither', 'Weder', 'Neither word(EN)', 'Neither word(DE)', 'calculator', 'short'),
(82, 'Higher Education Institution', 'Hochschuleinrichtung', 'Higher education(EN)', 'Higher education(DE)', 'calculator', 'short'),
(83, 'Further Education Institution', 'Weiterbildungseinrichtung', 'Further education(EN)', 'Further education(DE)', 'calculator', 'short'),
(84, 'Peer-Reviewed Journal\r\n', 'Peer-Reviewed Zeitschrift', 'Peer Journal(EN)', 'Peer Journal(DE)', 'calculator', 'short'),
(85, 'Regular Journal', 'Reguläre Zeitschrift', 'Regular Journal', 'Reguläre Zeitschrift', 'calculator', 'short'),
(86, 'Conference Paper', 'Konferenzpapier', 'Conference Paper(EN)', 'Conference Paper(DE)', 'calculator', 'short'),
(87, 'Previous', 'Previous', 'Previous Button (EN)', 'Previous Button (DE)', 'calculator', 'short'),
(88, 'Next', 'Next', 'Next Button (EN)', 'Next Button (DE)', 'calculator', 'short'),
(89, 'Finish', 'Finish', 'Finish button (EN)', 'Finish button (DE)', 'calculator', 'short'),
(90, 'Please specify', 'Please specify DE', 'Please specify (EN)', 'Please specify (DE)', 'calculator', 'short'),
(91, 'How many years?', 'How many years? DE', 'How many years placeholder(EN)', 'How many years placeholder(DE)', 'calculator', 'short'),
(92, 'How many?', 'How many?', 'How many placeholder(EN)', 'How many placeholder(DE)', 'calculator', 'short'),
(93, 'Contact Us', 'Contact Us', 'Contact button (EN)', 'Contact button (DE)', 'calculator-result', 'short'),
(94, 'Start over', 'Start over', 'Start over button(EN)', 'Start over button(DE)', 'calculator-result', 'short');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Mathias', 'mathias.kunze@onsites.com', '$2y$12$m.qDRi6x9STa8Dz/OddP2eChykmr/Z1pMKeKNuuv.2iAYPKY9KLlq', '+41 44 586 8130', NULL, '2020-04-09 21:00:00', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `custom_routes`
--
ALTER TABLE `custom_routes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `degrees`
--
ALTER TABLE `degrees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meta`
--
ALTER TABLE `meta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news_categories`
--
ALTER TABLE `news_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `texts`
--
ALTER TABLE `texts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `custom_routes`
--
ALTER TABLE `custom_routes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `degrees`
--
ALTER TABLE `degrees`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `meta`
--
ALTER TABLE `meta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `news_categories`
--
ALTER TABLE `news_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `texts`
--
ALTER TABLE `texts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
