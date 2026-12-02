# isIso8601DateTimeOrDuration()

> 🇬🇧 [English version](../../../../en/standards/iso/helpers/isIso8601DateTimeOrDuration.md)
>
> | | |
> |---|---|
> | **Namespace** | `org\iso\helpers\isIso8601DateTimeOrDuration` |
> | **Source** | [isIso8601DateTimeOrDuration.php](https://github.com/BcommeBois/oihana-php-standards/blob/main/src/org/iso/helpers/isIso8601DateTimeOrDuration.php) |
> | **Disponible depuis** | `1.1.0` |

## Signature

```php
function isIso8601DateTimeOrDuration(mixed $value, bool $strict = false): bool
```

## Description

Valide qu'une valeur est une chaîne portant soit une date-heure ISO 8601, soit une durée ISO 8601. Utile pour un champ qui accepte à la fois une échéance absolue (`2027-01-01T00:00:00Z`) et un délai relatif (`P30D`, `P1Y`, `PT1H`).

- La durée est déléguée à [`isIso8601Duration`](isIso8601Duration.md), la date-heure à [`isIso8601DateTime`](isIso8601DateTime.md)
- La valeur est typée `mixed` : la fonction juge une valeur d'origine inconnue (corps de requête, entrée de configuration) ; ce qui n'est pas une chaîne n'est aucune des deux formes
- Une date sans heure (`YYYY-MM-DD`) n'est **pas** acceptée — voir [`isIso8601Date`](isIso8601Date.md)
- Ni la chaîne vide ni `null` ne sont acceptés : qu'un champ puisse rester vide relève du contrat de l'appelant, pas du format
- En mode strict, la valeur est lue telle quelle : des espaces autour sont refusés

Rien n'est deviné. `new DateTime()` lit bien plus que l'ISO 8601 : il transforme `tomorrow` ou `+1 week` en date, et reporte au mois suivant une date qui n'existe pas. Vérifier la valeur avec cette fonction avant de la confier à `DateTime` ou à `DateInterval`.

## Paramètres

| Nom | Type | Description |
|---|---|---|
| `$value` | `mixed` | La valeur à valider |
| `$strict` | `bool` | Si `true`, les deux branches passent en mode strict : séparateur `T` obligatoire sur la date-heure, durée validée par regex (défaut : `false`) |

## Valeur de retour

`bool` — `true` si la valeur est une date-heure ou une durée ISO 8601 valide.

## Exemples

```php
use function org\iso\helpers\isIso8601DateTimeOrDuration;

isIso8601DateTimeOrDuration('2027-01-01T00:00:00Z');       // true (date-heure)
isIso8601DateTimeOrDuration('2027-01-01T12:00:00+02:00');  // true (date-heure avec décalage)
isIso8601DateTimeOrDuration('P30D');                       // true (durée)
isIso8601DateTimeOrDuration('PT1H');                       // true (durée)
isIso8601DateTimeOrDuration('2027-01-01 00:00:00');        // true (espace toléré)
isIso8601DateTimeOrDuration('2027-01-01 00:00:00', true);  // false (strict exige T)
isIso8601DateTimeOrDuration('2027-01-01');                 // false (date sans heure)
isIso8601DateTimeOrDuration('2027-02-30T00:00:00Z');       // false (date invalide)
isIso8601DateTimeOrDuration('P30', true);                  // false (durée tronquée)
isIso8601DateTimeOrDuration(' P30D ', true);               // false (strict lit la valeur telle quelle)
isIso8601DateTimeOrDuration('tomorrow');                   // false
isIso8601DateTimeOrDuration('');                           // false
isIso8601DateTimeOrDuration(null);                         // false
isIso8601DateTimeOrDuration(30);                           // false (pas une chaîne)
```

## Lié

- [`isIso8601DateTime`](isIso8601DateTime.md) — la branche date-heure
- [`isIso8601Duration`](isIso8601Duration.md) — la branche durée
- [Convention des helpers](../../../guides/helpers.md)
