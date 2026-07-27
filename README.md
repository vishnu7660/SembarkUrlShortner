Laravel Multi-Tenant URL Shortener Assignment
Project Overview

This project is a role-based multi-tenant URL Shortener application built using Laravel. The system supports multiple companies with role-based access control and invitation-based user onboarding.

Tech Stack
Laravel 12
PHP 8.x
MySQL
Laravel Breeze Authentication
Tailwind CSS
Features Completed
Authentication
Laravel Breeze authentication implemented.
User login and registration.
Protected dashboard using authentication middleware.
Role Based Access Control

Implemented three user roles:

SuperAdmin
Admin
Member

Role helper methods added in the User model:

isSuperAdmin()
isAdmin()
isMember()

Authorization is controlled using Laravel Policies.

Database Design

Created database tables for:

Companies
Roles
Users
Invitations
Short URLs

Established proper relationships between all models.

SuperAdmin Module

Implemented SuperAdmin Dashboard.

Features:

View all companies.
View all short URLs.
Invite Admin for a new company.
Automatically create a new company during invitation.
Generate secure invitation tokens.
Invitation System

Implemented invitation-based onboarding.

Workflow:

SuperAdmin invites an Admin.
Invitation record is stored.
Secure token generated.
Admin opens invitation link.
Admin sets password.
User account created.
Invitation marked as accepted.

Admin invitation uses Laravel Policies for authorization.

Admin Module

Implemented Admin Dashboard.

Features:

View team members in the same company.
Invite Members.
Company-level data isolation.
URL Shortener

Implemented:

Create Short URL page.
Original URL validation.
Random unique short code generation.
Store short URL with:
Company
Creator
Original URL
Short Code
Hit Counter
Security

Implemented:

Authentication middleware
Invitation authorization policy
Company isolation
Role-based permissions
Pending Features
Member Dashboard
Secure Short URL Resolution
Hit Tracking
Short URL Listing Improvements
Email Invitations
UI Enhancements
Project Structure
SuperAdmin
    │
    ├── Invite Admin
    ├── View Companies
    └── View All Short URLs

Admin
    │
    ├── Invite Member
    ├── View Team Members
    └── Create Short URLs

Member
    │
    └── Create Short URLs
Screenshots

Add your screenshots in:

README/screenshots/

Example:

screenshots/

01-login.png

02-superadmin-dashboard.png

03-invite-admin.png

04-admin-accept-invitation.png

05-admin-dashboard.png

06-invite-member.png

07-create-short-url.png

Then include them like:

## Login

![Login](screenshots/01-login.png)

## SuperAdmin Dashboard

![SuperAdmin](screenshots/02-superadmin-dashboard.png)

## Invite Admin

![Invite Admin](screenshots/03-invite-admin.png)

## Admin Dashboard

![Admin Dashboard](screenshots/05-admin-dashboard.png)
Git Commit History

I recommend these commits:

Initial Laravel project setup

Implement authentication using Laravel Breeze

Create database schema for companies, roles and invitations

Implement role-based authorization

Build SuperAdmin dashboard

Implement invitation workflow for Admin users

Implement invitation acceptance and user registration

Build Admin dashboard with team management

Implement Short URL creation module
