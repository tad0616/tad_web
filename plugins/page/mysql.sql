CREATE TABLE `tad_web_page` (
  `PageID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT '文章編號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `PageTitle` varchar(255) NOT NULL DEFAULT '' COMMENT '文章標題',
  `PageContent` longtext NOT NULL COMMENT '文章內容',
  `PageDate` datetime NULL DEFAULT NULL COMMENT '發布日期',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '發布者',
  `PageCount` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  `PageSort` smallint NOT NULL DEFAULT '0' COMMENT '排序',
  `PageCSS` mediumtext NOT NULL,
  PRIMARY KEY (`PageID`),
  KEY `CateID` (`CateID`),
  KEY `WebID` (`WebID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
