# Jasmine Nursery Unit Documentation

This project is a hospital nursery unit portal built with HTML, CSS, JavaScript, PHP, MySQL, and XAMPP.

## Project Walkthrough Video

[Watch the project walkthrough video](../JASMINE%20NURSERY%20UNIT.mp4)

The walkthrough video is tracked with Git LFS because of its file size.

## Screenshots

### Home Dashboard

![Home dashboard](screenshots/home.png)

### Admit Patient

![Admit patient](screenshots/admit-patient.png)

### Patient Dashboard

![Patient dashboard](screenshots/dashboard.png)

### Equipment Overview

![Equipment overview](screenshots/equipment-overview.png)

### Patient Profile

![Patient profile](screenshots/patient-profile.png)

## Workflow

1. Staff opens the home dashboard.
2. Staff admits a patient and selects required equipment.
3. The backend stores the patient and assigned equipment in MySQL.
4. Current patients appear on the dashboard.
5. Equipment overview shows which incubators, cards, and warmers are in use.
6. Staff opens a patient profile to edit, discharge, or print treatment/fee slips.

## Database

The database file `db.sql` creates:

- `jasmine_nursery` database
- `equipment` table with incubators, cards, and warmer records
- `patients` table with patient and equipment assignment fields

The connection is configured in `db.php`.

## Public Repository Notes

The repository includes source code, screenshots, schema, and project media. Real patient records and local hospital data are not included.
