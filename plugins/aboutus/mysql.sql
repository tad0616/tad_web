CREATE TABLE `tad_web_link_mems` (
  `MemID` mediumint unsigned NOT NULL COMMENT 'MemID',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `MemNum` tinyint unsigned NOT NULL DEFAULT '0' COMMENT '座號',
  `MemSort` smallint unsigned NOT NULL DEFAULT '0' COMMENT '排序',
  `MemEnable` enum('1','0') NOT NULL DEFAULT '1' COMMENT '狀態',
  `top` smallint NOT NULL DEFAULT '0',
  `left` smallint NOT NULL DEFAULT '0',
  `MemClassOrgan` varchar(255) NOT NULL DEFAULT '' COMMENT '職稱',
  `AboutMem` mediumtext NOT NULL COMMENT '介紹',
  PRIMARY KEY (`MemID`,`CateID`),
  KEY `WebID` (`WebID`),
  KEY `CateID` (`CateID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `tad_web_mems` (
  `MemID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'MemID',
  `MemName` varchar(255) NOT NULL DEFAULT '' COMMENT '學生姓名',
  `MemNickName` varchar(255) NOT NULL DEFAULT '' COMMENT '學生暱稱',
  `MemSex` enum('1','0') NOT NULL DEFAULT '1' COMMENT '性別',
  `MemUnicode` varchar(255) NOT NULL DEFAULT '' COMMENT '學號',
  `MemBirthday` date NULL DEFAULT NULL COMMENT '生日',
  `MemExpertises` varchar(255) NOT NULL DEFAULT '' COMMENT '專長',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT 'uid',
  `MemUname` varchar(255) NOT NULL DEFAULT '' COMMENT '帳號',
  `MemPasswd` varchar(255) NOT NULL DEFAULT '' COMMENT '密碼',
  PRIMARY KEY (`MemID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `tad_web_mem_parents` (
  `ParentID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'ParentID',
  `MemID` mediumint unsigned NOT NULL COMMENT 'MemID',
  `Reationship` varchar(50) NOT NULL DEFAULT '' COMMENT '關係',
  `ParentEmail` varchar(80) NOT NULL DEFAULT '' COMMENT 'Email',
  `ParentPasswd` varchar(255) NOT NULL DEFAULT '' COMMENT '密碼',
  `ParentEnable` enum('1','0') NOT NULL DEFAULT '1' COMMENT '啟用狀態',
  `code` varchar(255) NOT NULL DEFAULT '' COMMENT '啟用碼',
  `ResetCode` varchar(64) NOT NULL DEFAULT '' COMMENT '忘記密碼確認碼雜湊',
  `ResetPasswd` varchar(255) NOT NULL DEFAULT '' COMMENT '待確認的新密碼雜湊',
  `ResetTime` datetime NULL DEFAULT NULL COMMENT '忘記密碼申請時間',
  PRIMARY KEY (`ParentID`),
  UNIQUE KEY `MemID_ParentEmail` (`MemID`,`ParentEmail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
