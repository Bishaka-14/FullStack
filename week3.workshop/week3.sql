-- Week 3 Workshop
-- Student Learning Resource Platform

-- TASK 3: CREATE TABLES

CREATE TABLE Courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseName VARCHAR(100) NOT NULL,
    Description TEXT,
    CourseLevel VARCHAR(30) NOT NULL,
    DurationWeeks INT NOT NULL
);

CREATE TABLE Multimedia (
    MultimediaID INT AUTO_INCREMENT PRIMARY KEY,
    CourseID INT NOT NULL,
    Title VARCHAR(100) NOT NULL,
    MediaType VARCHAR(20) NOT NULL,
    FilePath VARCHAR(255) NOT NULL,
    Description TEXT,
    FOREIGN KEY (CourseID) REFERENCES Courses(CourseID)
);

CREATE TABLE StudyTips (
    TipID INT AUTO_INCREMENT PRIMARY KEY,
    TipTitle VARCHAR(100) NOT NULL,
    TipContent TEXT NOT NULL
);

CREATE TABLE Announcements (
    AnnouncementID INT AUTO_INCREMENT PRIMARY KEY,
    AnnouncementTitle VARCHAR(150) NOT NULL,
    AnnouncementContent TEXT NOT NULL,
    PostedDate DATE NOT NULL
);

-- TASK 4: INSERT SAMPLE DATA

INSERT INTO Courses
(CourseName, Description, CourseLevel, DurationWeeks)
VALUES
('Web Development',
 'Learn HTML and CSS to create your own websites.',
 'Beginner', 6),

('Python Programming',
 'Understand programming and write simple Python programs.',
 'Beginner', 5),

('Database Management',
 'Learn how to store and manage information in databases.',
 'Intermediate', 4),

('Computer Networking',
 'Learn about computer networks and internet connections.',
 'Intermediate', 4);

-- TASK 4: INSERT MULTIMEDIA DATA

INSERT INTO Multimedia
(CourseID, Title, MediaType, FilePath, Description)
VALUES
(1, 'HTML Learning Video', 'Video', 'lesson.mp4',
 'Introduction to HTML and web development'),

(1, 'CSS Learning Audio', 'Audio', 'podcast.mp3',
 'Audio learning material for CSS'),

(2, 'Python Introduction Video', 'Video', 'python.mp4',
 'Introduction to Python programming'),

(3, 'Database Learning Video', 'Video', 'database.mp4',
 'Introduction to database management'),

(4, 'Networking Tutorial', 'Video', 'networking.mp4',
 'Introduction to computer networking');

-- TASK 4: INSERT STUDY TIPS DATA

INSERT INTO StudyTips
(TipTitle, TipContent)
VALUES
('Create a Study Schedule',
 'Plan your study time and follow a regular timetable.'),

('Take Regular Breaks',
 'Take short breaks between study sessions to stay focused.'),

('Practise Regularly',
 'Practise coding and review your learning materials regularly.');

-- TASK 4: INSERT ANNOUNCEMENTS DATA

INSERT INTO Announcements
(AnnouncementTitle, AnnouncementContent, PostedDate)
VALUES
('New Web Development Course',
 'A new Web Development course is available.',
 '2026-12-08'),

('Python Learning Resources',
 'Python learning resources are now available.',
 '2026-12-08'),

('Database Management',
 'Database study materials are available.',
 '2026-12-08'),

('Weekly Study Tasks',
 'Remember to check your weekly study tasks.',
 '2026-12-08');

-- TASK 5: INNER JOIN

SELECT
    Courses.CourseName,
    Multimedia.Title,
    Multimedia.MediaType
FROM Courses
INNER JOIN Multimedia
ON Courses.CourseID = Multimedia.CourseID;

-- TASK 5: LEFT JOIN

SELECT
    Courses.CourseName,
    Multimedia.Title,
    Multimedia.MediaType
FROM Courses
LEFT JOIN Multimedia
ON Courses.CourseID = Multimedia.CourseID;

-- TASK 6: CREATE VIEW

CREATE VIEW CourseMultimedia AS
SELECT
    Courses.CourseName,
    Multimedia.Title,
    Multimedia.MediaType
FROM Courses
INNER JOIN Multimedia
ON Courses.CourseID = Multimedia.CourseID;

-- TASK 6: DISPLAY VIEW

SELECT * FROM CourseMultimedia;

-- TASK 7: GROUP BY AND COUNT

SELECT
    Courses.CourseName,
    COUNT(Multimedia.MultimediaID) AS TotalMedia
FROM Courses
LEFT JOIN Multimedia
ON Courses.CourseID = Multimedia.CourseID
GROUP BY Courses.CourseID, Courses.CourseName;

-- TASK 8: COMMON TABLE EXPRESSION (CTE)

WITH MediaCounts AS (
    SELECT
        CourseID,
        COUNT(*) AS TotalMedia
    FROM Multimedia
    GROUP BY CourseID
)
SELECT
    Courses.CourseName,
    COALESCE(MediaCounts.TotalMedia, 0) AS TotalMedia
FROM Courses
LEFT JOIN MediaCounts
ON Courses.CourseID = MediaCounts.CourseID;
