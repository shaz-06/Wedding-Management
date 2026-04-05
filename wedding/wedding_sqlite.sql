-- SQLite Version of Wedding Management System Database

PRAGMA foreign_keys = OFF;

-- Table structure for table `admin`
CREATE TABLE IF NOT EXISTS `admin` (
  `aid` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `psw` TEXT NOT NULL
);

INSERT INTO `admin` (`aid`, `name`, `psw`) VALUES (1, 'admin', 'admin');

-- Table structure for table `catering`
CREATE TABLE IF NOT EXISTS `catering` (
  `cid` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `price` TEXT NOT NULL,
  `descr` TEXT NOT NULL
);

INSERT INTO `catering` (`cid`, `name`, `price`, `descr`) VALUES (1, 'Punjabi Food', '125555', 'PAji da dhamal');

-- Table structure for table `decoration`
CREATE TABLE IF NOT EXISTS `decoration` (
  `did` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `price` TEXT NOT NULL,
  `descr` TEXT NOT NULL
);

INSERT INTO `decoration` (`did`, `name`, `price`, `descr`) VALUES (1, 'nri Style', '125555', 'good');

-- Table structure for table `music`
CREATE TABLE IF NOT EXISTS `music` (
  `mid` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `price` TEXT NOT NULL,
  `descr` TEXT NOT NULL
);

INSERT INTO `music` (`mid`, `name`, `price`, `descr`) VALUES (1, 'dj Rujhan', '25000', 'bhanda');

-- Table structure for table `photoshop`
CREATE TABLE IF NOT EXISTS `photoshop` (
  `pid` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `price` TEXT NOT NULL,
  `descr` TEXT NOT NULL
);

INSERT INTO `photoshop` (`pid`, `name`, `price`, `descr`) VALUES (1, 'Dslr ', '55000', 'dslr System '), (2, 'shubham', '5000', 'nothing');

-- Table structure for table `registration`
CREATE TABLE IF NOT EXISTS `registration` (
  `reg_id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `dname` TEXT NOT NULL,
  `dlname` TEXT NOT NULL,
  `wdate` TEXT NOT NULL,
  `pno` TEXT NOT NULL,
  `vid` INTEGER NOT NULL,
  `mid` INTEGER NOT NULL,
  `cid` INTEGER NOT NULL,
  `did` INTEGER NOT NULL,
  `tid` INTEGER NOT NULL,
  `pid` INTEGER NOT NULL
);

INSERT INTO `registration` (`reg_id`, `name`, `dname`, `dlname`, `wdate`, `pno`, `vid`, `mid`, `cid`, `did`, `tid`, `pid`) VALUES (10, 'Rajesh', 'Rajesh', 'Rama', '2023-03-07', '1500', 1, 0, 0, 0, 0, 0), (11, 'Rajesh', 'Xy', 'VC', '2023-01-28', '100', 0, 0, 0, 0, 0, 0);

-- Table structure for table `theme`
CREATE TABLE IF NOT EXISTS `theme` (
  `tid` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `price` TEXT NOT NULL,
  `descr` TEXT NOT NULL
);

INSERT INTO `theme` (`tid`, `name`, `price`, `descr`) VALUES (1, 'Western thme', '58222', 'looking very good'), (2, 'Holding', '12000', 'Holding is the best wedding th');

-- Table structure for table `u_info`
CREATE TABLE IF NOT EXISTS `u_info` (
  `uid` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `uname` TEXT NOT NULL,
  `email` TEXT NOT NULL,
  `pno` TEXT NOT NULL,
  `adds` TEXT NOT NULL,
  `psw` TEXT NOT NULL
);

INSERT INTO `u_info` (`uid`, `name`, `uname`, `email`, `pno`, `adds`, `psw`) VALUES (1, 'rajesh', 'rajesh', 'rajesh@gmail.com', '9148002717', 'dbit', 'rajesh');

-- Table structure for table `venue`
CREATE TABLE IF NOT EXISTS `venue` (
  `vid` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL,
  `price` TEXT NOT NULL,
  `descr` TEXT NOT NULL
);

INSERT INTO `venue` (`vid`, `name`, `price`, `descr`) VALUES (1, 'Xyz', '2500', 'Beautiful view '), (2, 'Raj Palace', '15222', 'very good place');

PRAGMA foreign_keys = ON;
