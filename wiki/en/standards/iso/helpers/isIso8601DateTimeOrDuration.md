# isIso8601DateTimeOrDuration()

> 🇫🇷 [Version française](../../../../fr/standards/iso/helpers/isIso8601DateTimeOrDuration.md)
>
> | | |
> |---|---|
> | **Namespace** | `org\iso\helpers\isIso8601DateTimeOrDuration` |
> | **Source** | [isIso8601DateTimeOrDuration.php](https://github.com/BcommeBois/oihana-php-standards/blob/main/src/org/iso/helpers/isIso8601DateTimeOrDuration.php) |
> | **Since** | `1.1.0` |

## Signature

```php
function isIso8601DateTimeOrDuration(mixed $value, bool $strict = false): bool
```

## Description

Validates whether a value is a string holding either an ISO 8601 date-time or an ISO 8601 duration. Useful for a field that accepts both an absolute deadline (`2027-01-01T00:00:00Z`) and a relative offset (`P30D`, `P1Y`, `PT1H`).

- The duration is delegated to [`isIso8601Duration`](isIso8601Duration.md), the date-time to [`isIso8601DateTime`](isIso8601DateTime.md)
- The value is typed `mixed`: the function judges a value of unknown origin (a request body, a configuration entry); anything that is not a string is neither of the two shapes
- A date without a time (`YYYY-MM-DD`) is **not** accepted — see [`isIso8601Date`](isIso8601Date.md)
- Neither the empty string nor `null` is accepted: whether a field may be left empty is the caller's contract, not a property of the format
- In strict mode the value is read as it is: surrounding spaces are refused

Nothing is guessed. `new DateTime()` reads far more than ISO 8601: it turns `tomorrow` or `+1 week` into a date, and rolls a date that does not exist over to the next month. Check the value with this function before handing it to `DateTime` or `DateInterval`.

## Parameters

| Name | Type | Description |
|---|---|---|
| `$value` | `mixed` | The value to validate |
| `$strict` | `bool` | If `true`, both branches run in strict mode: mandatory `T` separator on the date-time, duration validated by regex (default: `false`) |

## Return value

`bool` — `true` if the value is a valid ISO 8601 date-time or duration.

## Examples

```php
use function org\iso\helpers\isIso8601DateTimeOrDuration;

isIso8601DateTimeOrDuration('2027-01-01T00:00:00Z');       // true (date-time)
isIso8601DateTimeOrDuration('2027-01-01T12:00:00+02:00');  // true (date-time with offset)
isIso8601DateTimeOrDuration('P30D');                       // true (duration)
isIso8601DateTimeOrDuration('PT1H');                       // true (duration)
isIso8601DateTimeOrDuration('2027-01-01 00:00:00');        // true (space tolerated)
isIso8601DateTimeOrDuration('2027-01-01 00:00:00', true);  // false (strict requires T)
isIso8601DateTimeOrDuration('2027-01-01');                 // false (a date without a time)
isIso8601DateTimeOrDuration('2027-02-30T00:00:00Z');       // false (invalid date)
isIso8601DateTimeOrDuration('P30', true);                  // false (truncated duration)
isIso8601DateTimeOrDuration(' P30D ', true);               // false (strict reads the value as it is)
isIso8601DateTimeOrDuration('tomorrow');                   // false
isIso8601DateTimeOrDuration('');                           // false
isIso8601DateTimeOrDuration(null);                         // false
isIso8601DateTimeOrDuration(30);                           // false (not a string)
```

## Related

- [`isIso8601DateTime`](isIso8601DateTime.md) — the date-time branch
- [`isIso8601Duration`](isIso8601Duration.md) — the duration branch
- [Helpers convention](../../../guides/helpers.md)
