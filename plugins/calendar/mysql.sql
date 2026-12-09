CREATE TABLE `tad_web_calendar` (
  `CalendarID` int unsigned NOT NULL AUTO_INCREMENT COMMENT '行程編號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `CalendarName` varchar(255) NOT NULL DEFAULT '' COMMENT '行程名稱',
  `CalendarType` varchar(255) NOT NULL DEFAULT '' COMMENT '行程類型',
  `CalendarDesc` mediumtext NOT NULL COMMENT '行程說明',
  `CalendarDate` date NULL DEFAULT NULL COMMENT '行程日期',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '發布者',
  `CalendarCount` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  PRIMARY KEY (`CalendarID`),
  KEY `CateID` (`CateID`),
  KEY `WebID` (`WebID`),
  KEY `WebID_CalendarDate` (`WebID`,`CalendarDate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
