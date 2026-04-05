--
-- Schema changes for 23.04 to 25.01
--

-- fac_MediaConnectors
DROP TABLE IF EXISTS fac_MediaConnectors;
CREATE TABLE fac_MediaConnectors (
  ConnectorID int(11) NOT NULL AUTO_INCREMENT,
  ConnectorType varchar(40) NOT NULL,
  PRIMARY KEY (ConnectorID),
  UNIQUE KEY connectortype (ConnectorType)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO fac_MediaConnectors SET ConnectorType='CAT5e';
INSERT INTO fac_MediaConnectors SET ConnectorType='CAT6';

-- fac_MediaProtocols
DROP TABLE IF EXISTS fac_MediaProtocols;
CREATE TABLE fac_MediaProtocols (
  ProtocolID int(11) NOT NULL AUTO_INCREMENT,
  ProtocolName varchar(40) NOT NULL,
  PRIMARY KEY (ProtocolID),
  UNIQUE KEY protocolname (ProtocolName)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO fac_MediaProtocols SET ProtocolName='Ethernet';

-- fac_MediaDataRates
DROP TABLE IF EXISTS fac_MediaDataRates;
CREATE TABLE fac_MediaDataRates (
  RateID int(11) NOT NULL AUTO_INCREMENT,
  RateText varchar(40) NOT NULL,
  PRIMARY KEY (RateID),
  UNIQUE KEY ratetext (RateText)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO fac_MediaDataRates SET RateText='100M';
INSERT INTO fac_MediaDataRates SET RateText='1G';

-- Ports
ALTER TABLE fac_Ports ADD COLUMN ConnectorID int(11) NOT NULL DEFAULT 0 AFTER Label;
ALTER TABLE fac_Ports ADD COLUMN ProtocolID int(11) NOT NULL DEFAULT 0 AFTER ConnectorID;
ALTER TABLE fac_Ports ADD COLUMN RateID int(11) NOT NULL DEFAULT 0 AFTER ProtocolID;

-- fac_PowerConnectors
DROP TABLE IF EXISTS fac_PowerConnectors;
CREATE TABLE fac_PowerConnectors (
  ConnectorID int(11) NOT NULL AUTO_INCREMENT,
  ConnectorName varchar(40) NOT NULL,
  PRIMARY KEY (ConnectorID),
  UNIQUE KEY ConnectorName (ConnectorName)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO fac_PowerConnectors SET ConnectorName='C13';
INSERT INTO fac_PowerConnectors SET ConnectorName='C19';

-- fac_PowerPhases
DROP TABLE IF EXISTS fac_PowerPhases;
CREATE TABLE fac_PowerPhases (
  PhaseID int(11) NOT NULL AUTO_INCREMENT,
  PhaseName varchar(40) NOT NULL,
  PRIMARY KEY (PhaseID),
  UNIQUE KEY PhaseName (PhaseName)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO fac_PowerPhases SET PhaseName='A';
INSERT INTO fac_PowerPhases SET PhaseName='B';
INSERT INTO fac_PowerPhases SET PhaseName='C';

-- fac_PowerVoltages
DROP TABLE IF EXISTS fac_PowerVoltages;
CREATE TABLE fac_PowerVoltages (
  VoltageID int(11) NOT NULL AUTO_INCREMENT,
  VoltageName varchar(40) NOT NULL,
  PRIMARY KEY (VoltageID),
  UNIQUE KEY VoltageName (VoltageName)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO fac_PowerVoltages SET VoltageName='120AC';
INSERT INTO fac_PowerVoltages SET VoltageName='208AC';
INSERT INTO fac_PowerVoltages SET VoltageName='240AC';
INSERT INTO fac_PowerVoltages SET VoltageName='277AC';
INSERT INTO fac_PowerVoltages SET VoltageName='48DC';

-- Power Ports
ALTER TABLE fac_PowerPorts ADD COLUMN ConnectorID int(11) DEFAULT NULL AFTER Label;
ALTER TABLE fac_PowerPorts ADD COLUMN PhaseID int(11) DEFAULT NULL AFTER ConnectorID;
ALTER TABLE fac_PowerPorts ADD COLUMN VoltageID int(11) DEFAULT NULL AFTER PhaseID;

-- Template Ports
ALTER TABLE fac_TemplatePorts ADD COLUMN ConnectorID int(11) NOT NULL DEFAULT 0 AFTER Label;
ALTER TABLE fac_TemplatePorts ADD COLUMN ProtocolID int(11) NOT NULL DEFAULT 0 AFTER ConnectorID;
ALTER TABLE fac_TemplatePorts ADD COLUMN RateID int(11) NOT NULL DEFAULT 0 AFTER ProtocolID;

-- Template Power Ports
ALTER TABLE fac_TemplatePowerPorts ADD COLUMN ConnectorID int(11) DEFAULT NULL AFTER Label;
ALTER TABLE fac_TemplatePowerPorts ADD COLUMN PhaseID int(11) DEFAULT NULL AFTER ConnectorID;
ALTER TABLE fac_TemplatePowerPorts ADD COLUMN VoltageID int(11) DEFAULT NULL AFTER PhaseID;

-- Update version
UPDATE fac_Config SET Value="25.01" WHERE Parameter="Version";