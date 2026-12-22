-- ÉLAN Hotels & Resorts — Migration 012: Official Property Contacts, Check-in/Check-out Timings & Property-Specific Booking Cancellation Policy

-- 1. Add property-specific check-in/check-out & cancellation policy columns to resorts
ALTER TABLE `resorts`
    ADD COLUMN `check_in_time` VARCHAR(40) NOT NULL DEFAULT '1:00 PM' AFTER `phone`,
    ADD COLUMN `check_out_time` VARCHAR(40) NOT NULL DEFAULT '11:00 AM' AFTER `check_in_time`,
    ADD COLUMN `cancellation_policy` MEDIUMTEXT NULL AFTER `whatsapp_message`;

-- 2. Set official dedicated contact numbers & standard timings for all three properties
UPDATE `resorts`
SET
    `phone` = '+91 77377 59884',
    `check_in_time` = '1:00 PM',
    `check_out_time` = '11:00 AM'
WHERE `slug` = 'elan-luxuria';

UPDATE `resorts`
SET
    `phone` = '+91 63774 55883',
    `check_in_time` = '1:00 PM',
    `check_out_time` = '11:00 AM',
    `cancellation_policy` = 'Élan Vanya by DSR Group — Official Booking & Cancellation Policy\n\nBooking & Confirmation:\n• Booking is confirmed only after receiving advance payment.\n• Remaining payment must be cleared at check-in.\n\nCancellation:\n• 15 days or more before check-in: 100% advance refundable.\n• 7–14 days before check-in: 50% advance refundable.\n• Less than 7 days before check-in: No refund applicable.\n\nModification:\n• One-time date modification may be allowed subject to room availability, if requested at least 7 days before check-in.\n\nNo Show:\n• Without prior information, the full booking amount will be charged.\n\nEarly Check-Out:\n• No refund for early departure after check-in.\n\nRefund Timeline:\n• Eligible refunds will be processed within 7–10 working days.\n\nForce Majeure:\n• In cases of natural calamities, government restrictions or unavoidable circumstances, management reserves the right to reschedule bookings accordingly.\n\nManagement Rights:\n• Management reserves the right to refuse or cancel bookings in cases of misconduct, policy violations or unforeseen operational issues.'
WHERE `slug` = 'elan-vanya';

UPDATE `resorts`
SET
    `phone` = '+91 90018 53884',
    `check_in_time` = '1:00 PM',
    `check_out_time` = '11:00 AM'
WHERE `slug` = 'elan-kadambagh';

-- 3. Update Booking / Cancellation Policy page SEO metadata
UPDATE `pages`
SET
    `title` = 'Booking & Cancellation Policy',
    `h1` = 'Booking & Cancellation Policy',
    `meta_title` = 'Booking & Cancellation Policy | ÉLAN Hotels & Resorts',
    `meta_description` = 'Official check-in (1:00 PM), check-out (11:00 AM), booking confirmation, and property-specific cancellation policy for ÉLAN Hotels & Resorts by DSR Group.'
WHERE `slug` = 'cancellation-policy';
