-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 07, 2024 at 02:32 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `snapflix`
--
CREATE DATABASE IF NOT EXISTS `snapflix` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `snapflix`;

-- --------------------------------------------------------

--
-- Table structure for table `admin_details`
--

CREATE TABLE `admin_details` (
  `id` int(5) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `authority` varchar(20) NOT NULL,
  `contact_no` varchar(10) NOT NULL,
  `profile_photo` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_details`
--

INSERT INTO `admin_details` (`id`, `name`, `email`, `password`, `authority`, `contact_no`, `profile_photo`) VALUES
(1, 'a_nisal', 'nisal@gmail.com', 'Nisal@123', 'Security and Privacy', '0123456789', 'pro1.jpg'),
(2, 'a_nilumi', 'nilumi@gmail.com', 'Nilumi@123', 'User Management', '0987654321', 'pro4.jpg'),
(3, 'a_supethum', 'supethum@gmail.com', 'Supethum@123', 'Content Management', '0654321987', 'pro3.jpg'),
(4, 'a_binoth', 'binoth@gmail.dd', 'Binoth@123', 'Financial Authority', '0321987654', 'pro5.jpg'),
(5, 'a_viduth', 'viduth@gmail.com', 'Viduth@123', 'Technical Management', '0987654852', 'pro2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(4) NOT NULL,
  `movie` varchar(20) NOT NULL,
  `show_time` varchar(20) NOT NULL,
  `seat_count` int(4) NOT NULL,
  `total_ammount` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `user_id`, `movie`, `show_time`, `seat_count`, `total_ammount`) VALUES
(1, 1, 'Civil War', '1.30 - 4.00', 8, 8000),
(2, 1, 'The Garfield Movie', '5.30 - 8.00', 9, 9000),
(3, 1, 'Sinhabahu', '1.30 - 4.00', 4, 4000),
(4, 1, 'Civil War', '1.30 - 4.00', 3, 3000),
(5, 1, 'Civil War', '1.30 - 4.00', 3, 3000),
(6, 1, 'Civil War', '1.30 - 4.00', 3, 3000),
(7, 1, 'Kung Fu Panda 4 ', '9.30 - 12.00', 2, 2000),
(8, 1, 'King Arthur', '9.30 - 12.00', 2, 2000),
(9, 1, 'King Arthur', '9.30 - 12.00', 2, 2000),
(10, 1, 'King Arthur', '9.30 - 12.00', 2, 2000),
(11, 1, 'King Arthur', '9.30 - 12.00', 2, 2000),
(12, 1, 'King Arthur', '9.30 - 12.00', 2, 2000),
(13, 1, 'King Arthur', '9.30 - 12.00', 2, 2000),
(14, 1, 'King Arthur', '9.30 - 12.00', 2, 2000),
(15, 2, 'Civil War', '1.30 - 4.00', 1, 1000);

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`) VALUES
(10, 'How do I book movie tickets?', 'To book movie tickets, select your preferred movie, showtime, and seats. Add the tickets to your cart and proceed to checkout. You can then complete the payment using your preferred method.'),
(11, 'Can I cancel or modify my booking?', 'Yes, you can cancel or modify your booking before the showtime, but policies may vary. Visit the \"My Bookings\" section to make changes or contact customer support.'),
(23, 'How do I receive my tickets?', 'Once the booking is confirmed, your tickets will be emailed to you. You can also access them in the \"My Bookings\" section of your account or on our mobile app.');

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `inquiry_type` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `inquiry_type`, `name`, `contact_number`, `email`, `message`, `created_at`) VALUES
(1, 'General', 'test', '0714310048', 'test@g.c', 'gggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggtt', '2024-09-30 06:40:13');

-- --------------------------------------------------------

--
-- Table structure for table `moviemanagement`
--

CREATE TABLE `moviemanagement` (
  `ID` int(5) NOT NULL,
  `Name` varchar(30) NOT NULL,
  `Genre` varchar(20) NOT NULL,
  `Language` varchar(10) NOT NULL,
  `WatchTime` varchar(10) NOT NULL,
  `Year` date NOT NULL,
  `Director` varchar(50) NOT NULL,
  `Cast` varchar(500) NOT NULL,
  `Additional` varchar(10000) NOT NULL,
  `Theme` varchar(15) NOT NULL,
  `Theater` varchar(30) NOT NULL,
  `ShowTime` varchar(20) NOT NULL,
  `Image` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `moviemanagement`
--

INSERT INTO `moviemanagement` (`ID`, `Name`, `Genre`, `Language`, `WatchTime`, `Year`, `Director`, `Cast`, `Additional`, `Theme`, `Theater`, `ShowTime`, `Image`) VALUES
(1, 'Bagman', 'Crime', 'English', '93 min', '2024-09-20', 'Colm McCarthy', 'Sam Claflin, Steven Cree, Antonia Thomas', 'In the dark horror film BAGMAN, a family finds themselves ensnared in a nightmare as they are hunted by a malevolent, mythical creature. For centuries and across cultures, parents have warned their children of the legendary Bagman, who snatches innocent children and stuffs them into his vile, rotting bag-never to be seen again.\r\n', 'ComingSoon', '', '', 'bagman.png'),
(2, 'Civil War', 'Advanture', 'English', '109 min', '2024-04-11', '	Alex Garland', '	 Kirsten Dunst, Wagner Moura, Cailee Spaeny, Stephen McKinley Henderson', 'Civil War is a 2024 action thriller from writer and director Alex Garland. Starring Kirsten Dunst, Wagner Moura, and Stephen McKinley Henderson, Civil War takes place in the near future and shows the United States entering a new Civil War after California and Texas attempt to separate from the country.', 'NowShowing', 'theater 2', '1.30 - 4.00', 'civil war.jpg'),
(3, 'Deadpool & Wolverine', 'Action', 'English', '127 min', '2024-07-14', 'Shawn Levy', ' Ryan Reynolds, Hugh Jackman, Emma Corrin', 'Deadpool is offered a place in the Marvel Cinematic Universe by the Time Variance Authority, but instead recruits a variant of Wolverine to save his universe from extinction.', 'NowShowing', 'theater 1', '1.30 - 4.00', 'deadpool.jpg'),
(4, 'The Garfield Movie', 'Animation', 'English', '101 min', '2024-05-24', '	Mark Dindal', 'Chris Pratt, Samuel L. Jackson, Hannah Waddingham, Ving, Rhames, Nicholas Hoult', 'The Garfield Movie is a 2024 American animated comedy film based on the comic strip Garfield created by Jim Davis. Directed by Mark Dindal from a screenplay by Paul A. Kaplan, Mark Torgove, and David Reynolds, the film stars Chris Pratt as the voice of the titular character, alongside the voices of Samuel L. Jackson, Hannah Waddingham, Ving Rhames, Nicholas Hoult, Cecily Strong, Harvey Guillén, Brett Goldstein, Bowen Yang, and Snoop Dogg. In the film, Garfield is reunited with his long-lost father, a street cat named Vic, before being forced into joining him on a high-stakes adventure. It is the sixth Garfield film adaptation since Garfield\'s Pet Force, which was released fifteen years prior.', 'NowShowing', 'theater 1', '5.30 - 8.00', 'garfield.jpg'),
(5, 'King Arthur', 'History', 'English', '120 min', '2017-05-12', 'Guy Ritchie', 'Charlie Hunnam, Astrid Bergès-Frisbey, Jude Law', 'Robbed of his birthright, Arthur comes up the hard way in the back alleys of the city. But once he pulls the sword from the stone, he is forced to acknowledge his true legacy - whether he likes it or not.', 'NowShowing', 'theater 3', '9.30 - 12.00', 'king arthur.jpg'),
(6, 'Kung Fu Panda 4 ', 'Animation', 'English', '94 min', '2024-03-24', 'Mike Mitchell', 'Jack Black, Awkwafina, Viola Davis', 'After Po is tapped to become the Spiritual Leader of the Valley of Peace, he needs to find and train a new Dragon Warrior, while a wicked sorceress plans to re-summon all the master villains whom Po has vanquished to the spirit realm.', 'NowShowing', 'theater 3', '9.30 - 12.00', 'kungfu panda 4.jpg'),
(7, 'Megalopolis', 'Advanture', 'English', '138 min', '2024-12-24', 'Francis Ford Coppola', ' Adam Driver, Giancarlo Esposito, Nathalie Emmanuel, Aubrey Plaza, Shia LaBeouf', 'In an alternate present-day American Republic, Cesar Catilina has invented the revolutionary bio-adaptive building material Megalon and designed a futuristic utopian city Megalopolis, but New Rome city mayor Franklyn Cicero opposes the plans. After Cesar announces his intentions in a televised speech, Cicero leads a smear campaign against him involving the death of Cesar\'s wife and the unexplained disappearance of her body.', 'ComingSoon', '', '', 'Megalopolis.png'),
(8, 'Pathaan', 'Crime', 'Hindi', '146 min', '2023-01-25', '	Siddharth Anand', ' Shah Rukh Khan, Deepika Padukone, John Abraham, Dimple Kapadia', 'According to the teaser, as highlighted by Variety, the film chronicles the story of Pathaan, a RAW field agent who went missing for three years and had no trace of him until terrorists captured him in his last mission. They torture him in an attempt to acquire the information, but he ultimately cuts himself loose and flees the enemies\' clutches', 'NowShowing', 'theater 2', '9.30 - 12.00', 'pathaan.jpg'),
(9, 'Sinhabahu', 'Drama', 'Sinhala', '156 min', '2024-04-18', 'Somaratne Dissanayake', 'Akila Dhanuddara, Abhilashi Santhushki, Yashoda Wimaladharma, Sajitha Anthony', 'NR 1 hr 52 min History, Drama Set in Ancient India, the legendary King Sinhabahu grows up to defy his father. Starring Akhila Dhanuddhara Dusheni De Silva Jackson Anthony Director Somaratne Dissanayake Writer Somaratne Dissanayake', 'NowShowing', 'theater 2', '1.30 - 4.00', 'sinhabahu.jpg'),
(10, 'The Greatest of All Time', 'Comedy', 'Tamil', '126 min', '2024-10-17', 'Venkat Prabhu', 'Joseph Vijay, Jayaram, Prabhu Deva', 'An explosive thriller inspired by the 2004 Moscow Metro bombing, where a suicide bomber detonated in a crowded subway, killing dozens. It delves into the aftermath and pursuit of those responsible.', 'ComingSoon', '', '', 'The Greatest of All Time.jpg'),
(11, 'Visal Adare', 'Drama', 'Sinhala', '120 min', '2024-05-03', 'Wasawa Baduge', 'Dinakshie Priyasad, Sachin Liyanage, Rashiprabha Sandeepani, Nimesh Weeranga', 'Visal Adare (Sinhala: විසල් ආදරේ), is a 2024 Sri Lankan Sinhalese musical romantic drama film directed by Wasawa Baduge and Produced by Hasitha Jayasinghe, Densil Tissera, Roshan Anthonies, Himashel Alwis, Wasawa Baduge.', 'NowShowing', 'theater 2', '5.30 - 8.00', 'visal adare.jpg'),
(12, 'The Wild Robot', 'Animation', 'English', '102 min', '2024-11-27', '	Chris Sanders', ' Lupita Nyong\'o, Pedro Pascal, Kit Connor, Bill Nighy, Stephanie Hsu', 'Synopsis Details The Wild Robot” follows Rozzum 7134 (“Roz” for short), a futuristic robot that washes ashore on a deserted island. A tale of survival and discovery begins when she becomes the unexpected protector to an orphaned gosling, which she names Brightbill.', 'ComingSoon', '', '', 'the wild robot.png');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(5) NOT NULL,
  `message` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `message`, `created_at`) VALUES
(1, 'Hello! Welcome to SnapFlix! New offers are available.', '2024-10-06 20:17:09');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `offer_name` varchar(255) NOT NULL,
  `offer_size` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `offer_name`, `offer_size`, `name`, `contact`, `date`, `time`, `email`, `created_at`) VALUES
(1, 'Family Package', '30% OFF', 'test', '7464645', '2024-10-29', '13:27:00', 'aluth@g.c', '2024-09-30 21:23:56'),
(2, '', '', 'viduth', '1234567891', '2024-10-09', '19:12:00', 'viduth@gmail.com', '2024-10-06 13:43:17'),
(3, 'Weekend Special', '50% OFF', 'binoth', '0712353563', '2024-10-09', '20:04:00', 'binoth@gmail.com', '2024-10-06 14:35:14'),
(4, 'Weekend Special', '50% OFF', 'viduth', '1', '2024-10-07', '17:31:00', 'viduth@gmail.com', '2024-10-07 11:01:48');

-- --------------------------------------------------------

--
-- Table structure for table `privacy_policy`
--

CREATE TABLE `privacy_policy` (
  `id` int(11) NOT NULL,
  `section_title` varchar(255) NOT NULL,
  `section_content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `privacy_policy`
--

INSERT INTO `privacy_policy` (`id`, `section_title`, `section_content`) VALUES
(1, 'Introduction', 'At SnapFlix, we value your privacy and are committed to protecting your personal information. This Privacy Policy outlines the types of information we collect, how we use and safeguard that information, and how you can contact us regarding your privacy concerns. By using our website [website URL] or services, you consent to the practices described in this Privacy Policy.'),
(2, 'Information Collection', 'We may collect both personal and non-personal information when you interact with our website or services. This information may include, but is not limited to:\r\n\r\nPersonal Information: When you register on our site, subscribe to a newsletter, fill out a form, or make a purchase, you may be asked to enter your name, email address, mailing address, phone number, payment information, and other identifying details.\r\n\r\nNon-Personal Information: We may also collect non-personally identifiable information automatically as you navigate through the website, such as IP address, browser type, device information, and browsing habits (e.g., pages viewed, time spent on the site).'),
(3, 'Use of Information', 'We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except in the following situations:\r\n\r\nService Providers: We may share your information with trusted third-party service providers who assist us in operating our website, conducting business, or serving you, provided that these parties agree to keep the information confidential.\r\n\r\nLegal Obligations: We may disclose your information when required by law or in response to valid requests by public authorities (e.g., a court or government agency).\r\n\r\nBusiness Transfers: In the event of a merger, acquisition, or sale of assets, your personal information may be transferred as part of the business transaction.'),
(4, 'security', 'We implement a variety of security measures to maintain the safety of your personal information. These measures include encryption of sensitive data, access controls, and secure storage practices. While we strive to protect your information, no method of transmission over the internet or electronic storage is 100% secure, so we cannot guarantee its absolute security.'),
(5, 'Cookies', 'Cookies are small files that a site or its service provider transfers to your computer’s hard drive through your web browser (if you allow). These cookies enable the site to recognize your browser and capture certain information. We use cookies to:\r\n\r\nTrack the usage of our site to improve user experience.\r\nUnderstand and save user preferences for future visits.\r\nProvide personalized content and targeted advertising.\r\nYou may choose to disable cookies through your browser settings. However, please note that if you disable cookies, some features of the website may not function properly.'),
(6, 'Contact Us', 'If you have any questions about this Privacy Policy, please contact us at:\r\n\r\nSnapFlix\r\nPittugala - Malabe');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(10) NOT NULL,
  `user_name` varchar(20) NOT NULL,
  `user_email` varchar(50) NOT NULL,
  `user_dob` date DEFAULT NULL,
  `user_password` varchar(20) NOT NULL,
  `profile_picture` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `user_name`, `user_email`, `user_dob`, `user_password`, `profile_picture`) VALUES
(1, 'user1', 'user1@gmail.com', '2024-10-06', '123456789', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_details`
--
ALTER TABLE `admin_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `moviemanagement`
--
ALTER TABLE `moviemanagement`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `privacy_policy`
--
ALTER TABLE `privacy_policy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_details`
--
ALTER TABLE `admin_details`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `moviemanagement`
--
ALTER TABLE `moviemanagement`
  MODIFY `ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `privacy_policy`
--
ALTER TABLE `privacy_policy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
