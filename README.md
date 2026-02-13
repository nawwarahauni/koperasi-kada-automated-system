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

![Use Case Diagram](./images/usecase-diagram.png)

## System Architecture

The system follows a layered architecture with separation between presentation layer, business logic, and database layer.

![System Architecture](./images/system-architecture.png)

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

## Documentation

Project progress and task management were handled using GitHub Project Kanban Board: [**Group 6 Project Board** ](https://github.com/users/lixinneo04/projects/16)

All detailed documentation is compiled into structured PDF files included in this repository.

Documentation includes:

- [System Proposal](./docs/Proposal.pdf)
- [System Analysis & Design (SAD)](./docs/SAD.pdf)  
- [Software Requirement Specification (SRS)](./docs/SRS.pdf)  
- [Software Design Document (SDD)](./docs/SDD.pdf)  
- [System Testing Document (STD)](./docs/STD.pdf)  
- [Conceptual Database Design](./docs/CDD.pdf)
- [Logical Database Design](./docs/LDD.pdf)  
- [System Development Technology Documentation](./docs/SDT.pdf)  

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
| **Safiya** | Membership Application Module (UC01, UC02) | Implemented login, membership form submission, and form review functionality. |
| **Dayang** | Approval Module (UC03, UC06, UC11) | Handled membership and loan approval workflows, and membership termination approvals. |
| **Farra** | Loan Application & Membership Termination Module (UC04, UC05, UC10) | Developed loan application submission, automated loan/dividend calculations, and membership termination module. |

