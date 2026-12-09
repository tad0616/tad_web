CREATE TABLE `tad_web_homework` (
  `HomeworkID` int unsigned NOT NULL AUTO_INCREMENT COMMENT '編號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `HomeworkTitle` varchar(255) NOT NULL DEFAULT '' COMMENT '標題',
  `HomeworkContent` mediumtext NOT NULL COMMENT '內容',
  `HomeworkDate` datetime NULL DEFAULT NULL COMMENT '發布日期',
  `toCal` date NULL DEFAULT NULL COMMENT '加到行事曆',
  `HomeworkCounter` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '發布者',
  `HomeworkPostDate` datetime NULL DEFAULT NULL COMMENT '顯示日期',
  PRIMARY KEY (`HomeworkID`),
  KEY `WebID` (`WebID`),
  KEY `CateID` (`CateID`),
  KEY `WebID_PostDate` (`WebID`,`HomeworkPostDate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `tad_web_homework_content` (
  `HomeworkID` int unsigned NOT NULL COMMENT '編號',
  `HomeworkCol` varchar(100) NOT NULL DEFAULT '' COMMENT '欄位',
  `Content` mediumtext NOT NULL COMMENT '內容',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  PRIMARY KEY (`HomeworkID`,`HomeworkCol`),
  KEY `WebID` (`WebID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
