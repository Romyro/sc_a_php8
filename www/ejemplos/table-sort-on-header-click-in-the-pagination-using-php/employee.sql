CREATE TABLE `employee` (
  `id` int(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `emp_name` varchar(100) NOT NULL,
  `salary` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `city` varchar(80) NOT NULL,
  `email` varchar(100) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `employee` (`id`, `emp_name`, `salary`, `gender`, `city`, `email`, `timestamp`) VALUES
(1, 'Yogesh', '30000', 'male', 'Bhopal', 'yssyogesh@makitweb.com', '2018-02-07 01:47:29'),
(2, 'Vishal', '28000', 'male', 'Pune', 'vishal@gmail.com', '2018-02-07 01:47:41'),
(3, 'Vijay', '35000', 'male', 'Jaipur', 'vijayec@yahoo.com', '2018-02-07 01:47:52'),
(4, 'Rahul', '25000', 'male', 'Kanpur', 'rahul512@gmail.com', '2018-02-07 01:48:08'),
(5, 'Sonarika', '50000', 'female', 'Mumbai', 'bsonarika@gmail.com', '2018-02-07 01:48:26'),
(6, 'Jitentendre', '48000', 'male', 'Bhopal', 'jiten94@yahoo.com', '2018-02-07 01:48:43'),
(7, 'Aditya', '36000', 'male', 'Pune', 'aditya@gmail.com', '2018-02-07 01:49:07'),
(8, 'Anil', '32000', 'male', 'Indore', 'anilsingh@gmail.com', '2018-02-07 01:49:22'),
(9, 'Sunil', '48000', 'male', 'Nagpur', 'sunil1993@gmail.com', '2018-02-07 01:49:47'),
(10, 'Akilesh', '52000', 'male', 'Surat', 'akileshsahu@yahoo.com', '2018-02-07 01:50:15'),
(11, 'Raj', '48000', 'male', 'Ahmedabad', 'rajsingh@gmail.com', '2018-02-07 01:50:43'),
(12, 'Mayank', '54000', 'male', 'Ghaziabad', 'mpatidar@gmail.com', '2018-02-07 01:51:18'),
(13, 'Shalu', '43000', 'female', 'Bhopal', 'gshalu521@gmail.com', '2018-02-07 01:51:53'),
(14, 'Ravi', '32000', 'male', 'Ludhiana', 'ravisharma21@yahoo.com', '2018-02-07 01:52:20'),
(15, 'Shruti', '45000', 'female', 'Delhi', 'shruti@gmail.com', '2018-02-07 01:52:33'),
(16, 'Rishi', '38000', 'male', 'Mumbai', 'rishi121@gmail.com', '2018-02-07 01:52:57'),
(17, 'Rohan', '47000', 'male', 'Jaipur', 'rohansingh@gmail.com', '2018-02-07 01:53:14');