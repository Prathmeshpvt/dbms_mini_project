-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 08, 2025 at 06:18 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mini_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE `request` (
  `r_id` int(50) NOT NULL,
  `r_name` varchar(100) NOT NULL,
  `r_email` text NOT NULL,
  `r_mob` int(50) NOT NULL,
  `r_blood` text NOT NULL,
  `r_city` varchar(100) NOT NULL,
  `r_gender` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `request`
--

INSERT INTO `request` (`r_id`, `r_name`, `r_email`, `r_mob`, `r_blood`, `r_city`, `r_gender`) VALUES
(1, 'asdfgh', 'milindbhatkar555@gmail.com', 2147483647, 'B+', 'Amravati', 'Male'),
(2, 'Mithilesh Dhandale', 'mithilesh@gmail.com', 2147483647, 'B+', 'Amravati', 'Male'),
(5, 'Amit Sh', 'amit.shinde@gmail.com', 2147483647, 'B+', 'Aurangabad', 'Male'),
(6, 'Sneha Jadhav', 'sneha.jadhav@gmail.com', 2147483647, 'AB+', 'Pune', 'Female'),
(7, 'Vikas Kale', 'vikas.kale@gmail.com', 2147483647, 'O-', 'Akola', 'Male'),
(8, 'Komal Pawar', 'komal.pawar@gmail.com', 2147483647, 'A-', 'Amravati', 'Female'),
(9, 'Rohan More', 'rohan.more@gmail.com', 2147483647, 'B-', 'Wardha', 'Male'),
(10, 'Pooja Chavan', 'pooja.chavan@gmail.com', 2147483647, 'A+', 'Nashik', 'Female'),
(11, 'Sagar Joshi', 'sagar.joshi@gmail.com', 2147483647, 'O+', 'Mumbai', 'Male'),
(12, 'Neha Kulkarni', 'neha.kulkarni@gmail.com', 2147483647, 'B+', 'Pune', 'Female'),
(13, 'Ritesh Gawande', 'ritesh.gawande@gmail.com', 2147483647, 'AB-', 'Nagpur', 'Male'),
(14, 'Kiran Deshpande', 'kiran.deshpande@gmail.com', 2147483647, 'A-', 'Akola', 'Male'),
(15, 'Manisha Raut', 'manisha.raut@gmail.com', 2147483647, 'O-', 'Amravati', 'Female'),
(16, 'Aditya Patankar', 'aditya.patankar@gmail.com', 2147483647, 'A+', 'Nashik', 'Male'),
(17, 'Swati Khare', 'swati.khare@gmail.com', 2147483647, 'B+', 'Wardha', 'Female'),
(18, 'Aniket Korde', 'aniket.korde@gmail.com', 2147483647, 'AB+', 'Aurangabad', 'Male'),
(19, 'Vaishnavi Thakur', 'vaishnavi.thakur@gmail.com', 2147483647, 'O+', 'Pune', 'Female'),
(20, 'Yash Jagtap', 'yash.jagtap@gmail.com', 2147483647, 'A-', 'Mumbai', 'Male'),
(21, 'Pallavi Pawar', 'pallavi.pawar@gmail.com', 2147483647, 'B-', 'Nagpur', 'Female'),
(22, 'Sanket Choudhary', 'sanket.choudhary@gmail.com', 2147483647, 'O+', 'Akola', 'Male'),
(23, 'Nikita Wankhede', 'nikita.wankhede@gmail.com', 2147483647, 'AB+', 'Amravati', 'Female'),
(24, 'Tejas Bhise', 'tejas.bhise@gmail.com', 2147483647, 'A+', 'Aurangabad', 'Male'),
(25, 'Aishwarya More', 'aishwarya.more@gmail.com', 2147483647, 'O-', 'Nashik', 'Female'),
(26, 'Sameer Ingle', 'sameer.ingle@gmail.com', 2147483647, 'B+', 'Pune', 'Male'),
(27, 'Rutuja Lokhande', 'rutuja.lokhande@gmail.com', 2147483647, 'AB-', 'Mumbai', 'Female'),
(28, 'Chinmay Kulkarni', 'chinmay.kulkarni@gmail.com', 2147483647, 'A+', 'Nagpur', 'Male'),
(29, 'Deepali Rane', 'deepali.rane@gmail.com', 2147483647, 'O+', 'Wardha', 'Female'),
(30, 'Harshad Deshmukh', 'harshad.deshmukh@gmail.com', 2147483647, 'B-', 'Akola', 'Male'),
(31, 'Poonam Chitale', 'poonam.chitale@gmail.com', 2147483647, 'A-', 'Amravati', 'Female'),
(32, 'Nikhil Sathe', 'nikhil.sathe@gmail.com', 2147483647, 'AB+', 'Aurangabad', 'Male'),
(33, 'Sonal Gaikwad', 'sonal.gaikwad@gmail.com', 2147483647, 'O+', 'Mumbai', 'Female'),
(34, 'Abhishek Pawar', 'abhishek.pawar@gmail.com', 2147483647, 'B+', 'Nagpur', 'Male'),
(35, 'Kalyani Patil', 'kalyani.patil@gmail.com', 2147483647, 'O-', 'Wardha', 'Female'),
(36, 'Ajay Kumbhare', 'ajay.kumbhare@gmail.com', 2147483647, 'A+', 'Nashik', 'Male'),
(37, 'Shruti Kale', 'shruti.kale@gmail.com', 2147483647, 'AB+', 'Pune', 'Female'),
(38, 'Omkar Gajbhiye', 'omkar.gajbhiye@gmail.com', 2147483647, 'B-', 'Aurangabad', 'Male'),
(39, 'Snehal Shinde', 'snehal.shinde@gmail.com', 2147483647, 'A-', 'Akola', 'Female'),
(40, 'Tushar Pathak', 'tushar.pathak@gmail.com', 2147483647, 'O+', 'Amravati', 'Male'),
(41, 'Megha Rane', 'megha.rane@gmail.com', 2147483647, 'AB+', 'Pune', 'Female'),
(42, 'Kunal Thombre', 'kunal.thombre@gmail.com', 2147483647, 'A+', 'Mumbai', 'Male'),
(43, 'Prachi Ghodke', 'prachi.ghodke@gmail.com', 2147483647, 'B+', 'Wardha', 'Female'),
(44, 'Ravi Chavan', 'ravi.chavan@gmail.com', 2147483647, 'O-', 'Aurangabad', 'Male'),
(45, 'Sayali Jadhav', 'sayali.jadhav@gmail.com', 2147483647, 'AB-', 'Nagpur', 'Female'),
(46, 'Arjun Gaikwad', 'arjun.gaikwad@gmail.com', 2147483647, 'A+', 'Nashik', 'Male'),
(47, 'Mansi Ingle', 'mansi.ingle@gmail.com', 2147483647, 'O+', 'Amravati', 'Female'),
(48, 'Shubham Dabhade', 'shubham.dabhade@gmail.com', 2147483647, 'B-', 'Mumbai', 'Male'),
(49, 'Ritika Patil', 'ritika.patil@gmail.com', 2147483647, 'A-', 'Pune', 'Female'),
(50, 'Mayur Korde', 'mayur.korde@gmail.com', 2147483647, 'O+', 'Wardha', 'Male'),
(51, 'Tanvi Wagh', 'tanvi.wagh@gmail.com', 2147483647, 'AB+', 'Akola', 'Female'),
(52, 'Sandeep Jadhav', 'sandeep.jadhav@gmail.com', 2147483647, 'B+', 'Nagpur', 'Male'),
(53, 'Dhanora fasi', 'milindbhatkar555@gmail.com', 987654321, 'A+', 'Amravati', 'Male'),
(54, 'Ashwin', 'akfj3m', 522, 'A+', 'amt', 'male');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `request`
--
ALTER TABLE `request`
  ADD PRIMARY KEY (`r_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `request`
--
ALTER TABLE `request`
  MODIFY `r_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
