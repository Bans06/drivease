# DriveEase Project Guide

## Project overview

DriveEase is a responsive vehicle rental and reservation platform for cars, SUVs, vans, and buses. It is a moderate-scope academic project that demonstrates a full-stack booking workflow and fleet administration. The implementation uses Laravel 13, PHP 8.3+, Blade, Bootstrap 5, vanilla JavaScript, and MySQL.

The customer experience is built around finding a suitable vehicle, understanding the estimate, and submitting a reservation request. The operations experience supports fleet and reservation management. The interface uses a light background, navy and blue controls, compact vehicle facts, and verified sample photography URLs.

## Requirements and modules

### Customer website

- Search by vehicle category, pick-up location, dates/times, passenger count, and self-drive or chauffeur preference.
- Filter by rate, seat count, transmission, and fuel type; sort by price or seeded popularity.
- Review vehicle photos, specs, location, daily rate, included kilometres, extra-kilometre rate, deposit, chauffeur fee, reviews, and related vehicles.
- Register, sign in, update a profile, save favourites, and view booking history and notifications.
- Request a vehicle, view the itemized estimate and confirmation QR code, cancel within the stated rules, download an invoice, and review a completed booking.

### Operations and driver experiences

- Administrators manage vehicles, categories, customers, bookings, drivers, review approvals, manual payments, rental settings, and reports.
- Vehicle managers manage categories, vehicles, and bookings; financial, customer, driver, review, report, and settings routes require the administrator role.
- Drivers see bookings assigned to their driver profile and the pick-up/drop-off details needed for their work.
- Reports distinguish completed booking estimates from verified manual payment records.

### Explicitly deferred

- Payment gateways, card storage, or any real online payment processing.
- Maps, route calculation, live telematics, and geocoding.
- Production email/SMS delivery, document uploads, and a production customer-support contact channel.
- Multi-currency billing and production-grade tax/accounting rules.

## Roles and permissions

| Role | Access |
|---|---|
| Customer | Own profile, bookings, invoices, notifications, reviews, and saved vehicles |
| Vehicle manager | Fleet and category maintenance, booking review and status changes |
| Administrator | Vehicle manager access plus customers, drivers, reviews, manual payments, settings, and reports |
| Driver | Only assigned active bookings and driver-facing trip information |

New self-registrations always receive the customer role. Staff and driver accounts must be created by an administrator or through trusted database tooling; never expose role selection on public registration.

## Architecture and data model

Laravel web routes in `routes/web.php` call controllers under `app/Http/Controllers`. Models use Eloquent relationships and the role middleware in `app/Http/Middleware/RoleMiddleware.php` protects staff routes. Blade templates provide separate customer-facing, account, driver, and operations layouts. Bootstrap 5 is loaded from a CDN; custom styles and interactions are in `public/css/app.css` and `public/js/app.js`.

The migration creates the application tables and core Laravel session, queue, and failed-job tables. Key relationships:

- `categories` and `locations` classify `vehicles`.
- `users` own `bookings`; each booking references a `vehicle` and may reference a `driver`.
- `booking_services` store itemized optional services such as chauffeur service.
- `payments` are manually entered records attached to bookings, with the staff member who recorded them.
- `reviews` reference a completed booking, its customer, and its vehicle; only approved reviews are public.
- `favorites` link customers to vehicles; `notifications` use Laravel's database notification channel.
- `invoices` store invoice numbers and issue timestamps; `maintenance_records` preserve vehicle service history.
- `settings` stores the editable cancellation window and rental terms.

## Reservation and price behavior

1. The requested return time must be after pick-up; reservations cannot begin in the past.
2. Rental days are rounded up to whole 24-hour periods, with a one-day minimum.
3. Rental subtotal is the vehicle daily rate multiplied by rental days. Chauffeur fees are added when selected and available.
4. The refundable deposit is displayed separately and is not included in the rental subtotal. The estimated amount including deposit is shown as a separate total.
5. Availability checks consider only `pending` and `confirmed` bookings. An existing booking overlaps when `existing starts_at < requested ends_at` and `existing ends_at > requested starts_at`; touching endpoints are allowed.
6. Reservation creation runs in a database transaction and locks the vehicle row before the final overlap check and insert. This serializes reservation attempts for that vehicle on MySQL. Chauffeur selection also locks available driver rows and checks overlapping active assignments.
7. Customer cancellation is allowed for pending bookings. Confirmed bookings may be cancelled until the configured `cancellation_hours` window before pick-up.
8. A manual payment record is not a transaction. Staff can record it as pending or verified; booking payment status reflects the sum of verified manual records against the rental estimate plus deposit.
9. The browser estimate preview is for convenience only. The server validates and recomputes the authoritative estimate.

## Configuration and local setup

Use the step-by-step installation instructions in the repository [`README.md`](../README.md). Configure MySQL, PHP, and Composer first; `.env.example` contains placeholders, not real connection credentials. Keep `.env` private and never commit it.

Important values:

- `APP_TIMEZONE=Asia/Kathmandu` sets the date/time interpretation used by the app.
- `DB_*` values connect Laravel to the local MySQL database.
- `RENTAL_CURRENCY=NPR` and `RENTAL_CANCELLATION_HOURS=24` establish the initial pricing/policy defaults.
- `MAIL_MAILER=log` avoids sending real email in the academic demo.

Seeded inventory and prices are sample data. Use the operations interface to maintain fleet details and vehicle/category availability. Demo account passwords are intentionally predictable for local evaluation only and must not be used in a deployed environment.

## Testing

Run `composer test`. `tests/Feature/VehicleAvailabilityTest.php` covers overlap and adjacent-time boundaries, and `tests/Unit/RentalEstimateTest.php` covers partial-day rounding and invalid time ranges.

Before a real deployment, add MySQL integration tests for concurrent reservations, concurrent chauffeur assignment, role access, payment status reconciliation, invoice output, and notification delivery. The current unit tests do not prove database row-lock behavior.

## Deployment checklist

- Use PHP 8.3+ and a maintained Laravel-compatible runtime; install Composer dependencies from the lock file.
- Create and back up a production MySQL database; apply migrations in a controlled release.
- Set `APP_ENV=production`, `APP_DEBUG=false`, a unique generated `APP_KEY`, real database credentials in the hosting secret store, and HTTPS.
- Remove or rotate every seeded demo account and replace demo fleet data, rates, photos, and contact details with verified content.
- Point the web server document root to `public/`; do not serve the repository root or `.env`.
- Use a proper queue/session/cache driver for the hosting environment. Configure monitored logs and backups.
- Review the applicable rental, cancellation, deposit, privacy, tax, and invoice rules with the operator before accepting real customers.
- Do not enable or advertise payment processing. The app only stores staff-entered records.
- Replace external image URLs with owned/licensed local assets if the deployment requires offline availability or stricter privacy.

## Known limitations

- This academic MVP has no real payment gateway, map, location/geocoding provider, or automated email/SMS integration.
- Vehicle images come from verified Unsplash URLs in the seeder and require internet access; the site does not download or own those assets.
- Seeded fleet, sample rates, locations, and demo users are illustrative and are visibly labelled as demo data in the customer catalogue.
- The database supports maintenance records, but the current operations interface uses the vehicle availability status rather than a full maintenance scheduling calendar.
- The availability controls use native date/time inputs. There is no separate multi-month calendar or live map view.
- The initial settings screen supports NPR only. Rates are per vehicle; there is no production tax, insurance, mileage-overage settlement, or multi-currency workflow.
- Email is configured to log locally. Notifications are stored in the application database and are shown in the customer account.
- PDF invoice generation and QR display require Composer dependencies listed in `composer.json`; they cannot be exercised until PHP and Composer are installed.
