-- phpMyAdmin SQL Dump
-- version 4.2.12deb2+deb8u1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Mar 22, 2016 at 11:42 PM
-- Server version: 5.5.44-0+deb8u1
-- PHP Version: 5.6.17-0+deb8u1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `smarthome_db`
--
CREATE DATABASE IF NOT EXISTS `smarthome_db` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `smarthome_db`;

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_AddNewUser`(IN `p_userId` VARCHAR(10), IN `p_UserName` VARCHAR(25), IN `p_Password` VARCHAR(15), IN `p_image` BLOB)
BEGIN
	INSERT into users (userId ,userName,Password,image) values (p_userId,p_UserName,md5(p_Password),p_image);
	


END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_applianceInfo`()
    NO SQL
BEGIN
	select a.applianceID,a.applianceName,a.status,a.appliancetype,a.Powerconsumption,r.roomName,f.floorName from appliance a, rooms r,floor f where a.roomNo=r.roomNo and a.floorNo=f.FloorNo;

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_applianceStatusOn`()
    NO SQL
BEGIN
	declare count int(10);
    
    select count(applianceID) into count from appliance where status=1;
    
    if count > 0 then
    	
        select a.applianceID,a.applianceName,b.roomName,c.floorName from appliance a,rooms b,floor c where a.roomNo=b.roomNo and a.floorNo=c.floorNo and a.status=1; 
    
    else
    	select 0;
    
    end if;


END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_appsNotLocked`()
    NO SQL
BEGIN
	declare count int(10);
    set count=0;
    select count(applianceID) into count from appliance where appliance.applianceID not in (select applianceId from userAppliances);
    
    if count>0 then
	select applianceID,applianceName from appliance where appliance.applianceID not in (select applianceId from userAppliances);
    else
    	select 0;
    end if;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_changeFloorMasterSwitch`(IN `p_floorName` VARCHAR(50))
    NO SQL
BEGIN
	Declare floor int(10);
    Declare status tinyint(1);    
    
    select MasterSwitch into status from floor where floorName=p_floorName;
    
    select floorNo into floor from floor where floorName=p_floorName;
    
    if status=1 then
    
    	update floor set MasterSwitch=0 where floorNo=floor;
        
        update appliance set status=0 where floorNo=floor;
        
       	select applianceId from appliance where floorNo=floor;
    
    else
    
    	update floor set MasterSwitch=1 where floorNo=floor;
        
        select MasterSwitch from floor where floorNo=floor;
        
   end if;
 
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_floorLayoutInfo`(IN `p_floorName` VARCHAR(30))
    NO SQL
BEGIN
	Declare floor int(10);
    Declare count int(50);
    select floorNo into floor from floor where floorName=p_floorName;
    
    select f.floorName,f.MasterSwitch,count(a.applianceId),sum(a.powerConsumption) from appliance a, floor f where a.status=1 and f.floorNo=floor and a.floorNo=floor; 
  

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_getFloors`()
    NO SQL
Begin
	select floorNo,floorName from floor;


End$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_getRooms`(IN `p_floorName` VARCHAR(20))
    NO SQL
BEGIN
	
	declare floor int(10);
    
    select floorNo into floor from floor where floorName=p_floorName;
    
    select roomName from rooms where floorNo= floor;

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_listOfAppliances`()
BEGIN
	DECLARE counts int;
    
	select count(applianceId) into counts from appliance;
	if counts>0 then
		SELECT applianceId, applianceName,status from appliance ;
	else
		select 0;
	end if;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_lockappliance`(IN `appid` INT(10))
    NO SQL
BEGIN
	declare count int(10);
    declare app int(20);
    set app=0;
    set count=0;
    
    select applianceId into app from appliance where applianceId=appid;
    
    select count(applianceID) into count from appliance where appliance.applianceID not in (select applianceId from userAppliances);
    
    if count>0 and app<> 0 then
		insert into userappliances (applianceID) values(appid);
	else
    	select 0;
    end if;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_lockedAppliance`()
    NO SQL
BEGIN
	declare count int(10);
    
    select count(applianceID) into count  from userappliances;
    
    if count>0 then
    
    	select a.applianceID,b.applianceName,b.status from userappliances a,appliance b where a.applianceID=b.applianceID; 
    
    else
    	select 0;
    
    
    end if;


END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_lockedByUser`(IN `uid` VARCHAR(10))
    NO SQL
BEGIN
	declare counts int(10);
    set counts=0;
    select count(userID) into counts from userappliances where userId=uid;
    
    if counts>0 then
		select a.applianceID,b.applianceName,b.status from userappliances a,appliance b where a.applianceId=b.applianceId and a.userId=uid;
    else
    	select 0;
    end if;

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_notLockedByUser`(IN `uid` VARCHAR(10))
    NO SQL
BEGIN
	declare counts int(20);
    set counts=0;
	
    select count(userID) into counts from userappliances where userId!=uid;
    
    if counts>0 then
		select a.applianceID,b.applianceName,b.status from userappliances a,appliance b where a.applianceId=b.applianceId and a.userId!=uid;
    else
    	select 0;
    end if;

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_powerAndTotalAppliances`(IN `p_floorName` VARCHAR(30))
    NO SQL
BEGIN
	Declare floor int(10);
    Declare count int(50);
    select floorNo into floor from floor where floorName=p_floorName;
    
    select count(applianceId),sum(powerConsumption) from appliance where status=1 and floorNo=floor; 
  

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_roomLayout`(IN `p_floorName` VARCHAR(30), IN `p_roomName` VARCHAR(30))
    NO SQL
BEGIN
    declare room int(10);
    declare floor int(10);
 	
 	select floorNo into floor from floor where floorName=p_floorName;
    
   select roomNo into room from rooms where roomName=p_roomName and floorNo=floor;
    
   
   select a.applianceId,a.applianceName,a.status,f.MasterSwitch from appliance a,floor f where a.roomNo=room and f.floorNo=floor;
    
 
	

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_roomPowerConsumption`(IN `p_floorName` VARCHAR(30), IN `p_roomName` VARCHAR(30))
    NO SQL
BEGIN
	declare floor int(10);
    declare room int(10);
    declare Pconsumption int(20);
   
   select floorNo into floor from floor where floorName=p_floorName;
 
   select roomNo into room from rooms where roomName=p_roomName and floorNo=floor;
 	   
   select sum(powerConsumption) into Pconsumption from appliance where roomNo=room and status=1;
    
  select p_floorName,p_roomName,Pconsumption;
	

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_unlock`(IN `appid` INT(10))
    NO SQL
BEGIN
	delete from userappliances where applianceId=appid;


END$$

--
-- Functions
--
CREATE DEFINER=`root`@`localhost` FUNCTION `sf_addAppliance`(`p_applianceName` VARCHAR(20), `p_applianceType` VARCHAR(50), `p_powerConsumption` INT(30), `p_floorName` VARCHAR(20), `p_roomName` VARCHAR(50)) RETURNS int(11)
BEGIN
	declare pin int(10);
    declare count int(10);
    declare floor int(10);
    declare room int(30);
    declare p_check int(10);
  
  select count(pinNo) into count from raspberrypins where status=0;
   
    if count=0 then
    
    	return -1;
     else
    	select floorNo into floor from floor where floorName=p_floorName;
       		
        select roomNo into room from rooms where roomName=p_roomName and floorNo=floor;
       
    	select count(applianceName) into p_check from appliance where applianceName=p_applianceName and roomNo=room and floorNo=floor;
        
        if p_check=0 then
   			select pinNo into pin from raspberrypins where status=0 order by status asc limit 1;
      
            insert into appliance (	applianceID,applianceName,applianceType,powerConsumption,roomNo,floorNo)
        values(pin,p_applianceName,p_applianceType,p_powerconsumption,room,floor);
      
        
        	update raspberrypins set status=1 where pinNo=pin;
    		return pin;
         else 
         return  0;
    
 	end if;
    
    end if;

END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `sf_addFloor`(`p_floorName` VARCHAR(20)) RETURNS int(11)
    NO SQL
BEGIN
	declare floor int(10);
    declare count int(10);
    set floor=0;
    select count(floorName) into count from floor where floorName=p_floorName;
    if count=0 then
		select floorNo into floor from floor order by floorNo desc limit 1;
		set floor=floor+1;
    	insert into floor(floorNo,floorName) values(floor,p_floorName);
        return 1;
   	else
    	return 0;
    end if;
    
   

END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `sf_addRoom`(`p_roomName` VARCHAR(20), `p_floorName` VARCHAR(20)) RETURNS int(10)
    NO SQL
Begin

	declare room int(10);
    declare floor int(10);
    declare count int(10);
    declare totalRoom int(10);
  	
    select floorNo into floor from floor where floorName=p_floorName;
    
    select count(roomName) into count from rooms where roomName=p_roomName and floorNo=floor;
    	
	
	select totalrooms into totalRoom from floor where floorName=p_floorName;
	    
    if count=0 then
	
    	select roomNo into room from rooms order by roomNo desc limit 1;
    
   	    set room=room+1;
    
    	insert into rooms(roomNo,roomName,floorNo) values(room,p_roomName,floor);
    
    	set totalroom= totalroom+1;
	
    	update floor set totalrooms= totalroom where floorName=p_floorName;
		return 1;
    else
    
    	return 0;
    end if;
END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `sf_currentUsagePercent`() RETURNS int(20)
    NO SQL
BEGIN
	DECLARE sum int(100);
    DECLARE pc int(100);
    declare result int(100);
	select sum(powerconsumption) into sum from appliance;
    select sum(powerconsumption) into pc from appliance where status=1;
	if sum>0 then
		set result=(pc/sum)*100;
        return result;
     else
		return 0;
	end if;
END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `sf_floorPower`(`p_floorName` VARCHAR(30)) RETURNS int(10)
    NO SQL
BEGIN
	Declare floor int(10);
    Declare power int(50);
    select floorNo into floor from floor where floorName=p_floorName;
    
    select sum(powerconsumption) into power from appliance where status=1 and floorNo=floor; 
  return power;

END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `sf_getMasterSwitch`(`p_floorName` VARCHAR(30)) RETURNS tinyint(1)
    NO SQL
BEGIN
	Declare floor int(10);
    Declare MS int(50);
    select floorNo into floor from floor where floorName=p_floorName;
    
    select MasterSwitch into MS from floor where floorNo=floor; 
  return MS;

END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `sf_login`(`p_userID` VARCHAR(10), `p_Password` VARCHAR(15)) RETURNS tinyint(1)
BEGIN
	
	declare count tinyint(1);
    DECLARE pass varchar(15);
   set pass=md5(p_Password);
    set count=0;
	select count(userID) into count from users where userId=p_userID and password=pass;
    
	if	count=1 then
		return count;
	else
		return count;
	end if;
END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `sf_powerconsumption`() RETURNS int(100)
    NO SQL
BEGIN
	declare power int(100);
    set power=0;
    select sum(powerConsumption) into power from appliance where status=1;
    if (power>0) then
    	return power;
	else
    	return 0;
    end if;

END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `sf_totalApplianceCountFloor`(`p_floorName` VARCHAR(50)) RETURNS int(10)
    NO SQL
BEGIN
	Declare floor int(10);
    Declare count int(50);
    select floorNo into floor from floor where floorName=p_floorName;
    
    select count(applianceId) into count from appliance where status=1 and floorNo=floor; 
  return count;

END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `sf_totalAppliancesInRoom`(`p_floorName` VARCHAR(30), `p_roomName` VARCHAR(30)) RETURNS int(20)
    NO SQL
BEGIN
	Declare count int(20);
    declare floor int(20);
    declare room int(20);
    
    select floorNo into floor from floor where floorName=p_floorName;
    
    select roomNo into room  from rooms where roomName=p_roomName and floorNo=floor;
    
    select count(applianceId) into count from appliance where status=1 and roomNo=room and floorNo=floor;
    
    return count;


END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `sf_turnapplianceonoff`(`p_ApplianceId` INT(10)) RETURNS tinyint(1)
BEGIN 
	declare appstatus tinyint(1);
   
   select Status into appstatus from appliance where applianceId=P_Applianceid;
   	 if appstatus = 0 then
    
   		 UPDATE appliance
   		 SET    
     	      status=1                   
   		 WHERE   applianceID=P_Applianceid; 
    	return 1;
   		 else
    		UPDATE appliance
            SET    
           	status=0                  
   			 WHERE applianceID=P_Applianceid ;
    		return 0;
    end if;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `appliance`
--

CREATE TABLE IF NOT EXISTS `appliance` (
  `applianceID` int(10) NOT NULL DEFAULT '0',
  `applianceName` varchar(20) DEFAULT NULL,
  `applianceType` varchar(50) DEFAULT NULL,
  `powerConsumption` int(10) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `roomNo` int(10) NOT NULL DEFAULT '0',
  `floorNo` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `appliance`
--

INSERT INTO `appliance` (`applianceID`, `applianceName`, `applianceType`, `powerConsumption`, `status`, `roomNo`, `floorNo`) VALUES
(5, 'Bulb', '0', 11, 0, 1, 1),
(7, 'Fridge', '0', 150, 0, 2, 1),
(8, 'Fan', '0', 50, 1, 4, 2),
(10, 'fridge2', '0', 100, 0, 6, 5),
(11, 'Bulb', '0', 20, 0, 7, 3),
(12, 'washing machine', '0', 120, 0, 8, 5),
(13, 'washing machine2', '0', 120, 0, 9, 8),
(15, 'Tv', '0', 100, 0, 10, 10),
(16, 'Tv2', '0', 100, 0, 16, 6),
(18, 'Rice cooker', '0', 190, 0, 14, 9),
(19, 'Rice cooker2', '0', 190, 0, 15, 1),
(21, 'Gyser2', '0', 1500, 0, 17, 2),
(22, 'Fridge', 'Cooling', 200, 0, 1, 1),
(23, 'ac', 'cooling', 1000, 1, 4, 2),
(24, 'table lamp', 'Lighting', 35, 0, 3, 1),
(26, 'Oven', 'Cooking', 80, 0, 6, 5),
(29, 'yawar', 'Entertainment', 900, 0, 6, 5),
(31, 'power kettle', 'Cooking', 32, 0, 6, 5),
(32, 'dish washer', 'Entertainment', 21, 0, 1, 1),
(33, 'Street light', 'Lighting', 150, 0, 1, 1),
(34, 'Rice cooker', 'Cooking', 20, 0, 1, 1),
(35, 'ac f', 'Cooling', 32, 0, 5, 3),
(37, 'Rice cooker', 'Cooking', 100, 0, 4, 2),
(38, 'Light', 'Lighting', 1000, 0, 4, 2),
(39, 'tractor', 'Entertainment', 32, 0, 7, 3),
(40, 'Light', 'Entertainment', 1000, 0, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `floor`
--

CREATE TABLE IF NOT EXISTS `floor` (
  `floorNo` int(10) NOT NULL DEFAULT '0',
  `floorName` varchar(20) NOT NULL DEFAULT 'Floor',
  `totalRooms` int(20) NOT NULL DEFAULT '0',
  `MasterSwitch` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `floor`
--

INSERT INTO `floor` (`floorNo`, `floorName`, `totalRooms`, `MasterSwitch`) VALUES
(1, 'ground floor', 6, 0),
(2, 'first floor', 11, 1),
(3, 'second floor', 6, 0),
(5, 'zamato', 8, 0),
(6, 'panaji', 1, 0),
(8, 'sahi', 1, 0),
(9, 'abass', 2, 0),
(10, 'ac', 2, 0),
(11, 'first', 0, 0),
(12, 'Fazz', 1, 0),
(13, 'Basement', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `raspberrypins`
--

CREATE TABLE IF NOT EXISTS `raspberrypins` (
  `pinNo` int(10) NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `raspberrypins`
--

INSERT INTO `raspberrypins` (`pinNo`, `status`) VALUES
(5, 1),
(7, 1),
(8, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(15, 1),
(16, 1),
(18, 1),
(19, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(26, 1),
(29, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1);

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE IF NOT EXISTS `rooms` (
  `roomNo` int(30) NOT NULL DEFAULT '0',
  `roomName` varchar(20) DEFAULT 'room',
  `floorNo` int(30) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`roomNo`, `roomName`, `floorNo`) VALUES
(1, 'kitchen', 1),
(2, 'dining room', 1),
(3, 'BedRoom', 1),
(4, 'Dining Room', 2),
(5, 'Guest Room', 3),
(6, 'aassd', 5),
(7, 'Bed Room', 3),
(8, 'Store Room', 5),
(9, 'Clinic', 8),
(10, 'Garage', 10),
(11, 'Garage', 13),
(12, 'Garage', 12),
(13, 'balcony', 3),
(14, 'room', 9),
(15, 'bro office', 1),
(16, 'amir office', 2),
(17, 'fred clinic', 2),
(18, 'Garage', 6),
(19, 'balcony front', 2),
(20, 'office', 3);

-- --------------------------------------------------------

--
-- Table structure for table `userappliances`
--

CREATE TABLE IF NOT EXISTS `userappliances` (
  `applianceID` int(10) NOT NULL DEFAULT '0',
  `userId` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `userappliances`
--

INSERT INTO `userappliances` (`applianceID`, `userId`) VALUES
(11, NULL),
(5, 'USER001'),
(7, 'USER001'),
(8, 'user002');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `userId` varchar(10) NOT NULL DEFAULT 'SMART',
  `userName` varchar(25) NOT NULL,
  `Password` varchar(15) DEFAULT NULL,
  `image` blob
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userId`, `userName`, `Password`, `image`) VALUES
('USER001', 'suhail hussain', '827ccb0eea8a706', NULL),
('USER002', 'yawar haneef', '827ccb0eea8a706', NULL),
('USER003', 'feroz rah', '827ccb0eea8a706', NULL),
('USER004', 'faizan malik', '827ccb0eea8a706', NULL),
('USER005', 'Ahsan', '827ccb0eea8a706', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appliance`
--
ALTER TABLE `appliance`
 ADD PRIMARY KEY (`applianceID`);

--
-- Indexes for table `floor`
--
ALTER TABLE `floor`
 ADD PRIMARY KEY (`floorNo`);

--
-- Indexes for table `raspberrypins`
--
ALTER TABLE `raspberrypins`
 ADD PRIMARY KEY (`pinNo`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
 ADD PRIMARY KEY (`roomNo`), ADD KEY `floorNo` (`floorNo`);

--
-- Indexes for table `userappliances`
--
ALTER TABLE `userappliances`
 ADD PRIMARY KEY (`applianceID`), ADD KEY `applianceID` (`applianceID`), ADD KEY `fk_userId` (`userId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
 ADD PRIMARY KEY (`userId`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appliance`
--
ALTER TABLE `appliance`
ADD CONSTRAINT `appliance_ibfk_1` FOREIGN KEY (`applianceID`) REFERENCES `raspberrypins` (`pinNo`),
ADD CONSTRAINT `fk_applainceId` FOREIGN KEY (`applianceID`) REFERENCES `raspberrypins` (`pinNo`);

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`floorNo`) REFERENCES `floor` (`floorNo`);

--
-- Constraints for table `userappliances`
--
ALTER TABLE `userappliances`
ADD CONSTRAINT `fk_applaince` FOREIGN KEY (`applianceID`) REFERENCES `appliance` (`applianceID`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
