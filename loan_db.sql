/*
SQLyog Ultimate v10.00 Beta1
MySQL - 5.6.20 : Database - loan
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`loan` /*!40100 DEFAULT CHARACTER SET latin1 */;

/*Table structure for table `borrower` */

DROP TABLE IF EXISTS `borrower`;

CREATE TABLE `borrower` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` int(11) DEFAULT '0',
  `unique_no` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `zip_code` varchar(5) DEFAULT NULL,
  `mobile_no` varchar(20) DEFAULT NULL,
  `landline_no` varchar(20) DEFAULT NULL,
  `working_status` varchar(50) DEFAULT NULL,
  `loan_status` varchar(10) DEFAULT NULL,
  `status` varchar(10) DEFAULT 'ACTIVE',
  `date_saved` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `borrower` */

insert  into `borrower`(`id`,`group_id`,`unique_no`,`first_name`,`last_name`,`business_name`,`gender`,`email`,`birthdate`,`address`,`city`,`province`,`zip_code`,`mobile_no`,`landline_no`,`working_status`,`loan_status`,`status`,`date_saved`) values (1,0,'1239123','SKIP','SAYSON','','MALE','sayson619@gmail.com','1985-12-13','MINGLANILLA CEBU','CEBU','CEBU','6046','09179720175','4907152','EMPLOYEE','OPEN','ACTIVE','2018-01-25 11:44:30');

/*Table structure for table `borrower_group` */

DROP TABLE IF EXISTS `borrower_group`;

CREATE TABLE `borrower_group` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `leader_id` int(11) DEFAULT '0',
  `group_name` varchar(255) DEFAULT NULL,
  `collector_name` varchar(255) DEFAULT NULL,
  `meeting_schedule` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(10) DEFAULT 'ACTIVE',
  `date_saved` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `borrower_group` */

/*Table structure for table `guarantor` */

DROP TABLE IF EXISTS `guarantor`;

CREATE TABLE `guarantor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` int(11) DEFAULT '0',
  `unique_no` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `zip_code` varchar(5) DEFAULT NULL,
  `mobile_no` varchar(20) DEFAULT NULL,
  `landline_no` varchar(20) DEFAULT NULL,
  `working_status` int(11) DEFAULT '0',
  `status` varchar(10) DEFAULT 'ACTIVE',
  `date_saved` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `guarantor` */

/*Table structure for table `loan` */

DROP TABLE IF EXISTS `loan`;

CREATE TABLE `loan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT '0',
  `borrower_id` int(11) DEFAULT '0',
  `loan_no` varchar(50) DEFAULT NULL,
  `disbursed_by` varchar(10) DEFAULT NULL,
  `principal_amount` double DEFAULT '0',
  `release_date` date DEFAULT NULL,
  `maturity_date` date DEFAULT NULL,
  `interest_method` varchar(50) DEFAULT NULL,
  `interest_type` varchar(50) DEFAULT 'PERCENTAGE',
  `interest` double DEFAULT '0',
  `loan_interest` double DEFAULT '0',
  `loan_interest_per` varchar(10) DEFAULT NULL,
  `loan_duration` double DEFAULT '0',
  `loan_duration_per` varchar(10) DEFAULT NULL,
  `repayment_cycle` varchar(20) DEFAULT NULL,
  `no_repayments` double DEFAULT '0',
  `guarantor_id` varchar(50) DEFAULT '0',
  `description` varchar(255) DEFAULT NULL,
  `fees` double DEFAULT '0',
  `penalty` double DEFAULT '0',
  `due` double DEFAULT '0',
  `balance` double DEFAULT '0',
  `status` varchar(10) DEFAULT 'OPEN',
  `date_saved` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `loan` */

insert  into `loan`(`id`,`product_id`,`borrower_id`,`loan_no`,`disbursed_by`,`principal_amount`,`release_date`,`maturity_date`,`interest_method`,`interest_type`,`interest`,`loan_interest`,`loan_interest_per`,`loan_duration`,`loan_duration_per`,`repayment_cycle`,`no_repayments`,`guarantor_id`,`description`,`fees`,`penalty`,`due`,`balance`,`status`,`date_saved`) values (1,1,1,'LN-2018-01-0001','CASH',100,'2018-01-25','2021-01-25','FLAT RATE','PERCENTAGE',72,2,'PER MONTH',36,'MONTH','MONTHLY',36,'1','testing',0,0,172,172,'OPEN','2018-01-25 13:44:10');

/*Table structure for table `loan_schedule` */

DROP TABLE IF EXISTS `loan_schedule`;

CREATE TABLE `loan_schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `loan_id` int(11) DEFAULT '0',
  `no` int(11) DEFAULT '0',
  `date` date DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `principal` double DEFAULT '0',
  `interest` double DEFAULT '0',
  `fees` double DEFAULT '0',
  `penalty` double DEFAULT '0',
  `due` double DEFAULT '0',
  `paid` double DEFAULT '0',
  `pending_due` double DEFAULT '0',
  `total_due` double DEFAULT '0',
  `principal_balance` double DEFAULT '0',
  `date_saved` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=latin1;

/*Data for the table `loan_schedule` */

insert  into `loan_schedule`(`id`,`loan_id`,`no`,`date`,`description`,`principal`,`interest`,`fees`,`penalty`,`due`,`paid`,`pending_due`,`total_due`,`principal_balance`,`date_saved`) values (1,1,1,'2018-02-25','REPAYMENT',2.78,2,0,0,4.78,0,4.78,4.78,97.22,'2018-01-25 13:44:10'),(2,1,2,'2018-03-25','REPAYMENT',2.78,2,0,0,4.78,0,9.56,9.56,94.44,'2018-01-25 13:44:10'),(3,1,3,'2018-04-25','REPAYMENT',2.78,2,0,0,4.78,0,14.34,14.34,91.66,'2018-01-25 13:44:10'),(4,1,4,'2018-05-25','REPAYMENT',2.78,2,0,0,4.78,0,19.12,19.12,88.88,'2018-01-25 13:44:10'),(5,1,5,'2018-06-25','REPAYMENT',2.78,2,0,0,4.78,0,23.9,23.9,86.1,'2018-01-25 13:44:10'),(6,1,6,'2018-07-25','REPAYMENT',2.78,2,0,0,4.78,0,28.68,28.68,83.32,'2018-01-25 13:44:10'),(7,1,7,'2018-08-25','REPAYMENT',2.78,2,0,0,4.78,0,33.46,33.46,80.54,'2018-01-25 13:44:10'),(8,1,8,'2018-09-25','REPAYMENT',2.78,2,0,0,4.78,0,38.24,38.24,77.76,'2018-01-25 13:44:10'),(9,1,9,'2018-10-25','REPAYMENT',2.78,2,0,0,4.78,0,43.02,43.02,74.98,'2018-01-25 13:44:10'),(10,1,10,'2018-11-25','REPAYMENT',2.78,2,0,0,4.78,0,47.8,47.8,72.2,'2018-01-25 13:44:10'),(11,1,11,'2018-12-25','REPAYMENT',2.78,2,0,0,4.78,0,52.58,52.58,69.42,'2018-01-25 13:44:10'),(12,1,12,'2019-01-25','REPAYMENT',2.78,2,0,0,4.78,0,57.36,57.36,66.64,'2018-01-25 13:44:10'),(13,1,13,'2019-02-25','REPAYMENT',2.78,2,0,0,4.78,0,62.14,62.14,63.86,'2018-01-25 13:44:10'),(14,1,14,'2019-03-25','REPAYMENT',2.78,2,0,0,4.78,0,66.92,66.92,61.08,'2018-01-25 13:44:10'),(15,1,15,'2019-04-25','REPAYMENT',2.78,2,0,0,4.78,0,71.7,71.7,58.3,'2018-01-25 13:44:10'),(16,1,16,'2019-05-25','REPAYMENT',2.78,2,0,0,4.78,0,76.48,76.48,55.52,'2018-01-25 13:44:11'),(17,1,17,'2019-06-25','REPAYMENT',2.78,2,0,0,4.78,0,81.26,81.26,52.74,'2018-01-25 13:44:11'),(18,1,18,'2019-07-25','REPAYMENT',2.78,2,0,0,4.78,0,86.04,86.04,49.96,'2018-01-25 13:44:11'),(19,1,19,'2019-08-25','REPAYMENT',2.78,2,0,0,4.78,0,90.82,90.82,47.18,'2018-01-25 13:44:11'),(20,1,20,'2019-09-25','REPAYMENT',2.78,2,0,0,4.78,0,95.6,95.6,44.4,'2018-01-25 13:44:11'),(21,1,21,'2019-10-25','REPAYMENT',2.78,2,0,0,4.78,0,100.38,100.38,41.62,'2018-01-25 13:44:11'),(22,1,22,'2019-11-25','REPAYMENT',2.78,2,0,0,4.78,0,105.16,105.16,38.84,'2018-01-25 13:44:11'),(23,1,23,'2019-12-25','REPAYMENT',2.78,2,0,0,4.78,0,109.94,109.94,36.06,'2018-01-25 13:44:11'),(24,1,24,'2020-01-25','REPAYMENT',2.78,2,0,0,4.78,0,114.72,114.72,33.28,'2018-01-25 13:44:11'),(25,1,25,'2020-02-25','REPAYMENT',2.78,2,0,0,4.78,0,119.5,119.5,30.5,'2018-01-25 13:44:11'),(26,1,26,'2020-03-25','REPAYMENT',2.78,2,0,0,4.78,0,124.28,124.28,27.72,'2018-01-25 13:44:11'),(27,1,27,'2020-04-25','REPAYMENT',2.78,2,0,0,4.78,0,129.06,129.06,24.94,'2018-01-25 13:44:11'),(28,1,28,'2020-05-25','REPAYMENT',2.78,2,0,0,4.78,0,133.84,133.84,22.16,'2018-01-25 13:44:11'),(29,1,29,'2020-06-25','REPAYMENT',2.78,2,0,0,4.78,0,138.62,138.62,19.38,'2018-01-25 13:44:11'),(30,1,30,'2020-07-25','REPAYMENT',2.78,2,0,0,4.78,0,143.4,143.4,16.6,'2018-01-25 13:44:11'),(31,1,31,'2020-08-25','REPAYMENT',2.78,2,0,0,4.78,0,148.18,148.18,13.82,'2018-01-25 13:44:11'),(32,1,32,'2020-09-25','REPAYMENT',2.78,2,0,0,4.78,0,152.96,152.96,11.04,'2018-01-25 13:44:11'),(33,1,33,'2020-10-25','REPAYMENT',2.78,2,0,0,4.78,0,157.74,157.74,8.26,'2018-01-25 13:44:11'),(34,1,34,'2020-11-25','REPAYMENT',2.78,2,0,0,4.78,0,162.52,162.52,5.48,'2018-01-25 13:44:11'),(35,1,35,'2020-12-25','REPAYMENT',2.78,2,0,0,4.78,0,167.3,167.3,2.7,'2018-01-25 13:44:11'),(36,1,36,'2021-01-25','MATURITY',2.7,2,0,0,4.7,0,172,172,0,'2018-01-25 13:44:11');

/*Table structure for table `setup_loan_product` */

DROP TABLE IF EXISTS `setup_loan_product`;

CREATE TABLE `setup_loan_product` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_name` varchar(255) DEFAULT NULL,
  `status` varchar(10) DEFAULT 'ACTIVE',
  `date_saved` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `setup_loan_product` */

insert  into `setup_loan_product`(`id`,`product_name`,`status`,`date_saved`) values (1,'PERSONAL LOAN','ACTIVE','2018-01-25 11:40:44');

/*Table structure for table `setup_project` */

DROP TABLE IF EXISTS `setup_project`;

CREATE TABLE `setup_project` (
  `project_id` int(11) NOT NULL AUTO_INCREMENT,
  `project` varchar(255) DEFAULT NULL,
  `project_name` varchar(255) DEFAULT NULL,
  `project_location` varchar(255) DEFAULT NULL,
  `date_saved` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `title_id` int(11) DEFAULT NULL,
  `project_no` varchar(50) DEFAULT NULL,
  `project_agency` varchar(255) DEFAULT 'DPWH',
  `project_amount` double DEFAULT '0',
  `project_duration` double DEFAULT '0',
  `project_effectivity` date DEFAULT '1900-01-01',
  `project_expiry` date DEFAULT '1900-01-01',
  `status` varchar(50) DEFAULT 'ACTIVE',
  `package_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

/*Data for the table `setup_project` */

insert  into `setup_project`(`project_id`,`project`,`project_name`,`project_location`,`date_saved`,`title_id`,`project_no`,`project_agency`,`project_amount`,`project_duration`,`project_effectivity`,`project_expiry`,`status`,`package_id`) values (1,'MAIN OFFICE','CEBU','CEBU CITY','2017-05-01 20:39:15',1,'CC-01','DPWH',0,0,'1900-01-01','1900-01-01','ACTIVE',NULL),(8,'PROFIT CENTER','BRANCH A','CEBU CITY','2017-05-24 01:04:53',1,'BR-01','DPWH',0,0,'1900-01-01','1900-01-01','ACTIVE',NULL),(10,'PROFIT CENTER','BRANCH B','IT PARK','2017-05-25 18:12:56',1,'ESDHAKU','DPWH',0,0,'1900-01-01','1900-01-01','ACTIVE',NULL),(11,'PROFIT CENTER','BRANCH C','CARCAR','2017-05-25 18:14:06',1,'JGVBJH','DPWH',0,0,'1900-01-01','1900-01-01','ACTIVE',NULL);

/*Table structure for table `setup_restrictions` */

DROP TABLE IF EXISTS `setup_restrictions`;

CREATE TABLE `setup_restrictions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employee_id` int(11) DEFAULT NULL,
  `employee_name` varchar(255) DEFAULT NULL,
  `module` varchar(100) DEFAULT NULL,
  `restrict` int(11) DEFAULT '1',
  `date_saved` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `setup_restrictions` */

/*Table structure for table `setup_signatory` */

DROP TABLE IF EXISTS `setup_signatory`;

CREATE TABLE `setup_signatory` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `signatory_type` varchar(20) DEFAULT NULL,
  `signatory_name` varchar(255) DEFAULT NULL,
  `date_saved` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `setup_signatory` */

/*Table structure for table `setup_terms` */

DROP TABLE IF EXISTS `setup_terms`;

CREATE TABLE `setup_terms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `term_name` varchar(50) DEFAULT NULL,
  `term_days` double DEFAULT NULL,
  `date_saved` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `setup_terms` */

/*Table structure for table `setup_title` */

DROP TABLE IF EXISTS `setup_title`;

CREATE TABLE `setup_title` (
  `title_id` int(11) NOT NULL AUTO_INCREMENT,
  `title_name` varchar(250) DEFAULT NULL,
  `title_desc1` varchar(250) DEFAULT NULL,
  `title_desc2` varchar(250) DEFAULT NULL,
  `title_logo1` varchar(250) DEFAULT NULL,
  `title_logo2` varchar(250) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'ACTIVE',
  `tin` varchar(50) DEFAULT NULL,
  `sss` varchar(50) DEFAULT NULL,
  `pagibig` varchar(50) DEFAULT NULL,
  `philhealth` varchar(50) DEFAULT NULL,
  `userid` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`title_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `setup_title` */

insert  into `setup_title`(`title_id`,`title_name`,`title_desc1`,`title_desc2`,`title_logo1`,`title_logo2`,`status`,`tin`,`sss`,`pagibig`,`philhealth`,`userid`) values (1,'COMPANY A','CEBU CITY',NULL,NULL,NULL,'ACTIVE',NULL,NULL,NULL,NULL,NULL);

/*Table structure for table `setup_users` */

DROP TABLE IF EXISTS `setup_users`;

CREATE TABLE `setup_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `user_fullname` varchar(255) DEFAULT NULL,
  `type_user` varchar(20) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `dept_code` int(11) DEFAULT NULL,
  `proj_code` int(11) DEFAULT NULL,
  `proj_main` int(11) DEFAULT NULL,
  `status` varchar(10) DEFAULT 'ACTIVE',
  `date_saved` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `setup_users` */

insert  into `setup_users`(`id`,`username`,`password`,`user_fullname`,`type_user`,`employee_id`,`dept_code`,`proj_code`,`proj_main`,`status`,`date_saved`) values (1,'admin','p@ssw0rd','ADMINISTRATOR','ADMIN',1,0,1,1,'ACTIVE','2018-01-19 13:26:56');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
