CREATE TABLE `tad_web_video` (
  `VideoID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT '影片編號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `VideoName` varchar(255) NOT NULL DEFAULT '' COMMENT '影片名稱',
  `VideoDesc` mediumtext NOT NULL COMMENT '影片說明',
  `VideoDate` date NULL DEFAULT NULL COMMENT '影片日期',
  `VideoPlace` varchar(255) NOT NULL DEFAULT '' COMMENT '影片地點',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '發布者',
  `VideoCount` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  `Youtube` varchar(255) NOT NULL DEFAULT '' COMMENT 'Youtube 位址',
  `VideoSort` smallint unsigned NOT NULL DEFAULT '0' COMMENT '影片排序',
  PRIMARY KEY (`VideoID`),
  KEY `CateID` (`CateID`),
  KEY `WebID` (`WebID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
