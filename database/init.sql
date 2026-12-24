USE iot_platform;

CREATE TABLE locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(300) NOT NULL,
    description LONGTEXT
);

CREATE TABLE devices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    serial_number VARCHAR(50) NOT NULL UNIQUE,
    status ENUM('online', 'offline', 'maintenance') NOT NULL,
    location_id INT NOT NULL,

    FOREIGN KEY (location_id)
        REFERENCES locations(id)
);

CREATE TABLE sensors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    type VARCHAR(50) NOT NULL,
    unit VARCHAR(10) NOT NULL,
    device_id INT NOT NULL,

    FOREIGN KEY (device_id)
        REFERENCES devices(id)
        ON DELETE CASCADE
);

CREATE TABLE measurements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    value FLOAT NOT NULL,
    measured_at DATETIME NOT NULL,
    sensor_id INT NOT NULL,

    FOREIGN KEY (sensor_id)
        REFERENCES sensors(id)
        ON DELETE CASCADE
);

CREATE TABLE device_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description MEDIUMTEXT
);

CREATE TABLE device_group_members (
    device_id INT,
    group_id INT,
    PRIMARY KEY (device_id, group_id),

    FOREIGN KEY (device_id)
        REFERENCES devices(id)
        ON DELETE CASCADE,

    FOREIGN KEY (group_id)
        REFERENCES device_groups(id)
        ON DELETE CASCADE
);

INSERT INTO locations (name,address,description) VALUES 
('Main Lab','12 rue victor hugo, paris','R&D'),
('North Wearehouse','45 avenue de la gare, lyon', 'Storage building'),
('Server Room', '8 boulevard pasteur, marseille', 'climate controlled room for servers');

INSERT INTO devices (name,serial_number,status,location_id) VALUES 
('Box A','SN001','online' , 1),
('Box B', 'SN002','offline', 1),
('Box C','SN003','online', 3),
('Box D','SN004','maintenance' , 2);

INSERT INTO sensors (name, type,unit,device_id) VALUES 
('temp sensor 1','temp','C',1) , 
('humi sensor', 'humi','%',1) , 
('temp sensor 2','temp','C',3) , 
('motion sensor','motion','bool',2), 
('pressure sensor','pressure','Pa',4),
('Light sensor','light','lx',2);

INSERT INTO measurements (value, measured_at, sensor_id) VALUES
(26.5,'2026-12-13 10:00:00', 1),
(27.2,'2026-12-13 10:05:00', 1),
(28.0,'2026-12-13 10:10:00', 1),
(65,  '2026-12-13 10:05:00', 2),
(62.5,'2026-12-13 10:10:00', 2),
(24.1,'2026-12-13 10:00:00', 3),
(1,'2026-12-13 10:07:00', 4),
(101325,'2026-12-13 10:00:00', 5);

INSERT INTO device_groups(name, description) VALUES (
    'Temperature monitoring',
    'Devices that measure temperature') ,
    ('Security monitoring','Motion and access devices'),
    ('Laboratory equipment','Devices located in the labs');

INSERT INTO device_group_members (device_id, group_id) VALUES
(1, 1),
(1, 3),
(3, 1),
(2, 2);