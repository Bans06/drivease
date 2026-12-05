# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Customers arranging short-term vehicle rentals and the staff who manage rental operations. Customers need to discover suitable vehicles, understand total rental costs, and manage reservations; administrators, vehicle managers, and drivers need role-appropriate access to their work.

## Product Purpose

DriveEase is an academic vehicle rental and reservation platform for cars, SUVs, vans, and buses. Success means a customer can find and reserve an available vehicle with clear pricing while staff can manage the fleet and bookings.

## Capabilities and Constraints

- The first release includes vehicle search and details, availability, reservations, customer accounts, booking history, reviews, favorites, notifications, invoices, and administrative fleet and booking tools.
- Booking requests validate pickup and return times, calculate an estimate, and prevent overlapping pending or confirmed reservations for the same vehicle.
- Payments are recorded and verified manually; there is no real payment processing. Pricing is shown in NPR with configurable rates, deposits, and policies.
- The requested implementation stack is PHP 8+, Laravel, Blade, Bootstrap 5, JavaScript, and MySQL. Backend and frontend source should remain editable in the repository.
- Location maps and real payment integrations are deferred. This is a moderate-difficulty academic MVP, not a production payment platform.
- The application has customer, administrator, vehicle manager, and driver roles with appropriately scoped permissions.

## Brand Commitments

The product name is DriveEase. The interface should be clean, premium, simple, and responsive, with a light background, navy/deep-blue primary color, one consistent accent, restrained rounded cards, and prominent vehicle photography. Navigation should be simple; customer and administrative experiences should have distinct layouts.

## Evidence on Hand

The product requirements and visual direction are supplied in the project brief. No verified customer data, reviews, testimonials, commercial rates, or production vehicle inventory are supplied; demo records must be clearly treated as sample data.

## Product Principles

- Make vehicle choice and rental costs understandable before reservation.
- Keep availability and booking rules consistent between the interface and server.
- Keep customer actions and staff operations distinct and role-appropriate.
- Clearly distinguish manual payment records from real payment processing.
