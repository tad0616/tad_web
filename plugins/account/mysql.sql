CREATE TABLE `tad_web_account` (
  `AccountID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT '帳目編號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '帳簿編號',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `AccountTitle` varchar(255) NOT NULL DEFAULT '' COMMENT '帳目名稱',
  `AccountDesc` mediumtext NOT NULL COMMENT '帳目備註',
  `AccountDate` date NULL DEFAULT NULL COMMENT '帳目日期',
  `AccountIncome` mediumint NOT NULL DEFAULT '0' COMMENT '收入',
  `AccountOutgoings` mediumint NOT NULL DEFAULT '0' COMMENT '支出',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '紀錄者',
  `AccountCount` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  PRIMARY KEY (`AccountID`),
  KEY `CateID` (`CateID`),
  KEY `WebID` (`WebID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
