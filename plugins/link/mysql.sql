CREATE TABLE `tad_web_link` (
  `LinkID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT '編號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `LinkTitle` varchar(255) NOT NULL DEFAULT '' COMMENT '網站名稱',
  `LinkDesc` mediumtext NOT NULL COMMENT '說明',
  `LinkUrl` varchar(255) NOT NULL DEFAULT '' COMMENT '網站連結',
  `LinkCounter` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  `LinkSort` tinyint unsigned NOT NULL DEFAULT '0' COMMENT '排序',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '發布者',
  PRIMARY KEY (`LinkID`),
  KEY `CateID` (`CateID`),
  KEY `WebID` (`WebID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
