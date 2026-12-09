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
  `AboutMem` text NOT NULL COMMENT '介紹',
  PRIMARY KEY (`MemID`,`CateID`),
  KEY `WebID` (`WebID`),
  KEY `CateID` (`CateID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


CREATE TABLE `tad_web_mems` (
  `MemID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'MemID',
  `MemName` varchar(255) NOT NULL DEFAULT '' COMMENT '學生姓名',
  `MemNickName` varchar(255) NOT NULL DEFAULT '' COMMENT '學生暱稱',
  `MemSex` enum('1','0') NOT NULL DEFAULT '1' COMMENT '性別',
  `MemUnicode` varchar(255) NOT NULL DEFAULT '' COMMENT '學號',
  `MemBirthday` date NOT NULL DEFAULT '0000-00-00' COMMENT '生日',
  `MemExpertises` varchar(255) NOT NULL DEFAULT '' COMMENT '專長',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT 'uid',
  `MemUname` varchar(255) NOT NULL DEFAULT '' COMMENT '帳號',
  `MemPasswd` varchar(255) NOT NULL DEFAULT '' COMMENT '密碼',
  PRIMARY KEY (`MemID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


CREATE TABLE `tad_web_mem_parents` (
  `ParentID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'ParentID',
  `MemID` mediumint unsigned NOT NULL COMMENT 'MemID',
  `Reationship` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '' COMMENT '關係',
  `ParentEmail` varchar(80) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '' COMMENT 'Email',
  `ParentPasswd` varchar(255) NOT NULL DEFAULT '' COMMENT '密碼',
  `ParentEnable` enum('1','0') NOT NULL DEFAULT '1' COMMENT '啟用狀態',
  `code` varchar(255) NOT NULL DEFAULT '' COMMENT '啟用碼',
  PRIMARY KEY (`ParentID`),
  UNIQUE KEY `MemID_ParentEmail` (`MemID`,`ParentEmail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
