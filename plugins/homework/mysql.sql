CREATE TABLE `tad_web_homework` (
  `HomeworkID` int unsigned NOT NULL AUTO_INCREMENT COMMENT '編號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `HomeworkTitle` varchar(255) NOT NULL DEFAULT '' COMMENT '標題',
  `HomeworkContent` text NOT NULL COMMENT '內容',
  `HomeworkDate` datetime NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '發布日期',
  `toCal` date NOT NULL DEFAULT '0000-00-00' COMMENT '加到行事曆',
  `HomeworkCounter` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '發布者',
  `HomeworkPostDate` datetime NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '顯示日期',
  PRIMARY KEY (`HomeworkID`),
  KEY `WebID` (`WebID`),
  KEY `CateID` (`CateID`),
  KEY `WebID_PostDate` (`WebID`,`HomeworkPostDate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


CREATE TABLE `tad_web_homework_content` (
  `HomeworkID` int unsigned NOT NULL COMMENT '編號',
  `HomeworkCol` varchar(100) NOT NULL DEFAULT '' COMMENT '欄位',
  `Content` text NOT NULL COMMENT '內容',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  PRIMARY KEY (`HomeworkID`,`HomeworkCol`),
  KEY `WebID` (`WebID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
