CREATE TABLE `tad_web_works` (
  `WorksID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT '檔案流水號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `WorkName` varchar(255) NOT NULL DEFAULT '' COMMENT '活動名稱',
  `WorkDesc` mediumtext NOT NULL COMMENT '活動說明',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '上傳者',
  `WorksDate` datetime NULL DEFAULT NULL COMMENT '日期',
  `WorksCount` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  `WorksKind` varchar(255) NOT NULL DEFAULT '' COMMENT '上傳方式',
  `WorksEnable` enum('1','0') NOT NULL DEFAULT '1' COMMENT '是否啟用',
  PRIMARY KEY (`WorksID`),
  KEY `CateID` (`CateID`),
  KEY `WebID` (`WebID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `tad_web_works_content` (
  `WorksID` mediumint unsigned NOT NULL COMMENT '作品主題流水號',
  `MemID` mediumint unsigned NOT NULL DEFAULT '0',
  `MemName` varchar(255) NOT NULL DEFAULT '' COMMENT '上傳者',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `WorkDesc` mediumtext NOT NULL COMMENT '作品說明',
  `UploadDate` datetime NULL DEFAULT NULL COMMENT '上傳日期',
  `WorkScore` varchar(255) NOT NULL DEFAULT '' COMMENT '分數',
  `WorkJudgment` mediumtext NOT NULL COMMENT '評語',
  `all_files_sn` varchar(255) NOT NULL DEFAULT '' COMMENT '檔案流水號',
  PRIMARY KEY (`WorksID`,`MemID`,`WebID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
