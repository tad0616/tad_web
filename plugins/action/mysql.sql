CREATE TABLE `tad_web_action` (
  `ActionID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT '活動編號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `ActionName` varchar(255) NOT NULL DEFAULT '' COMMENT '活動名稱',
  `ActionDesc` text NOT NULL COMMENT '活動說明',
  `ActionDate` date NOT NULL DEFAULT '0000-00-00' COMMENT '活動日期',
  `ActionPlace` varchar(255) NOT NULL DEFAULT '' COMMENT '活動地點',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '發布者',
  `ActionCount` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  `gphoto_link` varchar(1000) DEFAULT '' COMMENT 'Google Photo共享相簿',
  PRIMARY KEY (`ActionID`),
  KEY `CateID` (`CateID`),
  KEY `WebID` (`WebID`),
  KEY `WebID_ActionDate` (`WebID`,`ActionDate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


CREATE TABLE `tad_web_action_gphotos` (
  `ActionID` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '相簿編號',
  `image_id` varchar(80) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT '' COMMENT '相片ID',
  `image_width` smallint unsigned NOT NULL DEFAULT '0' COMMENT '相片寬度',
  `image_height` smallint unsigned NOT NULL DEFAULT '0' COMMENT '相片高度',
  `image_url` varchar(1000) NOT NULL DEFAULT '' COMMENT '相片網址',
  PRIMARY KEY (`image_id`,`ActionID`),
  KEY `ActionID` (`ActionID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
