<?php
declare(strict_types=1);

/*
 * Name: Vu Khac Diep
 * Student ID: 22070947
 * Assignment: Week 02 - Pure PHP Domain-Rule Function (Campus Services Booking)
 
 */

const DEFAULT_MAX_PEAK_SLOTS_PER_WEEK = 2;

/**
 * Pure domain-rule function: evaluates whether a student can book a campus service slot.
 *
 * Rule:
 * - A student who already booked 2 peak-hour slots this week must have their
 *   3rd peak-hour booking rejected.
 * - Off-peak bookings do not consume the weekly peak quota.
 * - Invalid inputs (negative booked count or quota < 1) return INVALID.
 *
 * Deterministic: depends only on its arguments (no DB, no globals, no system clock).
 *
 * @return array{
 *     allowed: bool,
 *     status: 'ALLOW'|'REJECT'|'INVALID',
 *     code: string,
 *     reason: string
 * }
 */
function evaluatePeakBookingPolicy(
    int $bookedPeakSlotsThisWeek,
    bool $isPeakHour,
    int $maxPeakSlotsPerWeek = DEFAULT_MAX_PEAK_SLOTS_PER_WEEK
): array {
    // Guard against invalid inputs first
    if ($bookedPeakSlotsThisWeek < 0) {
        return [
            'allowed' => false,
            'status'  => 'INVALID',
            'code'    => 'ERR_NEGATIVE_BOOKED_SLOTS',
            'reason'  => 'Booked peak-hour slots cannot be negative.',
        ];
    }

    if ($maxPeakSlotsPerWeek < 1) {
        return [
            'allowed' => false,
            'status'  => 'INVALID',
            'code'    => 'ERR_INVALID_QUOTA',
            'reason'  => 'Weekly peak-hour quota must be at least 1.',
        ];
    }

    // Off-peak slots are not limited by the weekly peak-hour cap
    if (!$isPeakHour) {
        return [
            'allowed' => true,
            'status'  => 'ALLOW',
            'code'    => 'OK_OFF_PEAK',
            'reason'  => 'Off-peak slot allowed (does not count toward peak-hour limit).',
        ];
    }

    // Reject 3rd (or subsequent) peak-hour booking when quota is reached
    if ($bookedPeakSlotsThisWeek >= $maxPeakSlotsPerWeek) {
        return [
            'allowed' => false,
            'status'  => 'REJECT',
            'code'    => 'ERR_PEAK_QUOTA_EXCEEDED',
            'reason'  => sprintf(
                'Peak-hour quota reached (%d/%d peak slots already booked this week).',
                $bookedPeakSlotsThisWeek,
                $maxPeakSlotsPerWeek
            ),
        ];
    }

    $nextSlotNumber = $bookedPeakSlotsThisWeek + 1;

    return [
        'allowed' => true,
        'status'  => 'ALLOW',
        'code'    => 'OK_PEAK_WITHIN_LIMIT',
        'reason'  => sprintf(
            'Peak-hour slot allowed (slot %d of %d for this week).',
            $nextSlotNumber,
            $maxPeakSlotsPerWeek
        ),
    ];
}

/**
 * Renders a color-coded, accessible status badge (never color-only: includes icon,
 * distinct border style, explicit text label, and aria-label).
 */
function renderAccessibleBadge(string $status): string
{
    $map = [
        'ALLOW'   => ['class' => 'badge-allow',   'icon' => '&#10003;', 'label' => 'ALLOWED'],
        'REJECT'  => ['class' => 'badge-reject',  'icon' => '&#10005;', 'label' => 'REJECTED'],
        'INVALID' => ['class' => 'badge-invalid', 'icon' => '!',        'label' => 'INVALID'],
        'PASS'    => ['class' => 'badge-pass',    'icon' => '&#10003;', 'label' => 'PASS'],
        'FAIL'    => ['class' => 'badge-fail',    'icon' => '&#10005;', 'label' => 'FAIL'],
    ];

    $meta  = $map[$status] ?? ['class' => 'badge-invalid', 'icon' => '?', 'label' => $status];
    $label = htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8');
    $class = htmlspecialchars($meta['class'], ENT_QUOTES, 'UTF-8');

    return sprintf(
        '<span class="badge %s" role="status" aria-label="Status: %s"><span class="badge-icon" aria-hidden="true">%s</span>%s</span>',
        $class,
        $label,
        $meta['icon'],
        $label
    );
}
