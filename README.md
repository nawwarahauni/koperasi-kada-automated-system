# Koperasi KADA Automated System

A multi-semester academic project focused on designing and developing a web-based system to digitalize and streamline cooperative operations for Koperasi KADA.

**Coursework :** System Analysis and Design, Software Engineering, Database, and System Development Technology

## Project Overview

**Organization :** Koperasi Lembaga Kemajuan Pertanian Kemubu (KADA) <br/>
**Industry :** Cooperative & Financial Management

## Problem Statement

KADA Corporation currently manages membership application, loan applications, approvals, and loan statements manually. This process is:

- Time-consuming and prone to errors  
- Limited in handling large volumes of applications  
- Dependent on manual communication and calculations  
- Vulnerable to data loss from paper-based records

An automated system is needed to improve efficiency, accuracy, and member satisfaction.

## Project Objectives

- Transform manual cooperative operations into a web-based system
- Improve transaction and financial management tracking
- Provide centralized member data management
- Automate reporting and administrative processes

## Use Case Diagram

The system consists of 7 main modules:

<div align="center">
  <img src="./docs/usecase-diagram.png" width="600"/>
</div>

## Tech Stack

- Frontend: HTML, CSS, JavaScript  
- Backend: PHP  
- Database: MySQL (XAMPP Environment)

## Key Features

- User Authentication & Role-Based Access Control  
- Membership Application & Loan Application
- Application Status Tracking   
- Automated Financial Calculations
- Statement & Status Email Notification
- Reporting & Dashboard

## Local Setup
1. Install [XAMPP](https://www.apachefriends.org/)
2. Start **Apache** and **MySQL** from the XAMPP Control Panel
3. Extract the project zip into `C:\xampp\htdocs\`
4. Open phpMyAdmin (`http://localhost/phpmyadmin`)
5. Create a database named `db_kada`
6. Import the `db_kada.sql` file from the project folder
7. Rename `config.example.php` to `config.php`
8. Fill in your credentials for the email configuration into `config.php`
9. Navigate to `http://localhost/wbl-kada/`

## Project Management & Workflow

Project progress and task management were recorded using GitHub Project Kanban Board:

Semester 2
- [**Group 1 SAD Project Board**](https://github.com/users/AlifFathi/projects/8)
  
Semester 3
- [**Group 6 Project Board** ](https://github.com/users/lixinneo04/projects/16)

## Documentation

All detailed documentation is compiled into structured PDF files included in this repository.

Documentation includes:

Semester 2
- [System Analysis & Design (SAD)](./docs/SAD.pdf)
  
Semester 3
- [System Proposal](./docs/Proposal.pdf)
- [Software Requirement Specification (SRS)](./docs/SRS.pdf)
- [Software Requirement Specification (Agile Version)](./docs/SRS-Agile.pdf)   
- [Software Design Document (SDD)](./docs/SDD.pdf)  
- [System Testing Document (STD)](./docs/STD.pdf)  
- [Conceptual Database Design](./docs/CDD.pdf)
- [Logical Database Design](./docs/LDD.pdf)  
- [System Development Technology Documentation](./docs/SDT.pdf)
- [User Manual](https://docs.google.com/document/d/1Yb0SaKP-mDoNJFxK3126jTCohpcI-p7MQaZOkQqCqh4/edit?usp=sharing)) 

## Expected Impact

- **Increased Efficiency** – Accelerated processing of applications and transactions.  
- **Greater Data Reliability** – Minimized human errors and data redundancy. 
- **Better Staff Management** – Centralized database for koperasi's member management. 
- **Enhanced Reporting** – Business insights & real-time monitoring

## Future Improvements

- Integration with online payment gateway  
- Advanced financial analytics dashboard  
- Mobile-responsive UI enhancement  

## Contributions

This project was developed collaboratively by **Synapse**.

| Member  | Modules / Use Cases | Description |
|---------|-------------------|------------|
| **Auni** | Statement Report & Financial Tracking Module (UC07, UC08, UC09) | Developed transaction management, statement generation, reporting, and email notifications. |
| **Farra** | Loan Application & Membership Termination Module (UC04, UC05, UC10) | Developed loan application submission, automated loan/dividend calculations, and membership termination module. |
| **Safiya** | Membership Application Module (UC01, UC02) | Implemented login, membership form submission, and form review functionality. |
| **Dayang** | Approval Module (UC03, UC06, UC11) | Handled membership and loan approval workflows, and membership termination approvals. |
