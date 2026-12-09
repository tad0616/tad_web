CREATE TABLE `tad_web_news` (
  `NewsID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT '編號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `NewsTitle` varchar(255) NOT NULL DEFAULT '' COMMENT '標題',
  `NewsContent` longtext NOT NULL COMMENT '內容',
  `NewsDate` datetime NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '發布日期',
  `toCal` datetime NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '加到行事曆',
  `NewsUrl` varchar(255) NOT NULL DEFAULT '' COMMENT '相關連結',
  `NewsCounter` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  `NewsEnable` enum('1','0') NOT NULL DEFAULT '1' COMMENT '狀態',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '發布者',
  PRIMARY KEY (`NewsID`),
  KEY `CateID` (`CateID`),
  KEY `WebID` (`WebID`),
  KEY `WebID_Enable_Date` (`WebID`,`NewsEnable`,`NewsDate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
