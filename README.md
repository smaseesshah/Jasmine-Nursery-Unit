# Jasmine Nursery Unit

A PHP/MySQL nursery management system for a children's hospital unit. The application manages patient admission, equipment assignment, patient dashboards, profile records, edit/discharge actions, and printable treatment and fee slips.

![Jasmine Nursery Unit equipment overview](docs/screenshots/equipment-overview.png)

## Table of Contents

- [Overview](#overview)
- [Screenshots](#screenshots)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [Database Design](#database-design)
- [Installation](#installation)
- [Run Locally With XAMPP](#run-locally-with-xampp)
- [Application Pages](#application-pages)
- [PHP Endpoint Reference](#php-endpoint-reference)
- [Project Structure](#project-structure)
- [Repository Contents](#repository-contents)

## Overview

Jasmine Nursery Unit is a traditional PHP/MySQL web application built for nursery unit workflow management. Staff can admit a patient, assign available equipment, view active patients, review equipment usage, open a patient profile, edit information, discharge patients, and print required slips.

Project walkthrough video: [JASMINE NURSERY UNIT.mp4](./JASMINE%20NURSERY%20UNIT.mp4)

## Screenshots

### Home Dashboard

![Home dashboard](docs/screenshots/home.png)

### Admit Patient

![Admit patient](docs/screenshots/admit-patient.png)

### Patient Dashboard

![Patient dashboard](docs/screenshots/dashboard.png)

### Equipment Overview

![Equipment overview](docs/screenshots/equipment-overview.png)

### Patient Profile

![Patient profile](docs/screenshots/patient-profile.png)

## Features

| Area | Details |
| --- | --- |
| Home dashboard | Main navigation for admitting patients, viewing patient dashboard, and reviewing equipment overview. |
| Patient admission | Captures guardian name, date of birth, sex, weight, doctor, ward number, contact number, required equipment, and notes. |
| Equipment assignment | Supports incubator, card, and warmer assignment through MySQL relationships. |
| Patient dashboard | Displays currently admitted patients and links to their profiles. |
| Equipment overview | Shows equipment code, type, assigned patient ID, and guardian name with filter support. |
| Patient profile | Displays patient data, assigned equipment, notes, and admission details in a structured profile view. |
| Edit workflow | Allows patient information updates through the edit page and update endpoint. |
| Discharge workflow | Discharges patient records and frees assigned equipment references. |
| Printable slips | Includes treatment slip and fee slip pages for printing. |
| Database rebuild | `db.sql` creates the database, tables, relationships, and initial equipment records. |

## Technology Stack

| Layer | Technology |
| --- | --- |
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Local runtime | XAMPP |
| Database access | mysqli |

## Database Design

| Table | Purpose |
| --- | --- |
| `equipment` | Stores static equipment records such as incubators, cards, and warmer devices. |
| `patients` | Stores patient admission details and foreign key references to assigned equipment. |

The database is named `jasmine_nursery`. The schema and initial equipment list are stored in [db.sql](db.sql).

## Installation

Install XAMPP with Apache, PHP, MySQL, and phpMyAdmin.

Project database settings in [db.php](db.php):

```text
host: localhost
username: root
password: empty
database: jasmine_nursery
```

## Run Locally With XAMPP

1. Place the project folder at:

```text
C:\xampp\htdocs\jasmine_nursery
```

2. Start Apache and MySQL from the XAMPP control panel.

3. Import [db.sql](db.sql) in phpMyAdmin.

4. Open the application:

```text
http://localhost/jasmine_nursery/
```

## Application Pages

| Page | Purpose |
| --- | --- |
| `index.html` | Home dashboard and current unit stats |
| `admit-patient.html` | Patient admission form |
| `dashboard.html` | Active patient tiles |
| `equipment-overview.html` | Equipment assignment table |
| `profile.html` | Patient profile and action buttons |
| `edit-patient.html` | Patient update form |
| `patient_slip.php` | Printable treatment slip |
| `fee.php` | Printable fee slip |

## PHP Endpoint Reference

| File | Purpose |
| --- | --- |
| `db.php` | MySQL connection |
| `fetch-stats.php` | Home dashboard statistics |
| `fetch-patients.php` | Active patient list |
| `fetch-patient.php` | Single patient profile data |
| `fetch-equipment.php` | Equipment usage list |
| `submit-admit.php` | Patient admission handler |
| `update-patient.php` | Patient update handler |
| `discharge.php` | Patient discharge handler |

## Project Structure

```text
index.html                 Home dashboard
admit-patient.html         Patient admission form
dashboard.html             Current patients dashboard
equipment-overview.html    Equipment usage view
profile.html               Patient profile and action page
edit-patient.html          Patient edit form
submit-admit.php           Admission handler
update-patient.php         Patient update handler
fetch-*.php                JSON endpoints for dashboard/profile data
patient_slip.php           Printable treatment slip
fee.php                    Printable fee slip
discharge.php              Discharge handler
db.php                     MySQL connection settings
db.sql                     Database schema and equipment records
style.css                  Visual styling
logo.png                   Application logo
docs/                      Screenshots and documentation
```

## Repository Contents

| Item | Included |
| --- | --- |
| Source code | Yes |
| Database schema | Yes |
| Screenshots | Yes |
| Project walkthrough video | Yes, tracked with Git LFS |
| Local MySQL data exports with real records | No |
