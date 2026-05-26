	CREATE DATABASE DB_assignment;
    USE DB_assignment;
    
    CREATE TABLE BOOK (
    BookID INT PRIMARY KEY,
    Title VARCHAR(100) NOT NULL,
    Genre VARCHAR(50),
    Publisher VARCHAR(100)
);
SELECT * FROM BOOK;

CREATE TABLE MEMBER (
    MemberID INT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE,
    Phone VARCHAR(20),
    Address VARCHAR(255)
);

CREATE TABLE STAFF (
    StaffID INT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Role VARCHAR(50)
);

CREATE TABLE LOAN (
    LoanID INT PRIMARY KEY,
    IssueDate DATE NOT NULL,
    DueDate DATE NOT NULL,
    BookID INT,
    MemberID INT,
    StaffID INT,
    FOREIGN KEY (BookID)
        REFERENCES BOOK(BookID),

    FOREIGN KEY (MemberID)
        REFERENCES MEMBER(MemberID),
    FOREIGN KEY (StaffID)
        REFERENCES STAFF(StaffID)
);

CREATE TABLE RESERVATION (
    ReservationID INT PRIMARY KEY,
    ReservationDate DATE NOT NULL,
    Status VARCHAR(30),
    BookID INT,
    MemberID INT,
    StaffID INT,
    FOREIGN KEY (BookID)
        REFERENCES BOOK(BookID),
    FOREIGN KEY (MemberID)
        REFERENCES MEMBER(MemberID),
    FOREIGN KEY (StaffID)
        REFERENCES STAFF(StaffID)
);

SELECT * FROM BOOK;
SELECT * FROM MEMBER;
SELECT * FROM STAFF;
SELECT * FROM LOAN;
SELECT * FROM RESERVATION;

INSERT INTO LOAN
VALUES
(1, '2026-05-01', '2026-05-10', 1, 1, 1),
(2, '2026-05-03', '2026-05-12', 2, 2, 2),
(3, '2026-05-05', '2026-05-15', 3, 1, 1),
(4, '2026-05-06', '2026-05-16', 4, 3, 3),
(5, '2026-05-08', '2026-05-18', 5, 4, 2),
(6, '2026-05-09', '2026-05-19', 6, 5, 1),
(7, '2026-05-10', '2026-05-20', 2, 6, 3),
(8, '2026-05-11', '2026-05-21', 7, 2, 2);

INSERT INTO BOOK
VALUES
(1, 'Crime and Punishment', 'Philosophical Fiction', 'The Russian Messenger'),
(2, 'The Brothers Karamazov', 'Philosophical Fiction', 'The Russian Messenger'),
(3, 'Notes from Underground', 'Existential Fiction', 'Epoch'),
(4, 'Thus Spoke Zarathustra', 'Philosophy', 'Ernst Schmeitzner'),
(5, 'Beyond Good and Evil', 'Philosophy', 'C. G. Naumann'),
(6, 'The Gay Science', 'Philosophy', 'E. W. Fritzsch'),
(7, 'Atomic Habits', 'Self Help', 'Penguin');

INSERT INTO MEMBER
VALUES
(1, 'Ali Khan', 'ali@gmail.com', '03123456789', 'Karachi'),
(2, 'Sara Ahmed', 'sara@gmail.com', '03001112222', 'Lahore'),
(3, 'Ahmed Raza', 'ahmed@gmail.com', '03335557777', 'Islamabad'),
(4, 'Fatima Noor', 'fatima@gmail.com', '03219998888', 'Karachi'),
(5, 'Usman Tariq', 'usman@gmail.com', '03445556666', 'Hyderabad'),
(6, 'Hina Ali', 'hina@gmail.com', '03112223333', 'Multan');

INSERT INTO RESERVATION
VALUES
(1, '2026-05-02', 'Pending', 3, 2, 1),
(2, '2026-05-04', 'Approved', 5, 1, 2),
(3, '2026-05-05', 'Pending', 1, 4, 1),
(4, '2026-05-06', 'Cancelled', 7, 3, 3),
(5, '2026-05-07', 'Approved', 2, 5, 2),
(6, '2026-05-08', 'Pending', 4, 6, 1);

INSERT INTO STAFF
VALUES
(1, 'Bilal', 'Librarian'),
(2, 'Ayesha', 'Assistant Librarian'),
(3, 'Kamran', 'Manager');

INSERT INTO STAFF
VALUES
(4, 'Saad', 'Archivist'),
(5, 'Nimra', 'Catalog Manager'),
(6, 'Farhan', 'Technical Assistant'),
(7, 'Rabia', 'Circulation Manager'),
(8, 'Daniyal', 'Library Supervisor');