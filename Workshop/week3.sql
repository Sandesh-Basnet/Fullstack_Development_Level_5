CREATE TABLE CourseLevel_gyan_bahadur (
    LevelID INT AUTO_INCREMENT PRIMARY KEY,
    LevelName VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE Course_gyan_bahadur (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(100) NOT NULL,
    Description VARCHAR(255) NOT NULL,
    Image VARCHAR(255),
    AltText VARCHAR(255),
    LengthWeeks INT NOT NULL,
    LevelID INT NOT NULL,
    FOREIGN KEY (LevelID) REFERENCES CourseLevel_gyan_bahadur(LevelID)
) ENGINE=InnoDB;

CREATE TABLE Resource_gyan_bahadur (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    ResourceTitle VARCHAR(100) NOT NULL,
    ResourceType VARCHAR(30) NOT NULL,
    CourseID INT NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES Course_gyan_bahadur(CourseID)
) ENGINE=InnoDB;

INSERT INTO CourseLevel_gyan_bahadur (LevelID, LevelName) VALUES
(1, 'Beginner'),
(2, 'Intermediate'),
(3, 'Advanced');

INSERT INTO Course_gyan_bahadur (CourseID, Title, Description, Image, AltText, LengthWeeks, LevelID) VALUES
(1, 'Networking Basics', 'Master TCP/IP subnetting, ports, and protocols.', 'assets/images/card-networking.png', 'Network patch panel and connected ethernet cables', 4, 1),
(2, 'Linux Essentials', 'Core terminal commands, permissions, and shell scripting.', 'assets/images/card-linux.png', 'Linux terminal window running system monitoring commands on laptop', 3, 1),
(3, 'Web Security', 'OWASP Top 10 vulnerabilities and manual testing.', 'assets/images/card-web-security.png', 'Web developer inspecting application source code on monitor', 5, 2),
(4, 'Cryptography', 'Ciphers, hashing standards, and public-key algorithms.', 'assets/images/card-cryptography.png', 'Hexadecimal code and cryptographic hashing matrix on dark monitor', 4, 2),
(5, 'Reverse Engineering', 'Decompilation, assembly basics, and binary disassembly.', 'assets/images/card-reverse-engineering.png', 'Disassembled assembly code and binary interface in debugger', 6, 3),
(6, 'Privilege Escalation', 'Kernel exploits, sudo misconfigurations, and SUID vectors.', 'assets/images/card-privilege-escalation.png', 'Heavy metal padlock on glowing backlit computer keyboard', 5, 3);

INSERT INTO Resource_gyan_bahadur (ResourceID, ResourceTitle, ResourceType, CourseID) VALUES
(1, 'Subnetting Guide', 'Document', 1),
(2, 'Ports and Protocols Video', 'Video', 1),
(3, 'Linux Command Cheat Sheet', 'Document', 2),
(4, 'File Permissions Lab', 'Lab', 2),
(5, 'Shell Scripting Tutorial', 'Video', 2),
(6, 'OWASP Top 10 Overview', 'Document', 3),
(7, 'Manual Testing Lab', 'Lab', 3),
(8, 'Hashing Explained', 'Video', 4),
(9, 'Assembly Basics Notes', 'Document', 5);

SELECT c.Title AS CourseName, l.LevelName, r.ResourceTitle, r.ResourceType
FROM Course_gyan_bahadur c
INNER JOIN CourseLevel_gyan_bahadur l ON c.LevelID = l.LevelID
INNER JOIN Resource_gyan_bahadur r ON c.CourseID = r.CourseID
ORDER BY c.CourseID, r.ResourceID;

SELECT c.Title AS CourseName, r.ResourceTitle, r.ResourceType
FROM Course_gyan_bahadur c
LEFT JOIN Resource_gyan_bahadur r ON c.CourseID = r.CourseID
ORDER BY c.CourseID, r.ResourceID;

CREATE VIEW course_resources_gyan_bahadur AS
SELECT c.Title AS CourseName, l.LevelName, r.ResourceTitle, r.ResourceType
FROM Course_gyan_bahadur c
INNER JOIN CourseLevel_gyan_bahadur l ON c.LevelID = l.LevelID
INNER JOIN Resource_gyan_bahadur r ON c.CourseID = r.CourseID;

SELECT * FROM course_resources_gyan_bahadur;

SELECT c.Title AS CourseName, COUNT(r.ResourceID) AS ResourceCount
FROM Course_gyan_bahadur c
LEFT JOIN Resource_gyan_bahadur r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.Title
ORDER BY c.CourseID;

WITH ResourceCounts AS (
    SELECT c.CourseID, c.Title, COUNT(r.ResourceID) AS ResourceCount
    FROM Course_gyan_bahadur c
    LEFT JOIN Resource_gyan_bahadur r ON c.CourseID = r.CourseID
    GROUP BY c.CourseID, c.Title
)
SELECT Title AS CourseName, ResourceCount
FROM ResourceCounts
WHERE ResourceCount > (SELECT AVG(ResourceCount) FROM ResourceCounts)
ORDER BY ResourceCount DESC, CourseName;

SHOW FULL TABLES LIKE '%gyan\_bahadur';