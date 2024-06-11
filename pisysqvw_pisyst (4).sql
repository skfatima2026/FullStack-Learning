-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 10, 2024 at 01:05 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pisysqvw_pisyst`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_about_us`
--

CREATE TABLE `tbl_about_us` (
  `id` int(10) UNSIGNED NOT NULL,
  `about_us_description` text DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `created` datetime DEFAULT NULL,
  `updated` datetime DEFAULT NULL,
  `title` varchar(110) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_about_us`
--

INSERT INTO `tbl_about_us` (`id`, `about_us_description`, `status`, `created`, `updated`, `title`) VALUES
(1, 'Siddhatva Engineering Pvt Ltd epitomizes excellence in precision machined products, certified with ISO 9001:2015 credentials.\r\n\r\nThis means that Siddhatva Engineering Pvt Ltd is known for being exceptional in creating highly accurate and precisely manufactured products. Additionally, the company holds a certification denoting its adherence to the ISO 9001:2015 quality management standards, highlighting its commitment to maintaining high-quality standards in its manufacturing processes and operations.\r\n\r\n\"Our unwavering commitment extends to the Oil and Gas, Automobile, Aerospace, and Defense sectors, where we meticulously engineer bespoke solutions.\"\r\n\r\nThe company\'s dedication is not limited to its products alone but also extends to specific industries, such as Oil and Gas, Automobile, Aerospace, and Defense. Within these sectors, Siddhatva Engineering Pvt Ltd focuses on crafting custom-tailored solutions. This involves meticulous engineering processes to create unique and specialized products that meet the distinctive needs and requirements of each industry.\r\n\r\n\"By consistently surpassing industry standards, we ensure our components align with the intricate demands and uphold the highest performance benchmarks within these pivotal industries.\"\r\n\r\nHere, the emphasis is on the company\'s commitment to excellence. Siddhatva Engineering Pvt Ltd consistently goes beyond the set benchmarks established by the respective industries. This commitment ensures that their components not only meet but also exceed the rigorous requirements of these industries, maintaining the highest levels of performance and quality.', 1, '2022-08-09 18:37:43', '2024-03-09 15:08:00', 'Our History'),
(2, 'To create long-term relationship by meeting or exceeding our customer’s expectations of quality as we deliver our products and services on time and on budget. Be unique and strive for innovation in every product we deliver.', 1, '2023-09-27 12:01:54', '2024-02-07 22:05:00', 'Our Mission'),
(3, 'Count on us as partner for innovation and excellence. We specialize in delivering customized solutions that drive your business to new heights, establishing unparalleled benchmarks of quality and dependability across all industries we cater to.', 1, '2023-09-27 12:01:54', '2024-02-09 22:41:00', ' Our Vision'),
(4, 'Treating people with respect forms the cornerstone of our value,fostering trust & collaboration in every interaction.Our relentless pursuit of customer satisfaction ensures that we deliver on our promise of providing the right solution,at right time.', 1, '2023-11-02 14:37:08', '2024-02-09 16:11:00', ' Our Values');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_achivements`
--

CREATE TABLE `tbl_achivements` (
  `id` int(4) NOT NULL,
  `title` varchar(50) NOT NULL,
  `status` int(4) NOT NULL,
  `created` datetime(6) NOT NULL,
  `updated` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_achivements`
--

INSERT INTO `tbl_achivements` (`id`, `title`, `status`, `created`, `updated`) VALUES
(1, 'Best Management', 1, '2023-09-25 17:04:00.000000', '2024-02-06 10:54:00.000000'),
(2, 'Best Product', 1, '2023-09-27 13:02:00.000000', '2024-01-31 09:51:00.000000'),
(3, 'Best Service', 1, '2023-09-27 12:01:54.000000', '2023-11-02 19:39:00.000000');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_name` varchar(500) DEFAULT NULL,
  `admin_email` varchar(500) NOT NULL,
  `admin_contact` varchar(500) NOT NULL,
  `admin_password` varchar(500) NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `admin_name`, `admin_email`, `admin_contact`, `admin_password`, `status`, `created`, `updated`) VALUES
(1, 'Siddhatva Admin', 'mandar.sonawane@pisystindia.com', '7387776650', '$2y$12$hXf95Fxiw3A7tnsIMkUe5.7touFcbj6m.wv9.81hSelReaZFlZSj.', 1, '2022-01-03 00:00:00', '2023-12-13 13:08:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin_logs`
--

CREATE TABLE `tbl_admin_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` varchar(500) NOT NULL,
  `action` varchar(500) NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_admin_logs`
--

INSERT INTO `tbl_admin_logs` (`id`, `admin_id`, `action`, `status`, `created`, `updated`) VALUES
(1, '1', 'Siddhatva Admin Updated Details Of Siddhatva Admin', 1, '2023-10-31 17:33:37', '2023-10-31 17:33:37'),
(2, '1', 'Siddhatva Admin Updated Details Of Siddhatva Admin', 1, '2023-10-31 17:33:42', '2023-10-31 17:33:42'),
(3, '1', 'Siddhatva Admin Updated Details Of Siddhatva Admin', 1, '2023-10-31 17:34:00', '2023-10-31 17:34:00'),
(4, '1', 'Siddhatva Admin Updated Details Of Siddhatva Admin', 1, '2023-11-03 15:23:35', '2023-11-03 15:23:35'),
(5, '1', 'Siddhatva Admin Updated Details Of Siddhatva Admin', 1, '2023-11-03 15:40:07', '2023-11-03 15:40:07'),
(6, '1', 'Siddhatva Admin Updated Details Of Siddhatva Admin', 1, '2023-11-03 15:41:01', '2023-11-03 15:41:01'),
(7, '1', 'Siddhatva Admin Updated Details Of Siddhatva Admin', 1, '2023-11-03 15:42:47', '2023-11-03 15:42:47'),
(8, '1', 'Siddhatva Admin Updated Details Of Siddhatva Admin', 1, '2023-12-13 13:07:33', '2023-12-13 13:07:33'),
(9, '1', 'Siddhatva Admin Updated Details Of Siddhatva Admin', 1, '2023-12-13 13:08:00', '2023-12-13 13:08:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_banner`
--

CREATE TABLE `tbl_banner` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(500) NOT NULL,
  `subtitle` varchar(500) NOT NULL,
  `banner_image` varchar(500) NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_banner`
--

INSERT INTO `tbl_banner` (`id`, `title`, `subtitle`, `banner_image`, `status`, `created`, `updated`) VALUES
(1, 'Demo', 'demo', '1645857780527.png', 1, '2022-02-26 12:12:59', '2022-07-25 17:50:52'),
(2, 'demo', 'demo', '1645858065174.png', 1, '2022-02-26 12:13:46', '2022-07-25 17:51:02'),
(3, 'Demo', 'demo', '1645857869305.png', 1, '2022-02-26 12:14:29', '2022-07-25 17:51:41');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_blogs`
--

CREATE TABLE `tbl_blogs` (
  `id` int(10) NOT NULL,
  `title` varchar(100) NOT NULL,
  `date` varchar(10) NOT NULL,
  `subtitle` varchar(500) NOT NULL,
  `image` varchar(20) NOT NULL,
  `description` varchar(2000) NOT NULL,
  `category_id` int(10) NOT NULL,
  `empimage` varchar(50) NOT NULL,
  `empname` varchar(50) NOT NULL,
  `empposition` varchar(50) NOT NULL,
  `tagline` varchar(300) NOT NULL,
  `status` varchar(5) NOT NULL,
  `updated` varchar(6) NOT NULL,
  `created` varchar(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_blogs`
--

INSERT INTO `tbl_blogs` (`id`, `title`, `date`, `subtitle`, `image`, `description`, `category_id`, `empimage`, `empname`, `empposition`, `tagline`, `status`, `updated`, `created`) VALUES
(1, 'Our Eco-Friendliness Taking up Environmental Responsibilities.\r\n\r\n', '2023-12-20', 'We have developed the contact label to make this clear. This will soon provide a visual representation of every action inside our sustainability plan.', '1706600625374.png', 'Bringing sustainability to light together\r\nSustainability is a problem that impacts every aspect of our business. Our goal is to demonstrate that we are at the forefront of the heavy metal business. In order to achieve this, we have created our own logo, which you will come into contact with anytime we utilise it to denote our environmental initiatives.\r\n\r\nHowever, together, we can only accomplish greater sustainability! ConnACT is a word that we created by combining the words \"(connected)\" and \"act\" to mean precisely that: we all act in unison, band together, and take action to promote greater sustainability in this solidarity. The phrase \"Together for Sustainability\" emphasizes even more how important it is for us to work together to create a more sustainable future. Our veins are filled with metal. However, metal rather than lush meadows is the Centre of our universe. That is evident from our sustainability label. A globe paired with the hue CeraTeal on a metal plate This serene blue-green colour brings back thoughts of the lake and the ocean\'s sustainability.\r\n\r\nThe location that is so deeply associated with the history of our company is Plansee in Austria. It can be useful to know how many words are in a text. For instance, an author may be required to write a certain number of words for an article, essay, report, tale, book, or other type of writing. Word Counter will assist in ensuring that the text hits a\r\n\r\nparticular criteria or adheres to a word count restriction.\r\n', 2, '1704972352980.png', 'Orion Blazeheart', 'HR', 'Together for sustainability To highlight the contact – Together sustainability idea, the communication materials were created around real people working at CERATIZIT. In several shootings, we already captured many', '1', '2024-0', '2023-1'),
(6, 'Our Sustainability Label: Embracing Environmental Responsibility', '2023-12-12', 'Future tungsten and cobalt supply must be guaranteed, and this is still a major worry. Will there be an ongoing ease of access to these resources?', '1706600916771.png', 'One of the most important materials in tool manufacture is carbide, which is essentially a combination of tungsten (W) and cobalt (Co). These metals are valuable in a number of industries due to reasons other than their primary use. The process of extracting tungsten and cobalt from ores requires substantial energy and financial investments, as the contents of these minerals can range from 65% to 90%. These resources are expected to last 60 to 70 years at current extraction and consumption rates, but their rising applications, especially in the electric mobility and energy sectors, indicate a heightened demand, raising concerns about their future availability.\r\n\r\nWith a deep-seated reverence for our planet, CERATIZIT champions resource efficiency through a tapestry of innovative programs. At the heart lies our pioneering closed-loop recycling initiative, meticulously weaving discarded tools back into the very fabric of our production, achieving a remarkable 92% integration of eco-friendly practices. This unwavering pursuit isn\'t merely a statistic; it\'s woven into the DNA of our operations, reducing carbon emissions by an astounding 20% and diverting tons of precious resources from landfills each year.', 2, '1704966700514.png', 'Eldora Skyler', 'Guest', '     Objectives of the CERATIZIT Group\'s strategy on responsible buying Reducing reliance on specific areas and vendors cooperation with TI-CMC members standardised procedure for verifying producers\' adherence to specifications.', '1', '2024-0', '2023-1'),
(7, 'Craft the Unexpected: Unleashing the Power of Sidhhatva\'s Breakthrough Tools', '2023-12-05', 'Explore revolutionary solutions shaping Our Industry\'s future. Dive into innovation, where possibilities unfold, and embrace a journey forward.', '1702723766307.jpeg', 'In the realm of tools and innovation, Sidhhatva stands as a beacon, synonymous with pushing boundaries and igniting revolutions. We transcend the conventional, viewing our creations not merely as instruments but as portals to boundless possibilities. Within the core of Sidhhatva\'s ethos, crafting tools extends beyond the realms of metal and gears.\r\n\r\nEnvision a world where limitations are mere suggestions, where obstacles yield to the precision of your touch, empowered by cutting-edge technology. Efficiency ceases to be a mere buzzword; it becomes a palpable reality woven into the fabric of every creation. Sidhhatva invites you to join a journey into a realm where possibilities are limitless, where tools are not just utilitarian but transformative agents.\r\n\r\nIn our envisioned world, Sidhhatva helps you build a reality where limitations dissolve and innovation thrives. Each revolutionary tool is a brick in the foundation of progress.\r\n\r\nStep beyond the blueprints and anticipated norms, entering the workshop of tomorrow with Sidhhatva. Here, we don\'t merely forge tools; we forge a new era of innovation. Sidhhatva is more than a name; it\'s a conduit to the future, waiting to be crafted.\r\n\r\nThis is an invitation to be part of the transformative journey, where Sidhhatva emerges as the architect of tomorrow\'s landscape, breaking barriers, and defining a new narrative for innovation. Join us, and together, let\'s shape the future, one revolutionary tool at a time.', 3, '1702723766683.jpeg', 'Ramchandra Dubal', 'Business Development Manager', 'Shape tomorrow today with Sidhhatva\'s cutting-edge tools—reimagine the possible. Embrace innovation, redefine boundaries, and pioneer the extraordinary. Redefine boundaries, pioneer the extraordinary, and shape a limitless future.', '1', '2024-0', '2023-1'),
(8, 'Tailored Excellence: Making Special Tools to Meet Your Industry\'s Requirements.', '2023-12-13', 'Increasing Performance by Redefining Custom Tools for Your Specific Needs and Using Precision Engineering.', '1706600457136.png', 'With our in-depth blog series, take a fascinating trip into the realm of tool management. We expose the inner workings of precision engineering and the creativity involved in the creation of unique tools. Explore the complex workflow from ideation to the painstaking fabrication of customised instruments, and observe the marriage of state-of-the-art technology and specialised knowledge.\r\n\r\nExplore the complex world of precision engineering\'s effects on industrial environments and learn how specialised instruments improve output, simplify processes, and raise productivity standards in a variety of industries.\r\n\r\nDiscover firsthand how unique tools can revolutionise as we go through the advantages they provide. With their ability to maximise productivity and achieve unmatched precision, these specially designed solutions raise the bar for manufacturing. Accept this story, which shows how customised tools turn into essential assets that help companies grow.\r\n\r\nThis is an invitation to be part of the transformative journey, where Sidhhatva emerges as the architect of tomorrow\'s landscape, breaking barriers, and defining a new narrative for innovation. Join us, and together, let\'s shape the future, one revolutionary tool at a time.', 2, '17049688694.png', 'Xander Frostbane', 'Employee', '     Advanced Measurements & Sizes: Customising Instruments to Meet Your Requirements Expansion of Precision: Creating Instruments of Different Dimensions for Improved Efficiency Elevated Dimensions: Tools Customised to Meet the Needs of Various Industries.', '1', '2024-0', '2023-1'),
(9, 'Quality Crafted, Tool by Tool: Unlocking Excellence with Sidhhatva\'s Management Edge.', '2023-10-04', 'Beyond inventory, beyond spreadsheets – discover the holistic approach to tool management that empowers manufacturing mastery.', '1704970716157.png', 'In the intricate ballet of the manufacturing floor, each element plays a vital role. The rhythmic hum of machines, the synchronized dance of skilled hands, and the silent power of precision tools – all seamlessly harmonize to bring forth creations of unrivaled quality. Yet, often shrouded beneath the surface of this high-octane choreography lies a silent hero: tool management.\r\n\r\n At Sidhhatva, we don\'t see tool management as mere inventory control or tedious spreadsheets; we envision it as an intricate tapestry woven with threads of precision, optimization, and human empowerment. It\'s where quality takes root, not as an afterthought, but as the natural consequence of meticulous control and expert collaboration.\r\n\r\nImagine a symphony of efficiency, where tools aren\'t just metal and gears, but extensions of your team\'s expertise. Our cutting-edge software becomes the conductor, orchestrating a flawless performance. Predictive maintenance algorithms whisper ahead, ensuring proactive care before downtime disrupts the rhythm. Calibration, the silent guardian of confidence, becomes a seamless process, guaranteeing consistent, flawless results in every piece.\r\n\r\n But technology is just a canvas. To paint a masterpiece, we invest in people. Our user-friendly tools and comprehensive training programs empower your operators, transforming them into masters of their instruments. Every wrench, drill, and gauge becomes an extension of their skill, wielded with knowledge and confidence.', 4, '1704970716734.png', 'Thaddeus Stormrider', 'MANAGER', 'Experience precision in manufacturing with Sidhhatva\'s Tool Management. Elevate quality as our cutting-edge solutions redefine the standards, forging a path where excellence meets innovation. Each tool embodies a commitment to excellence.', '1', '2024-0', '2024-0'),
(10, 'Beyond Inventory: Unlocking Manufacturing Excellence with Sidhhatva\'s Tool Mastery', '2023-11-24', 'Dive deep into the silent hero of quality - a holistic approach to tool management that propels your efficiency and precision.', '1704972273230.png', 'The manufacturing floor hums with an intricate ballet of synchronized motion. Machines whir, skilled hands move with practiced precision, and every element plays its part in crafting impeccable products. Yet, hidden within this symphony of production lies a silent conductor, often overlooked yet wielding immense power: Siddhatva\'s Tool Mastery.\r\n\r\n At Siddhatva, we don\'t merely manage tools; we elevate them to instruments of excellence. We understand that true quality begins not on the assembly line, but at the foundation – with a holistic approach to tool control that unlocks their full potential.\r\n\r\n Imagine a world where lost tools and misplaced inventory are a distant memory, replaced by instant access and optimal utilization. Our advanced software becomes the watchful overseer, tracking every wrench, drill, and gauge with meticulous precision. Predictive maintenance whispers the secrets of future wear and tear, ensuring proactive care before breakdowns disrupt your flow. Calibration, the silent guardian of confidence, becomes a seamless process, guaranteeing consistent, flawless results in every piece you forge.\r\n\r\n But technology is just the canvas. To paint a masterpiece, we invest in the artists. Our user-friendly tools and comprehensive training programs empower your operators, transforming them into masters of their instruments. Every wrench becomes an extension of their skill, wielded with knowledge and confidence.\r\n\r\n ', 4, '1704972273584.png', 'Seraphina Nightshade', 'Employee', 'Craft impeccable products, not spreadsheets. Sidhhatva\'s Tool Mastery ensures quality, one wrench at a time. Elevate your craftsmanship with Sidhhatva\'s Tool Mastery. Say goodbye to spreadsheets and hello to impeccable products. ', '1', '2024-0', '2024-0'),
(11, 'aaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaay', '2024-02-08', 'aaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaax', '1707232097368.png', 'aaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaay', 3, '1707232097705.png', 'aaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaay', 'aaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaay', 'aaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaayaaaaaaaaaaaaaaaaaaahaaaaahaaaaahaaaaaaaaaaaaaaaaay', '0', '2024-0', '2024-0');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_blogs_category`
--

CREATE TABLE `tbl_blogs_category` (
  `id` int(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `status` varchar(2) NOT NULL,
  `created` date NOT NULL,
  `updated` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_blogs_category`
--

INSERT INTO `tbl_blogs_category` (`id`, `name`, `status`, `created`, `updated`) VALUES
(2, 'Industrial', '1', '2023-12-04', '2024-02-02'),
(3, 'Innovative Tool', '1', '2023-12-16', '2024-02-02'),
(4, 'Quality', '1', '2023-12-16', '2023-12-16'),
(5, 'aaa', '1', '2024-01-08', '2024-02-07');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand`
--

CREATE TABLE `tbl_brand` (
  `id` int(10) NOT NULL,
  `image` varchar(200) NOT NULL,
  `name` varchar(30) NOT NULL,
  `status` int(1) NOT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_brand`
--

INSERT INTO `tbl_brand` (`id`, `image`, `name`, `status`, `created`, `updated`) VALUES
(5, '1704958967180.png', 'aaaa', 1, '2023-09-29 11:50:00', '2024-02-12 11:49:00'),
(6, '1704959308523.png', 'alibaba', 1, '2023-09-30 13:18:00', '2024-02-12 11:49:00'),
(7, '1705119894910.png', 'sss', 1, '2023-09-30 13:18:00', '2024-02-12 15:43:00'),
(8, '1705119901176.png', 'kkkk', 1, '2023-09-30 13:18:00', '2024-02-12 15:53:00'),
(25, '1704960149765.png', '', 1, '2023-12-15 17:08:00', '2024-02-06 19:34:00'),
(26, '1707228273442.png', '', 1, '2024-02-06 19:34:00', '2024-02-12 15:50:00'),
(27, '1707403143771.png', '', 1, '2024-02-08 20:09:00', '2024-02-09 10:24:00'),
(28, '170740314967.png', '', 1, '2024-02-08 20:09:00', '2024-02-08 20:09:00'),
(29, '1707733232211.png', '', 1, '2024-02-12 15:50:00', '2024-02-12 15:50:00'),
(30, '1707733249690.png', '', 1, '2024-02-12 15:50:00', '2024-02-12 15:50:00'),
(31, '1707733334943.png', 'sssss', 1, '2024-02-12 15:52:00', '2024-02-12 15:52:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand_association`
--

CREATE TABLE `tbl_brand_association` (
  `id` int(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `image` varchar(50) NOT NULL,
  `status` int(4) NOT NULL,
  `created` date NOT NULL,
  `updated` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_brand_association`
--

INSERT INTO `tbl_brand_association` (`id`, `name`, `image`, `status`, `created`, `updated`) VALUES
(1, 'aaaSiddhatvasssasw', '1707719278577.jpeg', 1, '2023-09-27', '2024-02-12'),
(2, 'aaaaaaqaaaazzzz', '1707717884131.jpeg', 1, '2024-02-12', '2024-02-12'),
(3, 'jhjh', '1707719266327.jpeg', 1, '2024-02-12', '2024-02-12'),
(4, 'kkkk', '1707719293466.jpeg', 1, '2024-02-12', '2024-02-12'),
(5, 'llll', '1707719308679.jpeg', 1, '2024-02-12', '2024-02-12'),
(6, 'aaaa', '17077331343.jpeg', 1, '2024-02-12', '2024-02-12'),
(7, 'kjhgfddffgjjj', '1707733162336.jpeg', 1, '2024-02-12', '2024-02-12'),
(8, 'qwqwqwer', '1707733694100.jpeg', 1, '2024-02-12', '2024-02-12');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_call_to_action`
--

CREATE TABLE `tbl_call_to_action` (
  `id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(500) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `status` varchar(500) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `updated` datetime DEFAULT NULL,
  `url` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_call_to_action`
--

INSERT INTO `tbl_call_to_action` (`id`, `title`, `description`, `image`, `status`, `created`, `updated`, `url`) VALUES
(1, 'Wanna get in Touch?', '(+91) 96074-09966/18866', '1660715931574.jpg', '1', '2022-08-10 18:33:43', '2023-06-24 12:25:00', 'https://www.google.com/search?gs_ssp=eJzj4tVP1zc0zDDMLivPSCkzYLRSNagwTko2SjZMMjJNNEs0sDS1tDKoMLU0MTVOTEpLS0tNMkxJtvQSKcgsriwuUcjMS8lMVCgoK1HIKUkBAGf9F-Y&q=pisyst+india+pvt+ltd&rlz=1C1RXQR_enIN965IN965&oq=pisyst+&aqs=chrome.1.35i39i355j46i39i175i199i512j69i60l2j69i65l2j69i60j69i65.3777j0j7&sourceid=chrome&ie=UTF-8');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_carousel_design`
--

CREATE TABLE `tbl_carousel_design` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(500) DEFAULT NULL,
  `sub_title` varchar(500) DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL,
  `file_url` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_carousel_design`
--

INSERT INTO `tbl_carousel_design` (`id`, `title`, `sub_title`, `status`, `created`, `updated`, `file_url`) VALUES
(9, 'Optimized Performance', 'Leveraging Precision Tools for Unmatched Peak Performance and Efficiency', 1, '2023-09-30 12:19:00', '2024-02-09 15:31:00', '1707472896886.png'),
(16, 'Level Infrastructure', 'Implementing a comprehensive quality infrastructure to guarantee superior product performance and sustained reliability.', 1, '2023-10-30 16:42:00', '2024-02-10 01:33:00', '1707508997409.png'),
(32, 'Beyond Boundaries', 'Seamless Integration of Technology and Talent for Global Manufacturing Success', 1, '2024-02-06 10:33:00', '2024-02-10 14:49:00', '170754756456.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `id` int(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `status` int(4) NOT NULL,
  `created` date NOT NULL,
  `updated` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`id`, `name`, `status`, `created`, `updated`) VALUES
(1, 'Steel', 1, '2023-07-26', '2024-02-07'),
(6, 'Cast iron', 1, '2023-12-16', '2024-01-31'),
(7, 'Oil and Gas', 1, '2024-01-08', '2024-02-07'),
(8, 'Turning', 1, '2024-02-07', '2024-02-07'),
(10, 'Carbide shims', 0, '2024-02-07', '2024-02-07'),
(11, 'Aluminum Machining', 1, '2024-02-07', '2024-02-07'),
(12, 'Drillings', 1, '2024-02-07', '2024-02-07'),
(13, 'Turning', 0, '2024-02-07', '2024-02-07'),
(14, 'Milling', 1, '2024-02-07', '2024-02-07'),
(15, 'Spot Light Product', 1, '2024-02-09', '2024-02-09'),
(16, 'qqqq', 1, '2024-02-14', '2024-02-14');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_checkpoints`
--

CREATE TABLE `tbl_checkpoints` (
  `id` int(11) NOT NULL,
  `point` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_checkpoints`
--

INSERT INTO `tbl_checkpoints` (`id`, `point`, `created_at`, `updated_at`, `status`) VALUES
(1, 'Product enquiries details.', '2023-09-13 06:00:45', '2024-02-06 14:30:00', 1),
(2, 'Sharing experiences', '2023-12-04 10:03:07', '2023-12-15 11:55:00', 1),
(3, 'Expert guidance for queries', '2023-12-04 09:58:24', '2023-12-15 11:56:00', 1),
(4, 'Service inquiries offerings', '2023-12-04 10:02:50', '2023-12-15 11:57:00', 1),
(5, 'Product pricing details', '2023-12-04 10:03:21', '2023-12-15 11:58:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_client_reviews`
--

CREATE TABLE `tbl_client_reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `name` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `title` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_client_reviews`
--

INSERT INTO `tbl_client_reviews` (`id`, `status`, `name`, `description`, `image`, `title`, `created`, `updated`) VALUES
(3, 0, 'mahi', 'khjh', '1660805129308.jpg', 'ffffddf', '2022-08-18 11:50:17', '2023-07-31 16:59:00'),
(4, 0, 'sita', 'grt', '1660805066283.jpg', 'rtet', '2022-08-18 12:14:25', '2023-07-31 16:59:00'),
(5, 0, 'gaurav', 'vbgf', '1660805113102.jpg', 'gfgff', '2022-08-18 12:15:13', '2023-07-31 16:59:00'),
(6, 0, 'kumar', 'ghdgfds', '1660805177896.jpg', 'fdggsd', '2022-08-18 12:16:16', '2023-07-31 16:59:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company`
--

CREATE TABLE `tbl_company` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `tagline` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `contactno` varchar(10) NOT NULL,
  `officetime` varchar(20) DEFAULT NULL,
  `created` datetime(6) DEFAULT NULL,
  `updated` datetime(6) DEFAULT NULL,
  `logo` varchar(200) DEFAULT NULL,
  `workingday` varchar(20) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `address` varchar(500) NOT NULL,
  `facebook` varchar(40) NOT NULL,
  `facebook_status` int(11) NOT NULL,
  `twitter` varchar(50) NOT NULL,
  `twitter_status` int(11) NOT NULL,
  `linkedin` varchar(50) NOT NULL,
  `linkedin_status` int(11) NOT NULL,
  `google` varchar(50) NOT NULL,
  `google_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_company`
--

INSERT INTO `tbl_company` (`id`, `name`, `tagline`, `email`, `contactno`, `officetime`, `created`, `updated`, `logo`, `workingday`, `status`, `address`, `facebook`, `facebook_status`, `twitter`, `twitter_status`, `linkedin`, `linkedin_status`, `google`, `google_status`) VALUES
(1, 'Siddhatva ', 'Complexity Simplified !', 'nilesh.shitole@siddhatva.co.in', '9960441919', '09:00 - 18:00', '2023-09-13 12:05:01.000000', '2024-03-09 15:30:00.000000', '169890472714.png', 'Friday - Wednesday', 1, '  H4-Jai Ganesh Samrajya,  Spine Road , Bhosari .', 'https://facebook.com/username/status/123', 1, 'https://twitter.com/username/status/12345678901234', 1, 'https://www.linkedin.com/in/johndoe', 1, 'https://www.instagram.com/in/johndoe', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact_us`
--

CREATE TABLE `tbl_contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `contactus_name` varchar(500) NOT NULL,
  `contactus_email` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `message` varchar(500) NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_contact_us`
--

INSERT INTO `tbl_contact_us` (`id`, `contactus_name`, `contactus_email`, `title`, `message`, `status`, `created`, `updated`) VALUES
(1, 'mahesh', 'Mahesh@gmail.com', 'qawesr', 'asddfg', 1, '2022-08-11 20:16:23', '2022-08-13 15:26:00'),
(2, 'Pratiksha', 'pr@gmail.com', 'aszxcvb', 'zxcvbn', 0, '0000-00-00 00:00:00', '2023-09-27 18:00:00'),
(3, 'xffd', 'fdesfe@gmail.com', 'ffgedt', 'xcsffesdf', 0, '0000-00-00 00:00:00', '2023-09-27 18:00:00'),
(4, 'pooja', 'pooja@gmail.com', 'hello', 'dsfdf', 0, '0000-00-00 00:00:00', '2022-08-17 18:32:00'),
(5, 'Priya', 'p@gmail.com', 'sfsa', 'sads', 0, '0000-00-00 00:00:00', '2022-08-17 18:38:00'),
(6, 'Pratiksha', 'pr@gmail.com', 'cvd', 'xvxvx', 0, '0000-00-00 00:00:00', '2022-08-17 19:12:00'),
(7, 'Pratiksha', 'fdesfe@gmail.com', 'xzcx', 'xx', 0, '0000-00-00 00:00:00', '2022-08-17 19:29:00'),
(8, 'mahi', 'pria@gmail.com', 'xz', 'gf', 0, '0000-00-00 00:00:00', '2022-08-17 19:31:00'),
(9, 'pratima', 'pria@gmail.com', 'dsd', 'zcs', 0, '0000-00-00 00:00:00', '2022-08-17 19:32:00'),
(10, 'pe', 'pratiksha.thorat@pisystindia.com', 'xzcx', 'sa', 0, '0000-00-00 00:00:00', '2022-08-17 19:33:00'),
(11, 'Priya', 'pr@gmail.com', 'hello', 'dd', 0, '0000-00-00 00:00:00', '2022-08-17 19:35:00'),
(12, 'Priya', 'pria@gmail.com', 'xz', 'dfd', 0, '0000-00-00 00:00:00', '2022-08-17 19:35:00'),
(13, 'Pratiksha', 'pratiksha.thorat@pisystindia.com', 'xz', 'xz', 0, '0000-00-00 00:00:00', '2022-08-17 19:41:00'),
(14, 'Priya', 'Mahesh@gmail.com', 'xzcx', 'ass', 0, '0000-00-00 00:00:00', '2022-08-17 19:42:00'),
(15, 'fsf', 'pratiksha.thorat@pisystindia.com', 'xz', 'sad', 0, '0000-00-00 00:00:00', '2022-08-17 19:43:00'),
(16, 'Priya', 'pratiksha.thorat@pisystindia.com', 'hello', 'xcsdc', 0, '0000-00-00 00:00:00', '2022-08-17 19:47:00'),
(17, 'Priya', 'Mahesh@gmail.com', 'hello', 's', 0, '0000-00-00 00:00:00', '2022-08-17 19:53:00'),
(18, 'pe', 'pr@gmail.com', 'xzcx', 'xvd', 0, '0000-00-00 00:00:00', '2022-08-17 19:56:00'),
(19, 'Pratiksha', 'pria@gmail.com', 'xzcx', 'eee', 0, '0000-00-00 00:00:00', '2022-08-17 20:07:00'),
(20, 'Priya', 'pr@gmail.com', 'xz', 'fgdfg', 0, '0000-00-00 00:00:00', '2022-08-17 20:24:00'),
(21, 'Priya', 'pr@gmail.com', 'xz', 'x', 0, '0000-00-00 00:00:00', '2022-08-17 20:24:00'),
(22, 'Pratiksha', 'Mahesh@gmail.com', 'dasd', 'sffs', 0, '0000-00-00 00:00:00', '2022-08-17 20:26:00'),
(23, 'Priya', 'fdesfe@gmail.com', 'hello', 'fdg', 0, '0000-00-00 00:00:00', '2022-08-18 13:09:00'),
(24, 'Pratiksha', 'pria@gmail.com', 'xz', 'sdad', 0, '0000-00-00 00:00:00', '2022-08-18 14:37:00'),
(25, 'Pratiksha', 'Mahesh@gmail.com', 'xz', 'esfes', 0, '0000-00-00 00:00:00', '2022-08-18 16:10:00'),
(26, 'avez', 'avez.kazi@pisystindia.com', 'demo', 'demo mail', 0, '0000-00-00 00:00:00', '2022-08-20 11:22:00'),
(27, 'Kumar', 'kumar.kharare@pisystindia.com', 'Subject', 'Office No. 506, Nyati Eureka, near Columbia Asia Hospital, Thite Nagar, Kharadi, Pune, Maharashtra 411014.', 0, '0000-00-00 00:00:00', '2022-09-06 13:19:00'),
(28, 'Kumar Kharare', 'kumarkharare@gmail.com', 'Subject ', 'We have helped 4000+ students with project development and internships . Also, We have completed more than \"3000\" projects and we pride ourselves in providing the services for the clients.', 0, '0000-00-00 00:00:00', '2022-09-06 13:24:00'),
(29, 'Kumar Kharare', 'kumarkharare@gmail.com', 'PiSyst', 'PiSyst India Pvt. Ltd.” is a leading Software Development Private Limited Company consisting of highly skilled and immensely talented professionals with skills to build the world beyond the technology to meet the one-stop solutions for all the IT aspirants. We believe in quality.', 0, '0000-00-00 00:00:00', '2022-09-06 13:27:00'),
(30, 'Kumar', 'kumarkharare@gmail.com', 'Subject', 'Demo', 0, '0000-00-00 00:00:00', '2022-09-06 14:31:00'),
(31, 'kumarkharare', 'kumarkharare@gmail.com', 'Subject', 'Message', 0, '0000-00-00 00:00:00', '2022-09-06 14:34:00'),
(32, 'asd', 'asd', 'asd', 'asd', 0, '0000-00-00 00:00:00', '2022-09-06 14:38:00'),
(33, 'asd', 'asd', 'asd', 'asd', 0, '0000-00-00 00:00:00', '2022-09-06 14:38:00'),
(34, 'asd', 'kumar123@gmail.com', 'asd', 'asd', 0, '0000-00-00 00:00:00', '2022-09-06 14:38:00'),
(35, 'kumar', 'kumar.kharare@pisystindia.com', 'Subject', 'Message', 0, '0000-00-00 00:00:00', '2022-09-06 14:39:00'),
(36, 'kumar', 'kumar.kharare@pisystindia.com', 'Subject', 'Message\n', 0, '0000-00-00 00:00:00', '2022-09-06 14:44:00'),
(37, 'Kumar', 'kumarkharare@gmail.com', 'asd', 'asd', 0, '0000-00-00 00:00:00', '2022-09-06 14:46:00'),
(38, 'asd', 'sanketwin9@gmail.com', 'asd', 'asd', 0, '0000-00-00 00:00:00', '2022-09-06 14:50:00'),
(39, 'Kumar', 'demouser@gmail.com', 'Test', '\nLocation:\n\nOffice No. 506, Nyati Eureka, near Columbia Asia Hospital, Thite Nagar, Kharadi, Pune, Maharashtra 411014.\n', 0, '0000-00-00 00:00:00', '2022-09-06 14:53:00'),
(40, 'Kumar', 'demouser@gmail.com', 'Sick Leave', 'asdasd', 0, '0000-00-00 00:00:00', '2022-09-06 14:54:00'),
(41, 'Kumar', 'demouser@gmail.com', 'Sick Leave', 'asdasd', 0, '0000-00-00 00:00:00', '2022-09-06 14:54:00'),
(42, 'Elite Trainer Box', 'demouser@gmail.com', 'Hello', 'SDasdasdsa', 0, '0000-00-00 00:00:00', '2022-09-06 15:01:00'),
(43, 'Kumar ', 'kumar123@gmail.com', 'demo', 'demo', 0, '0000-00-00 00:00:00', '2022-09-06 15:05:00'),
(44, 'kumar', 'kumarkharare@gmail.com', 'Test', 'Demo', 0, '0000-00-00 00:00:00', '2022-09-06 15:06:00'),
(45, 'Elite Trainer Box', 'pratiksha.thorat@pisystindia.com', 'Sick Leave', 'Message', 0, '0000-00-00 00:00:00', '2022-09-06 15:08:00'),
(46, 'Elite Trainer Box', 'kumar.kharare@pisystindia.com', 'test', 'ghjghjg', 0, '0000-00-00 00:00:00', '2022-09-06 15:09:00'),
(47, 'Kumar', 'pratiksha.thorat@pisystindia.com', 'ghjjghj', 'ghj', 0, '0000-00-00 00:00:00', '2022-09-06 15:13:00'),
(48, 'Kumar', 'pratiksha.thorat@pisystindia.com', 'test', 'official@pisystindia.com', 0, '0000-00-00 00:00:00', '2022-09-06 15:20:00'),
(49, 'asd', 'dsa', 'das', 'dsa', 0, '0000-00-00 00:00:00', '2022-09-06 17:22:00'),
(50, 'asd', 'dsa@gmail.com', 'das', 'dsa', 0, '0000-00-00 00:00:00', '2022-09-06 17:23:00'),
(51, 'asd', 'dsa@gmail.com', 'dsa', 'dsa', 0, '0000-00-00 00:00:00', '2022-09-06 17:24:00'),
(52, '', '', '', '', 0, '0000-00-00 00:00:00', '2022-09-06 17:25:00'),
(53, '', '', '', '', 0, '0000-00-00 00:00:00', '2022-09-06 17:27:00'),
(54, '', '', '', '', 0, '0000-00-00 00:00:00', '2022-09-06 17:28:00'),
(55, 'asd', 'dsa', 'dsa', 'dsa', 0, '0000-00-00 00:00:00', '2022-09-06 17:29:00'),
(56, 'asd', 'dsa@gmail.com', 'dsa', 'dsa', 0, '0000-00-00 00:00:00', '2022-09-06 17:29:00'),
(57, 'Kumar', 'kumarkharare@gmail.com', 'Subject', 'Office No. 506, Nyati Eureka, near Columbia Asia Hospital, Thite Nagar, Kharadi, Pune, Maharashtra 411014.', 0, '0000-00-00 00:00:00', '2022-09-06 19:40:00'),
(58, 'Elite Trainer Box', 'demouser@gmail.com', 'asd', 'asd', 0, '0000-00-00 00:00:00', '2022-09-06 19:41:00'),
(59, 'asd', 'asd@gmail.com', 'asd', 'asd', 0, '0000-00-00 00:00:00', '2022-09-06 19:42:00'),
(60, 'as', 'demouser@gmail.com', 'as', 'as', 0, '0000-00-00 00:00:00', '2022-09-06 19:44:00'),
(61, 'as', 'admin@gmail.com', 'as', 'as', 0, '0000-00-00 00:00:00', '2022-09-06 19:48:00'),
(62, 'as', 'admin@gmail.com', 'as', 'asasas', 0, '0000-00-00 00:00:00', '2022-09-06 19:52:00'),
(63, 'Elite Trainer Box', 'kumar.kharare@pisystindia.com', 'as', 'asasasasas', 0, '0000-00-00 00:00:00', '2022-09-06 19:52:00'),
(64, 'as', 'sanketwin9@gmail.com', 'as', 'as', 0, '0000-00-00 00:00:00', '2022-09-06 19:52:00'),
(65, 'as', 'sanketwin9@gmail.com', 'as', 'as', 0, '0000-00-00 00:00:00', '2022-09-06 19:52:00'),
(66, 'as', 'sanketwin9@gmail.com', 'as', 'as', 0, '0000-00-00 00:00:00', '2022-09-06 19:52:00'),
(67, 'as', 'sanketwin9@gmail.com', 'as', 'as', 0, '0000-00-00 00:00:00', '2022-09-06 19:52:00'),
(68, 'as', 'sanketwin9@gmail.com', 'as', 'as', 0, '0000-00-00 00:00:00', '2022-09-06 19:52:00'),
(69, 'as', 'sanketwin9@gmail.com', 'as', 'as', 0, '0000-00-00 00:00:00', '2022-09-06 19:52:00'),
(70, 'as', 'sanketwin9@gmail.com', 'as', 'as', 0, '0000-00-00 00:00:00', '2022-09-06 19:52:00'),
(71, 'as', 'sanketwin9@gmail.com', 'as', 'as', 0, '0000-00-00 00:00:00', '2022-09-06 19:52:00'),
(72, 'as', 'sanketwin9@gmail.com', 'as', 'as', 0, '0000-00-00 00:00:00', '2022-09-06 19:52:00'),
(73, 'Elite Trainer Box', 'admin@gmail.com', 'gfdgfdgdfg', 'gfddfdfgd', 0, '0000-00-00 00:00:00', '2022-09-06 20:02:00'),
(74, 'kumar', 'kumar.kharare@pisystindia.com', 'Kumar', 'Message', 0, '0000-00-00 00:00:00', '2022-09-06 20:10:00'),
(75, 'kumar', 'kumar.kharare@pisystindia.com', 'Subject', 'Message', 0, '0000-00-00 00:00:00', '2022-09-06 20:12:00'),
(76, 'Kumar', 'sanketwin9@gmail.com', 'Test', 'demo', 0, '0000-00-00 00:00:00', '2022-09-06 20:14:00'),
(77, 'name', 'sanketwin9@gmail.com', 'sub', 'deno', 0, '0000-00-00 00:00:00', '2022-09-06 20:15:00'),
(78, 'Kumar', 'kumar', 'Kumar', 'Kumar', 0, '0000-00-00 00:00:00', '2022-09-06 21:38:00'),
(79, 'Kumar', 'kumar', 'kumarkharare@gmail.com', 'Kumar', 0, '0000-00-00 00:00:00', '2022-09-06 21:38:00'),
(80, 'Kumar', 'kumar', 'kumarkharare@gmail.com', 'Kumar', 0, '0000-00-00 00:00:00', '2022-09-06 21:38:00'),
(81, 'Kumar', 'kumar', 'kharareku@gm.com', 'Kumar', 0, '0000-00-00 00:00:00', '2022-09-06 21:39:00'),
(82, 'Kumar', 'kumarkhazhrare@gmail.com', 'Subject', 'Message', 0, '0000-00-00 00:00:00', '2022-09-06 21:39:00'),
(83, 'asd', 'asd', 'asd', 'asd', 0, '0000-00-00 00:00:00', '2022-09-21 19:25:00'),
(84, 'Name', 'asas@gmail.com', 'as', 'asd', 0, '0000-00-00 00:00:00', '2022-09-21 19:25:00'),
(85, 'Kumar', 'test@gmail.com', 'Subject', '11.23 ', 0, '0000-00-00 00:00:00', '2022-10-03 11:23:00'),
(86, 'qwa', 'asas@gmail.com', 'h', 'Message', 0, '0000-00-00 00:00:00', '2022-10-04 13:45:00'),
(87, 'asas', 'asas@gmail.com', 'asd', 'Message', 0, '0000-00-00 00:00:00', '2022-10-04 13:47:00'),
(88, 'asd', 'asas@gmail.com', 'demo', 'asd', 0, '0000-00-00 00:00:00', '2022-10-04 13:48:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fact`
--

CREATE TABLE `tbl_fact` (
  `id` int(4) NOT NULL,
  `title` varchar(50) NOT NULL,
  `icon` varchar(500) NOT NULL,
  `created` datetime(6) NOT NULL,
  `updated` datetime(6) NOT NULL,
  `status` int(6) NOT NULL,
  `count` varchar(10) NOT NULL,
  `color` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_fact`
--

INSERT INTO `tbl_fact` (`id`, `title`, `icon`, `created`, `updated`, `status`, `count`, `color`) VALUES
(1, ' Customers', 'bi bi-person-circle', '2023-09-27 17:53:00.000000', '2024-02-08 10:47:00.000000', 1, '1000+', '#3010d1'),
(2, '   Employees', 'bi bi-people-fill', '2023-09-30 13:19:00.000000', '2024-02-08 10:48:00.000000', 1, '100', '#000000'),
(3, '  Completed Products      ', 'bi bi-tools', '2023-09-30 13:23:00.000000', '2023-12-15 17:15:00.000000', 1, '500', '#d80e0e'),
(6, '  Ongoing Projects', 'bi bi-calendar-week', '2023-10-16 16:45:00.000000', '2024-02-06 19:36:00.000000', 1, '100', '#000000');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_faq`
--

CREATE TABLE `tbl_faq` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `subtitle` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_faq`
--

INSERT INTO `tbl_faq` (`id`, `title`, `subtitle`, `image`, `status`, `created`, `updated`, `description`) VALUES
(16, 'Top Connector Body', 'Exploring The Crucial Role of Top Connector Bodies in Ensuring Reliable and Efficient Cable and Wiring Solutions.', '1704955628303.png', 1, '2024-02-09 19:17:00', '2024-02-09 19:17:00', 'It refers to a component used in various mechanical and electrical systems to facilitate the connection between different parts or components. This body serves as a crucial interface for ensuring secure and reliable connections, often in applications where precision, durability, and safety are paramount.\r\n</br></br>\r\nConstructed from high-quality materials such as stainless steel, aluminum, or engineered plastics, the top connector body is designed to withstand mechanical stresses, environmental factors, and electrical currents, depending on its intended use. It may feature threaded holes, mounting flanges, or other attachment points to facilitate installation and integration within the system.\r\n</br></br>\r\nTop connector bodies come in a variety of shapes, sizes, and configurations to accommodate different connection requirements, including various types of connectors, terminals, or cables. They play a vital role in industries such as automotive, aerospace, telecommunications, and electronics, where the reliable transmission of signals, power, or data is essential.\r\n'),
(17, 'Valve Mud  Pump', 'Valve for Mud Pumps: Enabling Precision Control in High-Pressure Drilling Operations for Enhanced Efficiency ', '1704956133514.png', 1, '2024-02-09 20:50:00', '2024-02-09 20:50:00', 'Top connector bodies come in a variety of shapes, sizes, and configurations to accommodate different connection requirements, including various types of connectors, terminals, or cables. They play a vital role in industries such as automotive, aerospace, telecommunications, and electronics, where the reliable transmission of signals, power, or data is essential.	\r\n'),
(18, 'Flash Suppressor', 'Flash Suppressor Technology: Significantly Reducing Muzzle Flash for Enhanced Firearm Performance and Operator Safety.', '1704956656429.png', 1, '2024-02-09 19:31:00', '2024-02-09 19:31:00', 'It also known as a flash hider, is a muzzle device attached to the barrel of a firearm to reduce the visible muzzle flash produced during firing. This device serves to minimize the bright flash that occurs at the muzzle when the gunpowder ignites, which can temporarily obscure the shooter\'s vision, especially in low-light conditions.\r\n</br></br>\r\nFlash suppressors typically work by disrupting the burning gases expelled from the muzzle of the firearm, slowing them down and cooling them before they exit into the atmosphere. This process helps to reduce the intensity and duration of the muzzle flash, making it less conspicuous and easier for the shooter to maintain situational awareness.\r\n</br></br>\r\nIn addition to reducing the muzzle flash\'s brightness, flash suppressors may also serve other functions, such as directing the muzzle blast away from the shooter\'s line of sight, reducing recoil, or mitigating the effects of muzzle rise. Some flash suppressors may also feature attachment points for accessories such as sound suppressors or compensators.'),
(19, 'Shifting Structure ', 'This company focuses on precision engineering and quality to ensure its differential cases are durable and reliable.', '1706599521310.png', 1, '2024-01-30 12:55:00', '2024-01-30 12:55:00', 'For a complex oil and gas component with precision Higbee machining and ACME threads with 2G equipped tolerances, we have designed a steady and reasonably priced manufacturing method.'),
(20, 'Valve- Mud Pump', 'Our \'Valve Mud Pump\'—Expertly Crafted for Precision and Superior Performance in Demanding Oil and Gas Applications', '1702619982423.jpeg', 0, '2023-12-15 16:53:00', '2024-02-08 10:45:00', 'We\'ve skillfully manufactured the \'Valve Mud Pump,\' a complex Oil and Gas component with intricate angular grooves and precise leg milling, ensuring top performance in demanding applications.'),
(24, 'aaaa aa aaaaaa aa ay', 'Establishing enduring par aaaa aa aaaaaa aa a aaaa aa aa aaaa aa aa aaaa aa aa aaaa aa aa aaaa aa a s d f r e t r s d zz', '1707227715253.png', 0, '2024-02-06 19:28:00', '2024-02-06 19:29:00', 'Establishing enduring par aaaa aa aaaaaa aa a aaaa aa aa aaaa aa aa aaaa aa aa aaaa aa aa aaaa aa aEstablishing enduring par aaaa aa aaaaaa aa aa apcaa aa aa aaaa aa aa aaaa aa aa aaaa aa aa aaaa aa aEstablishing enduring par aaaa aa aaaaaa aa aa aaaa aa aa aaaa aa aa aaaa aa aa aaaa aa aa aaaa aa p'),
(25, 'Valve - Mud Pump	', 'Enabling Precision Control in High-Pressure Drilling Operations for Enhanced Efficiency and Safety.	', '1707491489667.png', 0, '2024-02-09 20:52:00', '2024-02-09 22:14:00', 'hghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghghg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_featured_services`
--

CREATE TABLE `tbl_featured_services` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(500) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `updated` datetime NOT NULL,
  `created` datetime NOT NULL,
  `image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `subtitle` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_featured_services`
--

INSERT INTO `tbl_featured_services` (`id`, `title`, `description`, `status`, `updated`, `created`, `image`, `subtitle`) VALUES
(1, 'Lathe Cutting Tools', 'These tools typically consist of various type of inserts or bit made from material such as high-speed steel (HSS), carbide, or ceramic. They are designed to withstand high forces and temperature generated during cutting operation and are available in a range of shapes and sizes to suit different machining requirements.\r\n</br></br>\r\nThese are precision-engineered to provide accurate and efficient cutting performance, allowing machinists to achieve tight tolerance and smooth surface finish on workpieces.', 1, '2024-03-09 15:41:00', '2024-01-13 11:30:00', '1707455988162.png', 'Precision Crafted for Turning Excellence encapsulate a commit to delivering high-quality outcome.'),
(2, 'Knurling Tools ', 'This tools is specialized implements used in machining processes to create a textured pattern, known as a knurl, on the surface of a workpiece.This pattern provides enhanced grip and traction,making it easier to handle objects or fasten components together.\r\n</br></br>\r\nThese tools typically consist of a set of hardened steel wheels or rollers with sharp,precision-cut teeth arranged in a specific pattern.These wheels are mounted on a holder or tool post and pressed against the rotating workpiece with controlled pressure.', 1, '2024-03-09 15:44:00', '2024-01-13 11:37:00', '1705126058447.png', 'To elevate texture with precision knurling  involves techniques and tools to enhance visual appeal. '),
(3, 'Fine Boring Systems', 'The precision machining tools used to achieve tight tolerances and smooth surface finishes in the internal diameters of workpieces. These systems consist of various component,including boring head, boring bar, and inserts, designed to remove material with high accuracy and efficiency.\r\n</br></br>\r\nThe boring head is the central component of the fine boring system and hold the cutting tool securely in place. It is adjustable to accommodate different bore diameter and can be moved axially and radially to achieve precise machining dimensions.', 1, '2024-02-09 20:22:00', '2024-01-13 11:42:00', '170512636781.png', 'To achieve unparalleled precision with micro-finishing cutter fine boring systems, a good approach.'),
(7, 'The Abrasive Edge ', 'The encapsulates a competitive advantage that distinguishes an entity,whether a company, product, or individual. It suggests a sharpness and effectiveness in tackling challenges and obstacles,signifying a keen ability to cut through complexities with precision and determination.\r\n</br></br>\r\nThis term implies a forward-thinking approach and a commitment to innovation, always staying ahead of the curve and setting new standards in the industry. It means possessing a strategic advantage that propels success, whether through superior technology, market insight, or operational excellence.', 1, '2024-02-09 20:23:00', '2023-10-10 17:03:00', '1706599192802.png', 'From heavy-duty to delicate intricacies,\r\nto masterfully tame any material with skillful precision.'),
(8, 'Maintenance Tools', 'It encompass a wide range of implements used to upkeep, repair, and optimize various systems, equipment, and machinery. These tools are essential for ensuring the reliability, functionality, and longevity of assets across industries such as manufacturing, construction, automotive, and facilities management.\r\n</br></br>\r\nMaintenance tools can include hand tools like wrenches, screwdrivers, and pliers, as well as power tools such as drills, saws, and impact wrenches. \r\n', 1, '2024-02-10 14:50:00', '2023-12-29 10:41:00', '1707556827733.png', 'To ensure seamless operations and enhance equipment longevity, businesses can explore solutions.'),
(9, 'Workholding Tools.', 'It essential components in machining and manufacturing processes, providing stability and precision during workpiece machining operations. \r\n</br></br>\r\nThese tools encompass a wide range of devices, including clamps, vises, chucks, and fixtures, designed to securely hold workpieces in place while they are being machined.\r\nThe primary function of workholding tools is to immobilize the workpiece firmly to prevent movement or vibration during machining operations. \r\n', 1, '2024-02-09 20:25:00', '2024-01-13 11:24:00', '170512527551.png', 'To attain secure precision in every setup, businesses must adopt a holistic approach technologies.'),
(10, 'Cutting Tools Provider', 'This tool is specializes in offering a diverse range of precision tools used in various machining operations across industries such as manufacturing, automotive, aerospace, and construction. \r\n</br></br>\r\nThese providers offer an extensive selection of cutting tools, including drills, end mills, taps, reamers, inserts, and saw blades, tailored to meet the diverse needs of their customers.\r\n</br></br>\r\nWith expertise in their field, cutting tools providers offer technical guidance to assist customers in selecting the appropriate tools for their specific machining applications.', 1, '2024-02-09 20:27:00', '2023-09-30 12:47:00', '1705118598299.png', 'Navigate the spectrum of cuts,\r\nfrom simplicity to complexity, conquering with masterful prowess.'),
(11, 'Superfinishing Rolls', 'This tools employed in the superfinishing process to attain exceptionally smooth surface finishes on workpieces. Crafted from materials like hardened steel, ceramic, or diamond-coated materials, they ensure durability and high abrasion resistance.\r\n</br></br>\r\nThroughout the superfinishing procedure, these rolls exert controlled pressure and oscillating movements on the workpiece surface, eliminating imperfections and yielding a mirror-like finish. Utilized alongside abrasive compounds or films, they precisely achieve desired surface roughness levels and dimensional accuracy.', 1, '2024-02-09 20:27:00', '2023-09-30 12:47:00', '170511897411.png', 'Precision meets unparalleled smoothness,\r\nconquer every cut from simplicity to complexity stride.'),
(12, 'Tailored Cutting Solution', 'This tool refers to a customized approach to providing cutting tools and techniques that are specifically designed to meet the unique needs and requirements of a particular machining application or customer. This approach involves closely analyzing the specific parameters of the machining process, including material properties, cutting forces, surface finish requirements, and desired tolerances, among others.\r\n</br></br>\r\nTailored cutting solutions may involve the selection or design of specialized cutting tools, such as end mills, drills, inserts, or reamers, that are optimized for the specific material being machined and the desired outcome of the process. ', 1, '2024-02-09 20:28:00', '2023-10-10 16:59:00', '1705119297472.png', 'In the symphony of precision, crafting perfection, and pure\r\neach cut is an innovative stride.'),
(46, 'aaaaaaaaaaaaaaaaaaaaaaaaa', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', 0, '2024-02-06 11:18:00', '2024-02-06 11:13:00', '1707198232165.png', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_features`
--

CREATE TABLE `tbl_features` (
  `id` int(10) UNSIGNED NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `description` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `title` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_title` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `icon` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL,
  `iconcolor` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_features`
--

INSERT INTO `tbl_features` (`id`, `status`, `description`, `image`, `title`, `sub_title`, `icon`, `created`, `updated`, `iconcolor`) VALUES
(3, 1, 'Guidance for Product Development', '1660902379533.svg', 'Guidance for Product Development', 'We have brillient Team of It Experts to guide you for product Development.', 'bi bi-binoculars-fill', '2022-08-19 12:46:00', '2022-08-19 19:56:00', '#3d7bff'),
(4, 1, 'Free Technical and Soft Skill Session', '1660902387935.svg', 'Free Technical and Soft Skill Session', 'We conduct free technical and personality Development session for betterment of IT aspirants.', 'bi bi-box-seam', '2022-08-19 13:01:00', '2022-08-20 10:58:00', '#c70074'),
(5, 1, 'Real Time Project', '1660902394293.svg', 'Real Time Project', 'After training we provide projects.', 'bi bi-tv-fill', '2022-08-19 13:01:00', '2022-08-19 19:58:00', '#13480a'),
(6, 1, 'Knowledge Guarantee', '166090240156.svg', 'Knowledge Guarantee', 'We provide placement assistance by refering candidates to our associated companies and multiple opportunities to our trained candidates.', 'bi bi-check2-square', '2022-08-19 13:01:00', '2022-08-19 19:54:00', '#ff0000'),
(7, 1, 'Flexible Time', '1660918637765.svg', 'Flexible Time', 'Training are scheduled as per domain and requirements', 'bi bi-alarm', '2022-08-19 16:13:00', '2022-08-19 19:58:00', '#a11ce9'),
(8, 1, 'Resume Building & Mock Interview', '1660918659244.svg', 'Resume Building & Mock Interview', 'training for cracking interviews and resume writing skill building.', 'bi bi-clipboard-check', '2022-08-19 16:14:00', '2022-08-19 19:56:00', '#000000');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_frequently_asked_question`
--

CREATE TABLE `tbl_frequently_asked_question` (
  `id` int(10) UNSIGNED NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `question` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `answer` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_frequently_asked_question`
--

INSERT INTO `tbl_frequently_asked_question` (`id`, `status`, `question`, `answer`, `created`, `updated`) VALUES
(3, 1, 'Do you work in C2C and C2H?', 'We prefer working in C2C and C2H depending upon the client requirements.', '2022-08-19 09:59:00', '2023-07-31 16:48:00'),
(4, 1, 'Are you open to work on Fixed Rate as well as Resource Based Projects?', 'Yes! We are flexible in working on fixed rate as well as resource based billing depending upon the project and the duration and project complexity,', '2022-08-19 10:22:00', '2023-07-31 16:49:00'),
(5, 1, 'khgfdsa', 'jhgfdsa', '2022-08-19 10:22:00', '2022-08-19 10:22:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_frequently_asked_question_title`
--

CREATE TABLE `tbl_frequently_asked_question_title` (
  `id` int(10) UNSIGNED NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `title` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_frequently_asked_question_title`
--

INSERT INTO `tbl_frequently_asked_question_title` (`id`, `status`, `image`, `title`, `created`, `updated`) VALUES
(1, 1, '1660902482531.jpg', 'asdfsdf', '2022-08-19 10:15:44', '2022-08-19 15:18:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallary`
--

CREATE TABLE `tbl_gallary` (
  `id` int(10) NOT NULL,
  `name` varchar(40) NOT NULL,
  `category_id` int(10) NOT NULL,
  `image` varchar(50) NOT NULL,
  `subtitle` varchar(100) NOT NULL,
  `item1` varchar(100) NOT NULL,
  `item2` varchar(100) NOT NULL,
  `item3` varchar(100) NOT NULL,
  `subitem1` varchar(300) NOT NULL,
  `subitem2` varchar(300) NOT NULL,
  `subitem3` varchar(300) NOT NULL,
  `description` varchar(600) NOT NULL,
  `status` int(4) NOT NULL,
  `created` date NOT NULL,
  `updated` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_gallary`
--

INSERT INTO `tbl_gallary` (`id`, `name`, `category_id`, `image`, `subtitle`, `item1`, `item2`, `item3`, `subitem1`, `subitem2`, `subitem3`, `description`, `status`, `created`, `updated`) VALUES
(1, 'MaxiMill 273-08', 1, '1706593125832.png', 'The CERATIZIT MaxiMill 273-08 tool system covers  all the key criteria  for face milling', 'High-speed milling', 'Closely Pitched Design:', 'Adaptive Clamping:', 'Blends negative and positive inserts, ensuring precise high-speed milling for automotive casting mass production. Optimized cutting forces and installation positions guarantee superior milling accuracy.\r\n', 'Maximizes the number of teeth per diameter, significantly reducing cutting forces. This design feature enables highly efficient and quiet operations at demanding high feed rates of 2 mm per revolution,making it perfectly tailored for auto casting requirements.', 'Adaptable clamping mechanisms,employing screw claming for standard pitches and wedge clamping for narrower pitches, contribute to enhanced stability adaptability enables the milling of intricate automotive components with precisionand shorter machining times.\r\n', 'The MaxiMill 273-08: Milled for automotive casting mass production. Blends negative and positive inserts for high-speed precision. Closely pitched for max teeth/diameter, reducing forces. Quietly efficient, offering varied clamping for deep cuts, saving time and costs.', 1, '2023-12-16', '2024-02-09'),
(2, ' MonsterMill FRP', 1, '1707556733953.png', 'Carbide cutters with diamond coating for machining carbon-fiber reinforced plastics.', 'Length-Independent Compression Zone (MonsterMill FRP CR):', 'Tailored Machining Solutions:', 'Optimal Precision and Multiple Uses:', 'Employing a groundbreaking, patent-pending design, the tool ensures consistent and uniform compression along the entirety of the cutting length.\r\nReduction in delamination, preserving the structural integrity of machined parts and components.\r\n', 'MonsterMill FRP CR offers two variations:\r\nDual end cutting edges for fine teeth, ideal for precision ramping.\r\nSingle end cutting edge with coarse teeth, ensuring versatility in machining tasks.\r\n\r\n\r\n\r\n', 'Versatile Precision Cuts:\r\nEnsures clean cuts in all fiber directions, preserving material integrity.\r\nMaximized Tool Utility:\r\nOptimizes cutting length use, providing cost-effective solutions.', '\"MonsterMill FRP: Solid carbide cutters with diamond coating for precise carbon-fiber reinforced plastics machining. Chip breakers ensure quality, while grooves clear dust, regulating temperature. Diamond coating extends tool life in abrasive FRPs. Helix options for top, underside; four cutting edges for versatile milling.\"\r\n', 1, '2023-12-16', '2024-02-10'),
(3, 'LNHX 1106PNER CTEP21', 1, '1707475010875.png', 'LNHX 1106PNER CTEP210 :  Precision  Crafted  for  Speed and Durability', 'Precise Dimensions and Composition:', 'CTEP210 Coating and Material Balance:', 'Tailored for Precision Machining:', 'LNHX 1106PNER CTEP210 insert with 0.8mm corner radius, 10mm inscribed circle diameter, and 4.27mm fixing hole diameter.\r\nMaterial composition: Cermet Co/Ni (12.2%), mixed carbide (71.4%), boasting HV30 1620 hardness.\r\n', 'Features a CTEP210 coating, balanced with WC and a CVD TiCN-Al3O3 layer system.\r\nConfiguration: 11mm cutting edge length, 6.35mm insert thickness for precision machining.\r\nApplication and Versatility', 'Engineered for high-speed finish machining operations with reserves of toughness.\r\nAccommodates elevated cutting speeds, ensuring precision in diverse machining tasks.\r\nLNHX 1106PNER CTEP210: Precision Crafted for Speed and Durability\r\n\r\n', 'The article outlines the technical specifics of the Cermet Milling Insert, labeled LNHX 1106PNER CTEP210. Featuring a 0.8mm corner radius, 10mm inscribed circle diameter, and 4.27mm fixing hole diameter, it offers precision in machining. Composed of Cermet Co/Ni (12.2%) and mixed carbide (71.4%), it boasts a hardness of HV30 1620 and a CVD TiCN-Al3O3 layer system.', 1, '2023-12-16', '2024-02-09'),
(4, 'Floating Reamer Hold', 6, '1707557144468.png', 'The purpose of the Floating Reamer Holder is a misalignment between tool and work', 'Radial Float Mechanism', 'Customer-Centric Services:', 'Product Features and Customization:', 'The floating mechanism helps distribute cutting forces more evenly, reducing wear and extending the tool life of both the reamer and the holder. The radial float mechanism allows the reamer to move slightly off-center in a radial direction within the holder.\r\n', 'Prioritization of customer satisfaction guides all business endeavors\r\nFacilities include capacious warehousing and packaging units, ensuring product safety during storage and transit\r\n', 'Product range includes various tools like Coated & Bonded Abrasives, Measuring Tapes, Power Tools, etc.\r\nProducts are available in different sizes, dimensions, and capacities, allowing customization based on specific client requirements\r\n', 'The purpose of the Floating Reamer Holder is to compensate misalignment between tool and work- where reaming, tapping or similar operations are being performed in different stations after holes are drilled. It is available in different tapers.', 1, '2023-12-06', '2024-02-10'),
(5, 'Parallel blocks and angle plates', 6, '1706593731629.png', 'Laying precision foundations for workholding excellence, with steadfast efficiency.', 'Unwavering Stability', 'Uncompromising Accuracy', 'Versatility in Action', 'With cast iron\'s superior rigidity and vibration resistance,\r\nit assures unwavering support for workpieces in demanding machining conditions, ensuring precision and stability.         ', 'With precision-ground surfaces ensuring flatness and parallelism\r\nwithin exacting tolerances, your assurance lies in consistent alignment and measurement accuracy for meticulous results.', 'Effortlessly adapt to diverse setup and inspection tasks, seamlessly\r\nsupporting workpieces, aligning fixtures, and gauging components with unwavering precision and exceptional versatility.', 'Parallel blocks and angle plates are the unsung heroes of any well-equipped workshop. These seemingly simple tools play a crucial role in ensuring precise alignment, stable support, and accurate measurement during machining, fabrication, and inspection tasks. Whether you\'re a seasoned machinist or a budding DIY enthusiast, understanding these workhorses can significantly improve your workflow.', 1, '2024-01-13', '2024-02-07'),
(6, 'Chill plates and ins', 6, '1705127733807.png', 'Cool Under Pressure: Achieve Optimal Stability with Chill Plates & Inserts.', 'Conquer the heat wave.', 'Chill out, the cooling cavalry is here.', 'Precision meets power.', 'Our Chill Plates & Inserts are your thermal warriors, providing precise and efficient temperature control for your critical equipment. Optimize performance, extend lifespan, and ensure stability with a range of configurations and materials designed.', 'Say goodbye to thermal throttling and performance drops. These cooling heroes ensure unwavering stability and consistent operation, even in the most challenging environments. Invest in chill, invest in success.', 'Efficiency meets performance. Our Chill Plates & Inserts are the ultimate duo for mastering thermal challenges. Experience the synergy of cutting-edge engineering and top-tier materials as these cooling experts dissipate heat with unparalleled efficiency.', 'These accelerate the solidification of molten metal in specific areas, promoting desired grain structures and properties in castings. Siddhatva chill plates and Ashland Chem-Trend inserts are known for their effectiveness.\r\n', 1, '2024-01-13', '2024-02-07'),
(7, 'Gear blanks and pull', 7, '1706595901642.png', 'Precision at Your Fingertips: Craft Custom Drives with Our Blanks & Pulleys', 'Gears for Setting the Rotate Speed', 'Gears for Transmitting Power', 'Gears for Changing Torque', 'These gears control the output speed of a shaft relative to the input speed. Used in cars (transmissions), clocks and watches, bicycles (derailleurs), machine tools, mixers, and many other devices where precise speed control is crucial.', 'These gears efficiently transfer power from one shaft to another, regardless of their relative positions or speeds. Gear teeth mesh and \"lock\" together, ensuring minimal power loss.', 'A larger gear on the output shaft receives less speed but more torque than a smaller gear on the input shaft. This principle is used in winches, jacks, and other applications requiring high force.', 'Used in cars (transmissions), clocks and watches, bicycles (derailleurs), machine tools, mixers, and many other devices where precise speed control is crucial.', 1, '2024-01-13', '2024-02-07'),
(8, 'The High-Tech Tong Wrench', 7, '1707556338485.png', 'Smart Grip, Smarter Work: Unleashing the ingenuity of the high-tech Tong Wrench.', 'Integrated torque sensor', 'LED illuminator', 'Ergonomic design', 'Precision in action: Measuring applied force on the pipe, ensuring optimal tightening/loosening with exactness, guarding against overexertion or damage for consistently reliable and efficient performance.', 'Illuminating excellence in low-light settings: Providing bright light in dimly lit environments, our solution enhances both safety and accuracy, ensuring optimal visibility for performance.\r\n\r\n\r\n\r\n\r\n', 'Elevating comfort and reducing fatigue: With padded handles and optimized grip angles, our solution features ergonomic design for enhanced user experience, ensuring extended usage with unparalleled ease.', 'Forget brute force and embrace intelligent control with the High-Tech Tong Wrench. This next-generation tool revolutionizes pipe work with a built-in torque sensor that guides you for perfect tightening and loosening, preventing overexertion and damage. Connect to your phone via Bluetooth to track torque history, schedule maintenance, and work smarter, not harder. ', 1, '2024-01-13', '2024-02-10'),
(9, 'Bench grinder', 7, '1707474967759.png', 'Benchtop Beast: Tame Metals, Wood, & More with This Grinding Beast.    ', 'Transform dull into dazzling', 'Sharpen your edge, refine your craft.', 'From rough beginnings to refined masterpieces.', 'From sharpening blades to smoothing welds, the Bench Grinder is your versatile workshop hero. Choose from coarse to fine grinding wheels to tackle any material - metal, wood, plastic, even glass. ', 'The Bench Grinder is the essential weapon in your sharpening arsenal. Bring blunt tools back to life, polish rough edges, and even create intricate custom finishes. Choose from various wheel combinations to conquer any material with superior speed and control.', 'The Bench Grinder is your creative catalyst. Transform raw materials into polished perfection with ease. Shave off rust, smooth weld beads, and even hone delicate pieces with a steady hand and the right wheel pairing.', 'The Bench Grinder is your workshop\'s energizer. Revive tired blades, refine rough surfaces, and unleash the hidden beauty of any material. Heavy-duty construction and precise control ensure you conquer even the toughest tasks with effortless efficiency. Get back to creating with confidence, knowing the Bench Grinder is your reliable partner in every project.', 1, '2024-01-13', '2024-02-09'),
(10, 'Parting Grooving Inserts', 8, '1707397135859.png', 'Parting inserts cut workpieces, grooving inserts create grooves for O-rings ', 'Versatility', 'Precision Cutting', 'Chip Control', 'Parting and grooving inserts excel in delivering precise cutting performance, guaranteeing impeccable groove dimensions and impeccably controlled parting cut widths. These inserts are meticulously engineered to meet the exacting demands of machining operations', 'Parting and grooving inserts represent the pinnacle of precision cutting performance, meticulously engineered to guarantee flawless groove dimensions and meticulously controlled parting cut widths.', 'Chipbreaker features on inserts are strategically designed to break chips into smaller, more manageable pieces, improving chip evacuation from the cutting zone. This helps prevent chip entanglement, reduces the risk of tool damage.', 'Parting and grooving inserts are essential cutting tools used in turning, milling, and grooving operations across various industries, including automotive, aerospace, and general engineering.\r\nThese inserts feature precision-ground cutting edges and geometries tailored for specific machining applications, ensuring optimal cutting performance and surface finish.', 1, '2024-02-07', '2024-02-09'),
(11, 'TQJ27 Compatiable with Taegutec', 8, '1707397361827.png', 'Enhanced Efficiency through Seamless Compatibility.Unlocking with integration.', 'High-Quality Material', 'Compatibility', 'Precision Cutting', 'The TQJ27 tool or insert, compatible with TaeguTec, is crafted from premium carbide or cermet materials, ensuring exceptional durability and wear resistance.Engineered for precision cutting,it delivers superior performance across various machining applications', 'Crafted with precision, the TQJ27 tool or insert is tailored for seamless integration with TaeguTec tooling systems, guaranteeing optimal performance and enhancing machining efficiency.', 'Meticulously engineered for precision cutting, the TQJ27 tool or insert excels in delivering exceptional surface finish and dimensional accuracy. Its advanced design features ensure consistent performance, achieving smooth and precise cuts.', 'The TQJ27 tool or insert is a high-performance cutting tool compatible with TaeguTec tooling systems, designed to meet the demands of modern machining operations.\r\nIt features advanced cutting geometries and coatings, providing superior cutting performance and extended tool life.\r\nThe tool is engineered to deliver precise machining results, whether in roughing, finishing.', 1, '2024-02-07', '2024-02-09'),
(12, 'Carbide Turning Inserts', 8, '1707396863921.png', 'Carbide turning inserts are cutting tools used in lathe machines for turning operations', 'Carbide Material', 'Insert Styles', 'Precision Cutting', 'Carbide turning inserts are made from carbide, a hard and durable material that offers excellent wear resistance and thermal stability, making it ideal for high-speed machining operations.', 'Carbide turning inserts come in different styles, including positive rake, negative rake, and neutral rake, each offering specific advantages for different machining tasks and workpiece materials.', 'Carbide inserts are precision-ground with sharp cutting edges to ensure accurate and consistent machining results , providing excellent surface \r\n finish and dimensional accuracy.', 'Carbide turning inserts are essential cutting tools used in lathe machining operations to remove material from workpieces and produce precise cylindrical shapes, grooves, or threads.\r\nThese inserts are inserted into special toolholders mounted on lathe tool posts, allowing for controlled cutting motions and precise material removal.', 1, '2024-02-07', '2024-02-08'),
(13, 'XCMT for TOPCAP', 12, '1707397428296.png', 'Enhanced Performance: XCMT Top Cap Inserts for Precision Machining Excellence', 'Perform drilling, boring, and grooving tasks with a single tool.', 'Quick setup and cycle times for efficient operations.', 'Reduce tool positions and lower tooling expenses.', 'Unlock versatility with our all-in-one machining tool. Drill precise holes, bore through tough materials, turn intricate shapes, and groove with finesse. Experience unmatched efficiency and convenience in your manufacturing processes.', 'Maximize operational efficiency by reducing setup and cycle times, crucial factors in machining productivity. Swift setup ensures minimal downtime between job changes, while faster cycle times mean quicker completion of machining tasks.', 'By minimizing tool positions and reducing tooling expenses, you\'re essentially optimizing your machining setup to achieve cost savings. When you use fewer tools or positions, you streamline your processes.', 'XCMT Top Cap Turning Inserts are perfect for steel, stainless steel, and heat-resistant alloys. With a durable PVD AlTiN-TiN coating, they offer prolonged tool life and superb surface finishes. This multifunctional tool handles drilling, turning, grooving, and more, streamlining operations with minimal setup and reduced costs.', 1, '2024-02-07', '2024-02-08'),
(14, 'U-Drill inserts 880-05 03', 12, '1707397397836.png', ' Precision Machining Beyond Drilling. Boost productivity with versatile capabilities.', 'Performs helical interpolation, boring, plunging, and turning tasks', 'Offers up to 100% increased productivity with long insert tool life.', 'Wiper tech for superior finish or productivity boost.', 'The 880 tool seamlessly performs multiple machining tasks including helical interpolation, boring, plunging, and turning, offering adaptability and efficiency in diverse applications', ' Benefit from significant productivity gains, up to 100%, due to the tool\'s four true cutting edges and extended insert tool life, resulting in fewer tool changes and increased machining output.', 'By leveraging advanced wiper technology, our tool achieves flawless surface finishes, and enhances productivity, ensuring top-notch machining outcomes and operational excellence.', 'Discover versatility with our 880 tool, offering helical interpolation, boring, plunging, and turning. Get up to 100% increased productivity, four true cutting edges, wiper technology for superior finishes or productivity, and excellent chip control for smooth operations', 1, '2024-02-07', '2024-02-09'),
(98, 'U drill inserts', 12, '1707397384738.png', ' Enhancing Precision & Perform in Drilling Operations . Carbide WCMX insert CNC', 'Crafted from tungsten carbide for longevity and reliability.', ' Suitable for use with CNC machines, milling machines.', 'Achieve up to 30% higher productivity and profitability ', 'Our U drill inserts are crafted from high-quality tungsten carbide, renowned for its exceptional hardness and resistance to wear and abrasion. reducing the frequency of tool changes and enhancing overall efficiency in machining operations.', 'These inserts are engineered to seamlessly integrate with a wide range of machining equipment. This versatility allows for their use across various machining applications, providing flexibility and adaptability to different production environments.', 'You can experience a significant increase in productivity. With their optimized design and cutting-edge technology. Faster machining cycles and reduced production times. This enhanced efficiency translates into improved productivity and cost savings.', 'Discover our U drill inserts: WCMX030208, WCMX040208, WCMX050308, WCMX06T308, and WCMX080412. Crafted from tungsten carbide, PVD/CVD coated for durability. Suitable for CNC machines, milling machines, and turning lathes. Achieve up to 30% higher productivity and profitability. Versatile for steel, stainless steel, and alloy metals, ensuring extended tool life and efficient cutting.', 1, '2024-02-07', '2024-02-09'),
(99, ' High face feed miling inserts', 14, '1707397115634.png', 'High feed milling inserts remove material rapidly and efficiently in milling operations.', 'Positive Rake Angle', 'Advanced Coatings', 'Versatility', 'High feed milling inserts typically have a positive rake angle, which facilitates smooth cutting action and reduces cutting forces, resulting in lower power consumption and extended tool life.', 'Many inserts are coated with advanced coatings such as titanium nitride (TiN), titanium carbonitride (TiCN), or diamond-like carbon (DLC) to enhance wear resistance, reduce friction, and improve chip evacuation.', 'High feed milling inserts are suitable for a wide range of materials, including steels, stainless steels, cast iron, and high-temperature alloys, making them versatile for various machining applications.', 'High feed milling inserts are indispensable cutting tools used in milling operations to achieve high material removal rates and improved productivity. high feed milling inserts offer superior performance, versatility, and reliability, making them ideal for achieving efficient and high-quality milling operations in modern manufacturing environments.', 1, '2024-02-07', '2024-02-08'),
(100, 'Chamfering Inserts', 14, '1707397047184.png', 'Chamfering inserts are cutting tools used to create chamfers, which are beveled edges', 'Chamfer Angle', 'Material Compatibility', 'Precision Cutting', ' with their diverse range of angles, provide flexibility to meet varying chamfer requirements in machining operations, enhancing adaptability across a multitude of applications .', 'Chamfering Inserts compatibility with a wide array of materials ensures versatility and efficiency in various machining tasks, making them invaluable tools in manufacturing environments.', 'Their precision-ground construction with sharp cutting edges guarantees superior chamfering results, elevating surface finish and dimensional accuracy to meet exacting machining standards.', 'Chamfering inserts are essential cutting tools used in machining operations to create beveled edges, or chamfers, on workpieces.\r\nChamfering inserts find applications in industries such as automotive, aerospace, and general engineering, where chamfers are commonly used for deburring, edge breaking, and component finishing.', 1, '2024-02-07', '2024-02-08'),
(101, 'Carbide Milling Inserts', 14, '1707396815839.png', 'carbide milling inserts offer superior performance, versatility, and reliability', 'Chip Control', 'Compatibility', 'Carbide Material', 'Several inserts incorporate chipbreaker designs or specific coatings aimed at optimizing chip formation and removal, thereby enhancing cutting efficiency and extending the longevity of the tool.', 'Carbide milling inserts are engineered for compatibility with a broad spectrum of milling cutter bodies or toolholders, guaranteeing peak performance and seamless integration with current machinery.', 'Carbide milling inserts are made from carbide, a hard and durable material that offers excellent wear resistance and thermal stability, making it ideal for high-speed milling operations.', 'Carbide milling inserts are essential cutting tools used in milling operations to achieve high material removal rates and improved productivity.\r\nThese inserts are typically mounted on milling cutter bodies or toolholders, allowing for controlled cutting motions and precise material removal.', 1, '2024-02-07', '2024-02-08'),
(102, 'Zither/Bonet Standard', 11, '1707397451748.png', 'Zither/Bonet Standard 3 Jaw Self Centering Chuck 270 mm x 3 Jaws & Jaws Bore 90 mm', 'Self-Centering', 'Three-Jaw Design', 'Durable Construction', 'This chuck automatically centers the workpiece, reducing setup time and ensuring accurate machining operations. The self-centering feature eliminates the need for manual alignment, improving efficiency in the machining process.', 'With three jaws, the chuck provides balanced and secure gripping of the workpiece. This design ensures stability during machining, minimizing the risk of workpiece slippage or distortion, and enabling precise machining of the workpiece from multiple angles.', 'Constructed from high-quality materials, this chuck is built to withstand the rigors of machining operations. Its durable construction ensures longevity and reliability, making it suitable for use in demanding industrial environments.', 'The Zither/Bonet Standard 3 Jaw Self Centering Chuck, with a diameter of 270 mm and a jaw bore of 90 mm, is a robust and versatile chuck designed for use with lathes and machining equipment. Its self-centering feature streamlines setup by automatically aligning workpieces, enhancing precision With three jaws, it ensures secure gripping of workpieces from multiple angles', 1, '2024-02-07', '2024-02-08'),
(103, 'CNC Power Chuck Zither', 11, '1707397090805.png', 'Providing automated gripping and releasing of workpieces during machining operations.', 'Automated Operation', 'High Clamping Force', 'Versatile Jaw Change', 'Power Chuck utilizes hydraulic or pneumatic power for automated gripping and releasing of workpieces during machining operations. This automation streamlines the machining process, reducing the need for manual intervention and increasing overall efficiency', 'The CNC Power Chuck provides a strong clamping force to securely hold workpieces in place during heavy machining operations. This high clamping force minimizes vibrations and ensures precise machining, even under challenging conditions.', 'The chuck features a quick jaw change mechanism, allowing for fast and easy adjustment to accommodate different workpiece sizes. This versatility enhances productivity by reducing setup time and facilitating seamless transitions between machining tasks.', 'The Zither CNC Power Chuck is a cutting-edge component designed for CNC machining applications. It operates with hydraulic or pneumatic power, enabling automated gripping and releasing of workpieces during machining processes. With its high clamping force, it securely holds workpieces, reducing vibrations and enhancing machining precision. The quick jaw change feature facilitates swift adjustment', 1, '2024-02-07', '2024-02-08'),
(104, 'Lathe Chuck Mini', 11, '1707474982125.png', 'The Lathe Chuck Mini is a compact chuck designed for use with mini lathes ', 'Self-Centering', 'High-Quality Construction', 'Compact Design', 'Equipped with self-centering jaws that automatically adjust to securely grip workpieces, providing consistent and precise centering for enhanced machining accuracy. The Lathe Chuck Mini ensures reliable and efficient machining operations', 'The Lathe Chuck Mini is meticulously crafted from robust and resilient materials like hardened steel or cast iron, guaranteeing exceptional longevity and unwavering reliability across a diverse spectrum of demanding machining applications.', 'With its compact design, the Lathe Chuck Mini is purposefully crafted to cater to the spatial constraints often encountered in mini lathes or small machining centers, offering an optimal solution for machining tasks in confined workspaces.', 'The Lathe Chuck Mini is a compact and versatile chuck designed for use with mini lathes or small machining centers in workshops or hobbyist settings.\r\nIts self-centering jaws ensure quick and secure clamping of workpieces, allowing for efficient turning, facing, and drilling operations with precise centering and alignment.', 1, '2024-02-07', '2024-02-09'),
(105, 'Top Connector Body', 15, '1707474707533.png', 'The Backbone of Interconnectivity: Top Connector Body Solutions for all .', 'Versatile Integration', 'Robust Construction', 'Precision Performance', 'meticulously designed to accommodate a wide range of components across different systems. Its adaptable nature ensures compatibility with various interfaces, facilitating seamless integration and minimizing assembly complexities.', 'Crafted with durability in mind,features rugged material and precision engineering. Engineered to withstand harsh environment and rigorous usage,it maintains structural integrity over extended period,ensuring uninterrupted performance in demanding application.', 'Each aspect is meticulously crafted to ensure precise connections. From its intricate design to its flawless execution, every detail contributes to optimal system performance, maximizing efficiency and reliability in critical operations.', 'A crucial component designed to facilitate seamless integration and connection within complex systems. It serves as a versatile interface,allowing for the assembly of various elements with precision & reliability.Engineered with meticulous attention to detail,this component ensures optimal performance by providing secure & stable connections.Its durable construction & high-quality materials.', 1, '2024-02-09', '2024-02-09'),
(106, 'The Valve Mud Pump', 15, '1707474888474.png', 'Built with durability and reliability in mind . Delivering consistent performance ', 'Precision Mud Flow Management Pump', 'Enhancing Wellbore Stability and Productivity', 'Reliable Performance in Challenging Environments', 'This pump is designed to improve drilling efficiency by precisely managing the flow and pressure of drilling mud. By controlling these parameters accurately, it ensures that the mud circulates effectively, facilitating smoother drilling operations ', 'In drilling, maintaining stability and productivity within the wellbore is crucial for successful operations. The product contributes to this by regulating the drilling mud, which provides lubrication, cools the drilling bit, and carries away drill cuttings.', 'Drilling operations often take place in harsh and demanding environments, such as deep-sea drilling or remote land-based sites. The Valve Mud Pump is built to withstand these challenges, with robust construction and reliable components. ', 'Crucial component in drilling operations,specifically designed to control fluid circulation in oil and gas wells.It plays a vital role in maintaining pressure and regulating the flow of drilling mud,essential for lubrication,cooling,and debris removal during drilling.Engineered with precision,pump ensures efficient mud circulation,enhancing drilling performance and reducing operational downtime.', 1, '2024-02-09', '2024-02-09'),
(107, 'Flash Suppressor', 15, '1707474933378.png', 'Sleek Stealth : Unveiling the Tactical Brilliance of Flash Suppressors', 'Invisible Advantage', 'Tactical Mastery', 'Stealth Unleashed: Mastering the Art of Concealed Precision', 'The Muzzle flash can be not only distracting but also give away the shooter\'s position, making them vulnerable to detection by adversaries or spooking potential game during hunting', 'When shooters are empowered with enhanced concealment, it means they can operate with reduced risk of detection, whether by adversaries in tactical situations or by game during hunting. ', 'Delve into the world of covert excellence with our innovative flash suppressors, designed to cloak muzzle flash and empower shooters with unparalleled concealment and precision. ', 'Its primary function is to reduce the visible muzzle flash produced when the firearm is discharged. This product is caused by the burning gases escaping from the barrel as the bullet exits, particularly in low-light conditions or at night. The product work by dispersing and cooling these gases,which helps to minimize the brightness and duration of the flash.', 1, '2024-02-09', '2024-02-09');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_method1`
--

CREATE TABLE `tbl_method1` (
  `id` int(10) NOT NULL,
  `image_id` int(11) NOT NULL,
  `points` varchar(100) NOT NULL,
  `created` datetime(6) NOT NULL,
  `updated` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_method1`
--

INSERT INTO `tbl_method1` (`id`, `image_id`, `points`, `created`, `updated`) VALUES
(1, 19, 'a1', '2023-11-20 16:57:00.000000', '2023-11-20 16:57:00.000000'),
(2, 19, 'a2', '2023-11-20 16:57:00.000000', '2023-11-20 16:57:00.000000'),
(3, 19, 'a3', '2023-11-20 16:57:00.000000', '2023-11-20 16:57:00.000000'),
(4, 19, 'a4', '2023-11-20 16:57:00.000000', '2023-11-20 16:57:00.000000');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_method2`
--

CREATE TABLE `tbl_method2` (
  `id` int(11) NOT NULL,
  `image_id` int(11) NOT NULL,
  `points` varchar(100) NOT NULL,
  `created` datetime(6) NOT NULL,
  `updated` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_method2`
--

INSERT INTO `tbl_method2` (`id`, `image_id`, `points`, `created`, `updated`) VALUES
(1, 19, 'b1', '2023-11-20 16:57:00.000000', '2023-11-20 16:57:00.000000'),
(2, 19, 'b2', '2023-11-20 16:57:00.000000', '2023-11-20 16:57:00.000000'),
(3, 19, 'b3', '2023-11-20 16:57:00.000000', '2023-11-20 16:57:00.000000'),
(4, 19, 'b4', '2023-11-20 16:57:00.000000', '2023-11-20 16:57:00.000000');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_news`
--

CREATE TABLE `tbl_news` (
  `id` int(4) NOT NULL,
  `title` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(200) NOT NULL,
  `date` varchar(500) NOT NULL,
  `status` varchar(2) NOT NULL,
  `created` datetime(6) NOT NULL,
  `updated` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_news`
--

INSERT INTO `tbl_news` (`id`, `title`, `description`, `image`, `date`, `status`, `created`, `updated`) VALUES
(4, 'The LL25TL5 Machine', 'A precision machining center renowned for its exceptional performance and versatility. Equipped with advanced features and cutting-edge technology, this machine is capable of handling a wide range of machining tasks with utmost accuracy and efficiency.\r\n</br></br>\r\nFeaturing a robust construction and high-quality components, the LL25TL5 ensures stability and durability, even under demanding operating conditions.', '1704963447266.png', 'Experience unmatched precision and efficiency with machining.Boasting state-art technology and precision,give exceptional performance.', '1', '2024-02-13 09:57:00.000000', '2024-02-13 09:57:00.000000'),
(9, 'LMW JV Kraft\r\n', 'It refers to a joint venture (JV) between LMW (Lakshmi Machine Works) and Kraft Machineries, two prominent companies in the manufacturing and engineering sectors. This collaboration combines the expertise, resources, and capabilities of both entities to provide innovative solutions and services to the market.\r\n</br></br>\r\nLMW, a leading manufacturer of textile machinery and CNC machine tools, brings its extensive experience and technological prowess to the partnership. ', '1707512267118.png', 'Precision versatility in V.M.C with4th Axis, featuring 500mm X, 410mm Y & 460mm Z travel,BT 40 Spindle & 0.03mm positional accuracy.', '1', '2024-02-10 02:27:00.000000', '2024-02-10 02:27:00.000000'),
(11, 'HAAS VF1\r\n', 'It is a versatile vertical machining center renowned for its reliability, precision, and efficiency in various machining applications. Designed and manufactured by HAAS Automation, Inc., a leading CNC machine tool builder, the VF1 embodies cutting-edge technology and robust construction to meet the demands of modern manufacturing.</br></br>\r\nEquipped with a powerful spindle motor and high-quality linear motion components, the HAAS VF1 delivers exceptional performance and accuracy, making it ideal for a wide range of milling operations. ', '1707512300648.png', 'V.M.C with 4th Axis: 508mm X,406mmY,508mm Z Travel, 30.0hp, 8100rpm, 90ft-lbf torque. BT 40 Spindle epitomizes precision & versatility.', '1', '2024-02-10 02:28:00.000000', '2024-02-10 02:28:00.000000'),
(13, 'HAAS VF2\r\n', 'It is a versatile vertical machining center designed for precision and efficiency across various machining tasks. Engineered by HAAS Automation, a leading name in CNC machine tools, the VF2 embodies state-of-the-art technology and sturdy construction.\r\n</br></br>\r\nWith a robust spindle motor and top-tier linear motion components, the HAAS VF2 ensures exceptional accuracy and performance, enabling precise machining of intricate workpieces. Its solid framework and advanced control system guarantee stability and consistency.', '1707512341524.png', 'Precision Powerhouse: Unveiling the V.M.C - 762mm X, 406mm Y, 508mm Z Travel, 22.4 Kw Motor, 8100 rpm Precision.', '1', '2024-02-10 02:29:00.000000', '2024-02-10 02:29:00.000000'),
(14, 'lk-TC510', 'A CNC turning center renowned for its precision and versatility in machining operations. It features cutting-edge technology and sturdy construction, ensuring reliable performance across various machining tasks.\r\n</br></br>\r\nWith a robust spindle motor and precise linear motion components, the lk-TC510 delivers exceptional accuracy and surface finish quality. Its stable framework and advanced control system guarantee consistent results even in challenging machining conditions.\r\n', '1707512362242.png', 'Shrinks Solid Carbide & HSS (Ø 3 – 16 mm) using V2008 Coil with Interchangeable Stop Discs for Versatile Efficiency.', '1', '2024-02-10 02:29:00.000000', '2024-02-10 02:29:00.000000'),
(15, 'HAIMER', 'It is a renowned manufacturer of precision toolholding and tooling technology solutions for the machining industry. With a commitment to innovation and quality, HAIMER offers a comprehensive range of products designed to optimize machining processes and improve productivity.\r\n</br></br>\r\nTheir product lineup includes toolholders, shrink fit machines, balancing machines, and cutting tools, all engineered to deliver exceptional performance, accuracy, and reliability.', '1707512416778.png', 'Precision Tool Shrinkage: Single-Chuck Power Clamp Mini for Ø 3 – 16 mm Solid Carbide & HSS Tools, V2008 Coil, Interchangeable Discs.', '1', '2024-02-10 02:30:00.000000', '2024-02-10 02:30:00.000000'),
(16, 'aas tghyujkioplk poiuy cvfrd e', 'Empowering Innovation through Cutting-EdgeessEmpowering Innovation throaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaa dd rr ee dd ddddd erfaaam', '1704963447266.png', 'ZEmpowering Innovation through Cutting-EdgeessEmpowering Innovation thr', '0', '2024-02-06 20:12:00.000000', '2024-02-07 22:16:00.000000');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_policy`
--

CREATE TABLE `tbl_policy` (
  `id` int(4) NOT NULL,
  `terms` varchar(2000) NOT NULL,
  `policy` varchar(2000) NOT NULL,
  `created` datetime(6) NOT NULL,
  `updated` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_policy`
--

INSERT INTO `tbl_policy` (`id`, `terms`, `policy`, `created`, `updated`) VALUES
(1, '<b>Board of Directors:</b>A governing body comprising individuals elected by shareholders to oversee corporate management.\r\n</br></br>\r\nShareholders: Owners of stock in a corporation, granting them ownership and voting rights.\r\n</br></br>\r\nCEO (Chief Executive Officer): The highest-ranking executive responsible for overall company management and decision-making.\r\n</br></br>\r\nCFO (Chief Financial Officer): An executive overseeing financial planning, reporting, and management within a company.\r\n</br></br>\r\nMergers and Acquisitions (M&A): The process of combining or purchasing companies to expand or restructure a corporation.\r\n</br></br>\r\nStock Options: Employee rights to purchase company stock at a set price, often used as incentives.\r\n</br></br>\r\nCorporate Governance: Rules and practices guiding company direction and control.\r\n</br></br>\r\nQuarterly Earnings: Financial performance results reported every quarter, typically regarding revenue and profit.\r\n</br></br>\r\nInitial Public Offering (IPO): A company\'s first sale of stock to the public, transitioning from private to publicly traded.\r\n</br></br>\r\nCorporate Social Responsibility (CSR): A company\'s commitment to ethical and responsible business practices, including environmental and social initiatives.', 'Code of Conduct Policy: This policy delineates the expected conduct and ethical standards for all employees, addressing issues such as discrimination, harassment, and conflicts of interest.\r\n</br></br>\r\nAnti-Harassment and Anti-Discrimination Policy: Ensuring a safe and respectful workplace, this policy prohibits all forms of harassment and discrimination based on factors like race, gender, religion, or age.\r\n</br></br>\r\nEqual Employment Opportunity (EEO) Policy: Affirming equal opportunities for all, this policy commits the organization to providing fair employment chances without regard to protected characteristics.\r\n</br></br>\r\nSocial Media Policy: Providing guidelines for both professional and personal use of social media, this policy safeguards the company\'s reputation while respecting employee freedom.\r\n</br></br>\r\nInformation Security Policy: This policy establishes rules and practices for safeguarding sensitive company data and technology assets, ensuring their protection from unauthorized access or use.\r\n</br></br>\r\nPrivacy Policy: Outlining the organization\'s approach to collecting, using, and safeguarding customer and employee data, this policy ensures compliance with privacy laws and fosters trust.\r\n</br></br>\r\nWorkplace Health and Safety Policy: Focused on creating a safe working environment, this policy includes guidelines for reporting accidents and incidents, promoting employee well-being.\r\n</br></br>\r\nRemote Work Policy: Addressing remote work arrangements, this policy sets expectations, outlines equipment provisions, and establishes security measures to support flexible work arrangements.\r\nEnvironmental Sustainability Policy: Committing to environmentally responsible practices, this policy outlines goals for reducing the organization\'s environmental footprint and promoting sustainability.\r\nEmployee Benefits Policy: Detailing available benefits such as health insurance, retirement plans, and paid time off, this policy enhances employee well-being an', '2023-09-20 09:21:21.000000', '2024-03-09 16:51:00.000000');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_portfolio`
--

CREATE TABLE `tbl_portfolio` (
  `id` int(11) DEFAULT NULL,
  `description` varchar(50) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created` timestamp NULL DEFAULT NULL,
  `updated` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_portfolio`
--

INSERT INTO `tbl_portfolio` (`id`, `description`, `status`, `created`, `updated`) VALUES
(1, '.', 1, '2022-08-16 16:01:34', '2022-12-29 09:29:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_portfolio_images`
--

CREATE TABLE `tbl_portfolio_images` (
  `id` int(10) UNSIGNED NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `file_url` varchar(500) DEFAULT NULL,
  `type` varchar(500) DEFAULT NULL,
  `file_type` int(10) NOT NULL,
  `file_title` varchar(500) DEFAULT NULL,
  `file_description` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_portfolio_images`
--

INSERT INTO `tbl_portfolio_images` (`id`, `status`, `created`, `updated`, `file_url`, `type`, `file_type`, `file_title`, `file_description`) VALUES
(13, 1, '2023-04-07 05:33:31', '2022-08-17 16:04:00', '1660732462807.jpg', '1', 1, 'app-1', 'dfghjgfddds'),
(14, 1, '2023-04-07 05:33:34', '2022-08-17 16:04:00', '1660732497985.jpg', '1', 1, 'app-2', 'zfghasds'),
(15, 1, '2023-04-07 05:45:34', '2023-04-07 05:45:00', '1672286412340.png', '1', 1, 'Showroom', 'ertyfd'),
(16, 1, '2023-04-07 05:33:38', '2022-12-29 09:31:00', '1672286485709.png', '2', 1, 'product-1', 'Software'),
(17, 1, '2023-04-07 05:33:41', '2022-08-17 11:45:00', '1660716900723.jpg', '2', 1, 'product-2', 'qaserty'),
(18, 1, '2023-04-07 05:33:43', '2022-08-17 16:06:00', '1660732594991.jpg', '2', 1, 'product-3', 'qwertr'),
(19, 1, '2023-04-07 05:33:45', '2022-08-17 11:45:00', '1660716932309.jpg', '3', 1, 'branding-1', 'ghjy'),
(20, 1, '2023-04-07 05:33:47', '2022-08-17 11:45:00', '1660716947791.jpg', '3', 1, 'branding-2', 'sddfgh'),
(21, 1, '2023-04-07 05:33:50', '2022-08-17 11:46:00', '1660716963914.jpg', '3', 1, 'branding-3', 'asdfgh'),
(22, 1, '2023-04-07 05:33:51', '2022-08-17 11:46:00', '1660716979971.jpg', '4', 1, 'Books-1', 'asdfgh'),
(23, 1, '2023-04-07 05:33:53', '2022-08-17 11:46:00', '1660716994812.jpg', '4', 1, 'books-2', 'sdfgh'),
(24, 1, '2023-04-07 05:33:56', '2022-08-17 11:46:00', '1660717011120.jpg', '4', 1, 'books-3', 'asdfg'),
(25, 1, '2023-04-07 05:51:06', '2023-04-07 05:51:00', 'https://www.youtube.com/embed/KjToqo-ACnc', '4', 2, 'Video', 'Video');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_progress_feature`
--

CREATE TABLE `tbl_progress_feature` (
  `id` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `created` datetime(6) NOT NULL,
  `updated` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_team`
--

CREATE TABLE `tbl_team` (
  `id` int(10) UNSIGNED NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `name` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `twitter_status` int(11) DEFAULT NULL,
  `twitter_link` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `facebook_status` int(11) DEFAULT NULL,
  `instagram_status` int(11) DEFAULT NULL,
  `linkedin_status` int(11) DEFAULT NULL,
  `facebook_link` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `instagram_link` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `linkedin_link` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `position` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_team`
--

INSERT INTO `tbl_team` (`id`, `status`, `name`, `image`, `twitter_status`, `twitter_link`, `facebook_status`, `instagram_status`, `linkedin_status`, `facebook_link`, `instagram_link`, `linkedin_link`, `position`, `created`, `updated`) VALUES
(8, 1, 'Nilesh Shitole', '170062616598.jpg', 1, 'https://twitter.com/username/status/1234567890123456789', 0, 1, 1, 'https://facebook.com/username/status/1234567890123456789', 'https://instagram.com/username/status/1234567890123456789', 'https://www.linkedin.com/in/johndoe', ' Head of Business Development', '2022-08-18 19:09:41', '2024-02-10 12:26:00'),
(9, 1, 'Mahesh Ware', '169951741179.jpg', 0, 'https://twitter.com/username/status/1234567890123456789', 0, 1, 1, 'https://facebook.com/username/status/1234567890123456789', 'https://instagram.com/username/status/1234567890123456789	', 'https://www.linkedin.com/in/johndoe', '    CEO', '2022-08-18 19:12:08', '2024-02-09 22:15:00'),
(10, 1, 'Rony Sharma', '1699517677238.jpg', 0, 'https://twitter.com/username/status/1234567890123456789', 0, 1, 0, 'https://facebook.com/username/status/1234567890123456789', 'https://instagram.com/username/status/1234567890123456789', 'https://www.linkedin.com/in/johndoe', ' Head of Business Development', '2022-08-18 19:12:30', '2024-02-10 15:44:08'),
(11, 1, 'Pradeepa K ', '1699517686748.jpg', 1, 'https://twitter.com/username/status/1234567890123456789', 1, 1, 1, 'https://facebook.com/username/status/1234567890123456789', 'https://instagram.com/username/status/1234567890123456789', 'https://www.linkedin.com/in/johndoe', '  Head of Engineering', '2022-08-19 21:09:16', '2024-01-08 10:52:13'),
(29, 0, 'aaaaaaaaaaaaaaaaaaap', '1707228650834.jpg', 0, 'https://twitter.com/username/status/12345678901234', 0, 0, 0, 'https://facebook.com/username/status/123', 'https://www.instagram.com/in/johndoe', 'https://www.linkedin.com/in/johndoe', ' aaaaaaaaaa uuuuu iopl juyt fr', '2024-02-06 19:40:50', '2024-02-07 22:07:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_team_title`
--

CREATE TABLE `tbl_team_title` (
  `id` int(11) DEFAULT NULL,
  `title` varchar(500) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created` timestamp NULL DEFAULT NULL,
  `updated` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_team_title`
--

INSERT INTO `tbl_team_title` (`id`, `title`, `status`, `created`, `updated`) VALUES
(1, 'Here\'s Our Amazing Team tt', 1, '2022-08-18 18:56:30', '2023-10-14 07:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_template`
--

CREATE TABLE `tbl_template` (
  `title` varchar(500) NOT NULL,
  `subtitle` varchar(600) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` int(1) NOT NULL,
  `id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_template`
--

INSERT INTO `tbl_template` (`title`, `subtitle`, `updated_at`, `status`, `id`) VALUES
('Your Gateway to Tailored Solutions', 'Connect with us by using the contact form below. Our team is ready and eager to assist you. Initiate a conversation today, and let us address your inquiries and provide the support you need.', '2024-02-06 14:24:00', 1, 1),
('Innovative Solutions', 'Discover Our Array of Cutting-Edge Features, Setting New Standards in Precision, Durability, and Efficiency for Tool Manufacturing Excellence.', '2024-02-06 06:07:00', 1, 2),
('Our Success Story', 'Voices of Satisfaction', '2024-02-06 13:46:00', 1, 3),
('Spotlight Projects', 'Showcasing the Apex of Achievements and Stories of Unrivaled Success.', '2024-02-06 14:06:00', 1, 4),
('Meet Our Experts', 'Driven Diverse Expertise, United by Innovation & Commitment', '2024-02-06 14:08:00', 1, 5),
('Advanced Infrastructure', 'Empowering Innovation through Cutting-Edge Facilities & Technology.', '2024-02-09 06:33:00', 1, 6),
('Lets Get in Touch!', 'We\'d love to hear from you and learn how we can assist. Your feedback matters! Find our comprehensive contact information below to get in touch with our dedicated team for prompt assistance and support.', '2024-02-06 14:33:00', 1, 7),
('Services overview', 'Siddhatva isn\'t just a provider; we\'re your trusted partner in shaping the future of the automotive industry. We go beyond simply supplying parts and tools; we offer a comprehensive ecosystem built on the pillars.', '2024-03-09 10:05:00', 1, 8),
('Contact Us', 'Don\'t hesitate to reach out if you need help or have any questions .', '2024-02-06 14:30:00', 1, 9);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_testimonials`
--

CREATE TABLE `tbl_testimonials` (
  `id` int(10) UNSIGNED NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `name` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `position` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_testimonials`
--

INSERT INTO `tbl_testimonials` (`id`, `status`, `name`, `description`, `image`, `position`, `created`, `updated`) VALUES
(3, 1, 'John Berg', 'Siddhatva Engineering redefine success with its constant dedication to dependability and excellence.', '1699517149709.jpg', 'Client', '2022-08-18 12:49:00', '2024-02-09 12:11:00'),
(4, 1, 'Charlie Mathew', 'Siddhatva Engineering: Transforming Performance through Dependability and Excellence.', '1704954862635.png', 'CEO of  Infinity', '2022-08-18 12:50:00', '2024-02-09 22:13:00'),
(5, 1, 'Jack Dsouza', 'Siddhatva Engineering delivers excellence and reliability, redefining success in every project', '1699517246311.jpg', 'Client', '2022-08-19 20:43:00', '2024-02-09 12:11:00'),
(6, 1, 'Smith Jason', 'Siddhatva Engineering excels, crafting distinct project success stories', '169952640662.jpg', 'Client', '2022-08-19 20:44:00', '2024-02-09 12:10:00'),
(7, 0, 'Mahesh Doiphode', 'I was trying to learn python from home but most of the concepts were not getting cleared..But the workshop which held at dhole patil college of engineering pune was the awesome one.', '1660922145515.png', 'Intern', '2022-08-19 20:45:00', '2023-10-12 16:16:00'),
(8, 0, 'Sahil Mallick', 'I was trying to learn python from home but most of the concepts were not getting cleared..But the workshop which held at AISSMS IOIT pune was the awesome onep>', '1660922335163.png', 'Intern', '2022-08-19 20:48:00', '2023-10-12 16:20:00'),
(16, 0, 'Establishing enduring par', 'Establishing enduring par aaaa aa aaaaaa aa aa aaaa aa aa aaaa aa aa aaaa aa aa aaaa aa aa aaaa aa a', '1707227307441.png', 'Establishing endurin', '2024-02-06 19:18:00', '2024-02-06 19:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_top_services`
--

CREATE TABLE `tbl_top_services` (
  `id` int(10) UNSIGNED NOT NULL,
  `service1_name` varchar(500) DEFAULT NULL,
  `service2_name` varchar(500) DEFAULT NULL,
  `service3_name` varchar(500) DEFAULT NULL,
  `service1_status` tinyint(4) DEFAULT NULL,
  `service2_status` tinyint(4) DEFAULT NULL,
  `service3_status` tinyint(4) DEFAULT NULL,
  `service1_subtitle` varchar(500) DEFAULT NULL,
  `service2_subtitle` varchar(500) DEFAULT NULL,
  `service_img` varchar(500) DEFAULT NULL,
  `service3_subtitle` varchar(500) DEFAULT NULL,
  `service1_description` varchar(500) DEFAULT NULL,
  `service2_description` varchar(500) DEFAULT NULL,
  `service3_description` varchar(500) DEFAULT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  `created` datetime NOT NULL,
  `updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_top_services`
--

INSERT INTO `tbl_top_services` (`id`, `service1_name`, `service2_name`, `service3_name`, `service1_status`, `service2_status`, `service3_status`, `service1_subtitle`, `service2_subtitle`, `service_img`, `service3_subtitle`, `service1_description`, `service2_description`, `service3_description`, `status`, `created`, `updated`) VALUES
(1, 'INTERNSHIPS', 'CUSTOMIZED SOFTWARES', 'CORPORATE TRAINING', 0, 1, 1, 'We provide internships in python Datascience and Python Machine Learning.For more details click here.', 'In PiSyst, we design and develop  specialized, reliable and high-quality website and softwares to provide our customers with best solutions. Till date we have completed 50+ projects in India and overseas in multiple technologies.', '1668678565925.gif', ' PiSyst has been around the corporate training sector for years. And, till date, it has trained thousands of students, helped them find jobs, and empowered them to carve a prospering career in the software sector.', ' Full Stack Developer, Web Development, Quality Analyst', 'Website, Data Science Projects, Online Food Ordering, Custom ERP Solution, Web/Mobile Applications,  Tool Management Software, End-to End Logistics  Solutions, Custom Software Requirements, AR/VR  App for Health Management. ', 'PHP Training,  Python Training, QA Automation Training, Full Stack Developer Training, Artificial Intelligence Training, Flutter App Development Training, Andriod App Development Training, Data Science- Machine Learning Training.', 1, '2022-08-09 20:24:54', '2022-11-17 15:19:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id` int(4) NOT NULL,
  `name` varchar(30) NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `created` datetime(6) NOT NULL,
  `description` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id`, `name`, `mobile`, `email`, `created`, `description`) VALUES
(80, 'avez', '9545384499', 'avezkazi7@gmail.com', '2024-01-30 11:57:00.000000', 'test'),
(81, 'Kunal Yadav', '8208146368', 'apurva.shahane@pisystindia.com', '2024-02-06 20:01:00.000000', 'Let me know sneha'),
(82, 'avez', '9545384499', 'avezkazi7@gmail.com', '2024-02-08 10:49:00.000000', 'test'),
(83, 'sneh', '8208146368', 'apurva.shahane@pisystindia.com', '2024-02-09 22:16:00.000000', 'Testing completed ');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_video_content`
--

CREATE TABLE `tbl_video_content` (
  `id` int(11) DEFAULT NULL,
  `video` varchar(500) DEFAULT NULL,
  `title` varchar(500) DEFAULT NULL,
  `sub_title` varchar(500) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created` timestamp NULL DEFAULT NULL,
  `updated` timestamp NULL DEFAULT NULL,
  `sub_point` varchar(500) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `url` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_video_content`
--

INSERT INTO `tbl_video_content` (`id`, `video`, `title`, `sub_title`, `status`, `created`, `updated`, `sub_point`, `image`, `url`) VALUES
(1, '168758946471.jpg', 'Look for our Video Gallery', 'You can view our videos to know more about us', 1, '2022-08-13 13:08:24', '2023-06-24 06:51:00', 'Features of PiSyst,How can TCI Help you?,What Business Solution you need from Pisyst?.', '1687589052189.jpeg', 'https://www.youtube.com/watch?v=xBb1bzznaFQ');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_whychooseus`
--

CREATE TABLE `tbl_whychooseus` (
  `id` int(4) NOT NULL,
  `title` varchar(50) NOT NULL,
  `subtitle` varchar(100) NOT NULL,
  `icon` varchar(200) NOT NULL,
  `created` datetime(6) NOT NULL,
  `updated` datetime(6) NOT NULL,
  `status` int(1) NOT NULL,
  `iconcolor` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_whychooseus`
--

INSERT INTO `tbl_whychooseus` (`id`, `title`, `subtitle`, `icon`, `created`, `updated`, `status`, `iconcolor`) VALUES
(2, 'Reliability', 'A Very essential foundation for unwavering and long-lasting performance.', 'bi bi-award', '2023-09-27 13:20:00.000000', '2024-02-09 10:14:00.000000', 1, '#bc4e16'),
(3, 'Excellence', 'Uncompromising, Superior, Crafted with Precision, Excellence at Every Turn.', 'bi bi-clipboard-check', '2023-09-29 11:10:00.000000', '2024-02-09 11:44:00.000000', 1, '#bc4e16'),
(4, 'Dependability', 'A Core Tenet Underpinning Trust, Consistency, Endurance, and Quality Always.', 'bi bi-wallet-fill', '2023-10-10 17:10:00.000000', '2024-02-09 11:45:00.000000', 1, '#bc4e16'),
(9, 'Productivity', 'Elevating Efficiency, Amplifying Output, Maximizing Results, Every Step.', 'bi bi-bar-chart-fill', '2023-11-21 23:11:00.000000', '2024-02-09 11:46:00.000000', 1, '#bc4e16'),
(11, 'testsssssss', 'ssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss', 'bi bi-alarm', '2024-01-31 10:15:00.000000', '2024-01-31 10:16:00.000000', 0, '#80ff80'),
(12, 'aaaaaaaaaaaaaaa', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', 'bi bi-alarm', '2024-02-06 11:42:00.000000', '2024-02-06 11:45:00.000000', 0, '#ff0080');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_about_us`
--
ALTER TABLE `tbl_about_us`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_achivements`
--
ALTER TABLE `tbl_achivements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_admin_logs`
--
ALTER TABLE `tbl_admin_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_banner`
--
ALTER TABLE `tbl_banner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_blogs`
--
ALTER TABLE `tbl_blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_blogs_category`
--
ALTER TABLE `tbl_blogs_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_brand_association`
--
ALTER TABLE `tbl_brand_association`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_carousel_design`
--
ALTER TABLE `tbl_carousel_design`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_checkpoints`
--
ALTER TABLE `tbl_checkpoints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_client_reviews`
--
ALTER TABLE `tbl_client_reviews`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_company`
--
ALTER TABLE `tbl_company`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_contact_us`
--
ALTER TABLE `tbl_contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_fact`
--
ALTER TABLE `tbl_fact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_faq`
--
ALTER TABLE `tbl_faq`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_featured_services`
--
ALTER TABLE `tbl_featured_services`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_features`
--
ALTER TABLE `tbl_features`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_frequently_asked_question`
--
ALTER TABLE `tbl_frequently_asked_question`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_frequently_asked_question_title`
--
ALTER TABLE `tbl_frequently_asked_question_title`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_gallary`
--
ALTER TABLE `tbl_gallary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_method1`
--
ALTER TABLE `tbl_method1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_method2`
--
ALTER TABLE `tbl_method2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_news`
--
ALTER TABLE `tbl_news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_policy`
--
ALTER TABLE `tbl_policy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_portfolio_images`
--
ALTER TABLE `tbl_portfolio_images`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_progress_feature`
--
ALTER TABLE `tbl_progress_feature`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_team`
--
ALTER TABLE `tbl_team`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_template`
--
ALTER TABLE `tbl_template`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_testimonials`
--
ALTER TABLE `tbl_testimonials`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_top_services`
--
ALTER TABLE `tbl_top_services`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_whychooseus`
--
ALTER TABLE `tbl_whychooseus`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_about_us`
--
ALTER TABLE `tbl_about_us`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_achivements`
--
ALTER TABLE `tbl_achivements`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_admin_logs`
--
ALTER TABLE `tbl_admin_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_banner`
--
ALTER TABLE `tbl_banner`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_blogs`
--
ALTER TABLE `tbl_blogs`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_blogs_category`
--
ALTER TABLE `tbl_blogs_category`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tbl_brand_association`
--
ALTER TABLE `tbl_brand_association`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_carousel_design`
--
ALTER TABLE `tbl_carousel_design`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_checkpoints`
--
ALTER TABLE `tbl_checkpoints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_client_reviews`
--
ALTER TABLE `tbl_client_reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_company`
--
ALTER TABLE `tbl_company`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_contact_us`
--
ALTER TABLE `tbl_contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `tbl_fact`
--
ALTER TABLE `tbl_fact`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_faq`
--
ALTER TABLE `tbl_faq`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_featured_services`
--
ALTER TABLE `tbl_featured_services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `tbl_features`
--
ALTER TABLE `tbl_features`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_frequently_asked_question`
--
ALTER TABLE `tbl_frequently_asked_question`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_frequently_asked_question_title`
--
ALTER TABLE `tbl_frequently_asked_question_title`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_gallary`
--
ALTER TABLE `tbl_gallary`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `tbl_method1`
--
ALTER TABLE `tbl_method1`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_method2`
--
ALTER TABLE `tbl_method2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_news`
--
ALTER TABLE `tbl_news`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_policy`
--
ALTER TABLE `tbl_policy`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_portfolio_images`
--
ALTER TABLE `tbl_portfolio_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_team`
--
ALTER TABLE `tbl_team`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tbl_template`
--
ALTER TABLE `tbl_template`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_testimonials`
--
ALTER TABLE `tbl_testimonials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_top_services`
--
ALTER TABLE `tbl_top_services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `tbl_whychooseus`
--
ALTER TABLE `tbl_whychooseus`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
