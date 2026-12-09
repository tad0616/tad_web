CREATE TABLE `tad_web_schedule` (
  `ScheduleID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT '課表編號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `ScheduleName` varchar(255) NOT NULL DEFAULT '' COMMENT '課表名稱',
  `ScheduleDisplay` enum('0','1') NOT NULL DEFAULT '0' COMMENT '預設課表',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '發布者',
  `ScheduleCount` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  `ScheduleTime` datetime NULL DEFAULT NULL COMMENT '發布日期',
  PRIMARY KEY (`ScheduleID`),
  KEY `CateID` (`CateID`),
  KEY `WebID` (`WebID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `tad_web_schedule_data` (
  `ScheduleID` mediumint unsigned NOT NULL COMMENT '課表編號',
  `SDWeek` tinyint unsigned NOT NULL DEFAULT '0' COMMENT '星期幾',
  `SDSort` tinyint unsigned NOT NULL DEFAULT '0' COMMENT '第幾節',
  `Subject` varchar(255) NOT NULL DEFAULT '' COMMENT '科目',
  `Teacher` varchar(255) NOT NULL DEFAULT '' COMMENT '教師',
  `Link` varchar(1000) NOT NULL,
  `color` varchar(255) NOT NULL DEFAULT '' COMMENT '文字顏色',
  `bg_color` varchar(255) NOT NULL DEFAULT '' COMMENT '背景顏色',
  PRIMARY KEY (`ScheduleID`,`SDWeek`,`SDSort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
