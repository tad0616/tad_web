CREATE TABLE `tad_web_account` (
  `AccountID` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT '帳目編號',
  `CateID` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '帳簿編號',
  `WebID` smallint unsigned NOT NULL DEFAULT '0' COMMENT '所屬班級',
  `AccountTitle` varchar(255) CHARACTER SET utf8mb3 NOT NULL DEFAULT '' COMMENT '帳目名稱',
  `AccountDesc` text CHARACTER SET utf8mb3 NOT NULL COMMENT '帳目備註',
  `AccountDate` date NOT NULL DEFAULT '0000-00-00' COMMENT '帳目日期',
  `AccountIncome` mediumint NOT NULL DEFAULT '0' COMMENT '收入',
  `AccountOutgoings` mediumint NOT NULL DEFAULT '0' COMMENT '支出',
  `uid` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '紀錄者',
  `AccountCount` smallint unsigned NOT NULL DEFAULT '0' COMMENT '人氣',
  PRIMARY KEY (`AccountID`),
  KEY `CateID` (`CateID`),
  KEY `WebID` (`WebID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
