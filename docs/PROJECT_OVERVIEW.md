# Project Overview - Mutiara Bunda Clinic

## Purpose

This project is a Laravel-based clinic system for Mutiara Bunda. It provides public landing pages and internal areas for receptionist operations and management analytics.

## Product Areas

- Public landing pages for clinic information.
- Receptionist area for patient, medicine, and examination workflows.
- Management area for dashboards and analytics.

See detailed routing and structure in [ROUTING_STRUCTURE.md](ROUTING_STRUCTURE.md).

## Tech Stack

- Backend: Laravel 10 (PHP 8.1+)
- Frontend build: Vite (see [package.json](package.json))
- Admin UI: AdminLTE
- PDF/Report: Snappy (wkhtmltopdf)
- Spreadsheet export: PhpSpreadsheet

## Local Development

- Standard Laravel environment (.env, database, key).
- Windows users: [SETUP_WINDOWS.md](SETUP_WINDOWS.md)
- Stress testing tools and workflows: [QUICK_START.md](QUICK_START.md)

## Key Data Concepts

- Patient data is stored in the pasien table.
- Visits are recorded in the visits table.
- Legacy examination data exists in tambah_data and is extended by newer visit-based flows.

If you are working on schema changes or migrations, keep backward compatibility in mind and coordinate changes with the team.

## Routing Summary

Route prefixes are organized by area:

- / for public pages
- /administrasi for receptionist operations
- /management for dashboard and analytics

Use route names in views and controllers. Details are in [ROUTING_STRUCTURE.md](ROUTING_STRUCTURE.md).

## Performance and Stress Testing

The project includes stress test commands and benchmarking utilities to validate performance and indexing strategies.

See:

- [STRESS_TEST_GUIDE.md](STRESS_TEST_GUIDE.md)
- [STRESS_TEST_IMPLEMENTATION.md](STRESS_TEST_IMPLEMENTATION.md)
- [WORKSHEET_STRESS_TEST.md](WORKSHEET_STRESS_TEST.md)

## Security Notes

For handling sensitive identifiers, review:

- [NIK_SECURITY_GUIDE.md](NIK_SECURITY_GUIDE.md)
- [NIK_SECURITY_QUICK_REFERENCE.md](NIK_SECURITY_QUICK_REFERENCE.md)

## Documentation Conventions

- Keep one topic per file.
- Add new docs under docs/ and update [docs/INDEX.md](docs/INDEX.md).
- Prefer short, task-focused sections over long narratives.
