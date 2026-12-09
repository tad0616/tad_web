CREATE TABLE `tad_web_files` (
  `fsn` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT '檔案流水號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '上傳者',
  `file_date` datetime NULL DEFAULT NULL COMMENT '日期',
  `file_description` varchar(255) NOT NULL DEFAULT '' COMMENT '檔案說明或檔名',
  `file_link` varchar(255) NOT NULL DEFAULT '' COMMENT '檔案連結',
  PRIMARY KEY (`fsn`),
  KEY `CateID` (`CateID`),
  KEY `WebID` (`WebID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
