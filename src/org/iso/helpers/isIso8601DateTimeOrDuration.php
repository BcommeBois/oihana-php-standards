<?php

namespace org\iso\helpers;

/**
 * Validates whether a value is a string holding either a valid ISO 8601
 * date-time or a valid ISO 8601 duration.
 *
 * Useful for a field that accepts both an absolute deadline
 * (`2027-01-01T00:00:00Z`) and a relative offset (`P30D`, `P1Y`, `PT1H`).
 *
 * The value is typed `mixed` on purpose : the function is meant to judge a
 * value of unknown origin (a request body, a configuration entry), so anything
 * that is not a string is simply not one of the two shapes.
 *
 * Nothing is guessed. `new DateTime()` reads far more than ISO 8601 — it turns
 * `tomorrow` or `+1 week` into a date, and rolls a date that does not exist
 * over to the next month. Check the value with this function before handing it
 * to `DateTime` or `DateInterval`.
 *
 * Composition:
 * - Duration  : delegated to {@see isIso8601Duration()}
 * - Date-time : delegated to {@see isIso8601DateTime()}
 *
 * A calendar date without a time (`YYYY-MM-DD`) is **not** accepted — see
 * {@see isIso8601Date()}. Neither the empty string nor `null` is one of the
 * two shapes : whether a field may be left empty is the caller's contract, not
 * a property of the format. In strict mode the value is read as it is :
 * surrounding spaces are refused.
 *
 * @param mixed $value  The value to validate
 * @param bool  $strict If true, both branches run in strict mode : the `T` separator is
 *                      mandatory on the date-time, the duration is checked against the
 *                      ISO 8601 pattern (default: false)
 *
 * @return bool True if the value is a valid ISO 8601 date-time or duration, false otherwise
 *
 * @example
 * ```php
 * isIso8601DateTimeOrDuration('2027-01-01T00:00:00Z');       // true (date-time)
 * isIso8601DateTimeOrDuration('2027-01-01T12:00:00+02:00');  // true (date-time with offset)
 * isIso8601DateTimeOrDuration('P30D');                       // true (duration)
 * isIso8601DateTimeOrDuration('PT1H');                       // true (duration)
 * isIso8601DateTimeOrDuration('2027-01-01 00:00:00');        // true (space separator)
 * isIso8601DateTimeOrDuration('2027-01-01 00:00:00', true);  // false (strict requires T)
 * isIso8601DateTimeOrDuration('2027-01-01');                 // false (a date without a time)
 * isIso8601DateTimeOrDuration('2027-02-30T00:00:00Z');       // false (invalid calendar date)
 * isIso8601DateTimeOrDuration('P30', true);                  // false (truncated duration)
 * isIso8601DateTimeOrDuration(' P30D ', true);               // false (strict reads the value as it is)
 * isIso8601DateTimeOrDuration('tomorrow');                   // false
 * isIso8601DateTimeOrDuration('');                           // false
 * isIso8601DateTimeOrDuration(null);                         // false
 * isIso8601DateTimeOrDuration(30);                           // false (not a string)
 * ```
 *
 * @link https://en.wikipedia.org/wiki/ISO_8601#Combined_date_and_time_representations ISO 8601 combined representations
 * @link https://en.wikipedia.org/wiki/ISO_8601#Durations ISO 8601 Duration specification
 *
 * @package org\iso\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function isIso8601DateTimeOrDuration( mixed $value , bool $strict = false ) :bool
{
    if ( !is_string( $value ) )
    {
        return false ;
    }

    return isIso8601Duration( $value , $strict ) || isIso8601DateTime( $value , $strict ) ;
}
