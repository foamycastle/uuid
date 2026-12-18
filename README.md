# foamycastle/uuid

A PHP 8.4 library for generating and parsing UUIDs that follow [RFC 9562](https://www.rfc-editor.org/rfc/rfc9562). It covers every version the RFC defines except version 2, plus the Nil and Max UUIDs.

```php
use Foamycastle\UUID\UUID;

echo UUID::V7();   // 01a28746-5dc1-7000-9cd2-54b1d933d469
```

## Requirements

- PHP 8.4 or later
- The `bcmath` extension. It's only used for the 128-bit integer form, but Composer requires it to install.

## Installation

```bash
composer require foamycastle/uuid
```

## Which version should I use?

| Version | Method | Built from | Use it when |
|---|---|---|---|
| **7** | `UUID::V7()` | Unix time in milliseconds, a counter and random bits | You want IDs that sort by creation time, such as database primary keys. **This is the best default.** |
| **4** | `UUID::V4()` | 122 random bits | You want IDs that reveal nothing and don't need to sort. |
| **5** | `UUID::V5($namespace, $name)` | SHA-1 of a namespace and a name | You need the same UUID every time for the same input. |
| **8** | `UUID::V8($namespace, $name)` | SHA-256 of a namespace and a name | Same as v5, but with a modern hash (RFC 9562 Appendix B.2). |
| **3** | `UUID::V3($namespace, $name)` | MD5 of a namespace and a name | Only for compatibility with systems that already use v3. Prefer v5 or v8. |
| **6** | `UUID::V6()` | Gregorian time in 100 ns steps, reordered so it sorts | You need a sortable ID based on the v1 timestamp. Otherwise, use v7. |
| **1** | `UUID::V1()` | Gregorian time, clock sequence and node | Only for compatibility with systems that expect v1. |

## Generating UUIDs

### Time-based: v1, v6 and v7

Each call to `UUID::V7()` (or `V1()`, `V6()`) starts a new, independent generator and returns one UUID:

```php
echo UUID::V7();   // 01a287c3-b624-7000-be00-c1beaba1a12d
```

To generate a series, create a builder and call `build()` on it repeatedly. Each builder keeps its own clock, counter and random state, and each call gives a new UUID that sorts after the one before (v6 and v7):

```php
use Foamycastle\UUID\Builder\V7Builder;

$builder = new V7Builder();
echo $builder->build();   // 01a287c3-b624-7000-be00-c1beaba1a12d
echo $builder->build();   // 01a287c3-b624-7001-be00-c1beaba1a12d
echo $builder->build();   // 01a287c3-b624-7002-be00-c1beaba1a12d
```

`V1Builder` and `V6Builder` work the same way. The order is guaranteed only within one builder. UUIDs from separate builders, or from separate `UUID::V7()` calls, are all unique, but they aren't guaranteed to sort in call order.

### Random: v4

```php
echo UUID::V4();   // 63061dce-6012-4155-85f7-b8da69ab0f8c
```

Each call returns a new random UUID.

### Name-based: v3, v5 and v8

The same namespace and name always produce the same UUID:

```php
use Foamycastle\UUID\HashGenerator;

echo UUID::V5(HashGenerator::HASH_DNS, 'www.example.com');  // 2ed6657d-e927-568b-95e1-2665a8aea6a2
echo UUID::V8(HashGenerator::HASH_DNS, 'www.example.com');  // 5c146b14-3c52-8afd-938a-375d0df1fbf6
echo UUID::V3(HashGenerator::HASH_DNS, 'www.example.com');  // 5df41881-3aed-3515-88a7-2f4a814cf09e
```

The built-in namespaces from RFC 9562 §6.6:

| Constant | Namespace | Use for names that are |
|---|---|---|
| `HashGenerator::HASH_DNS` | `6ba7b810-9dad-11d1-80b4-00c04fd430c8` | Domain names |
| `HashGenerator::HASH_URL` | `6ba7b811-9dad-11d1-80b4-00c04fd430c8` | URLs |
| `HashGenerator::HASH_OID` | `6ba7b812-9dad-11d1-80b4-00c04fd430c8` | ISO OIDs |
| `HashGenerator::HASH_X500` | `6ba7b814-9dad-11d1-80b4-00c04fd430c8` | X.500 distinguished names |

Any UUID can also be used as a namespace, with or without hyphens:

```php
echo UUID::V5('1b4e28ba-2fa1-11d2-883f-0016d3cca427', 'example.org');  // f49ec6b7-1dd9-5c85-893c-8676fa77058f
```

Names are hashed as raw bytes, so UTF-8 text works as is. The same text in a different encoding gives a different UUID.

### Nil and Max

```php
echo UUID::Nil();  // 00000000-0000-0000-0000-000000000000
echo UUID::Max();  // ffffffff-ffff-ffff-ffff-ffffffffffff
```

## Output formats

Every factory and parsing method returns a `UUIDValue`, which implements `UUIDInterface`:

```php
$uuid = UUID::fromString('f81d4fae-7dec-11d0-a765-00a0c91e6bf6');

echo $uuid;               // f81d4fae-7dec-11d0-a765-00a0c91e6bf6   (the standard text form, lowercase)
echo $uuid->toHex();      // f81d4fae7dec11d0a76500a0c91e6bf6
echo $uuid->toBytes();    // the 16 raw bytes, the best choice for database storage (RFC 9562 §6.13)
echo $uuid->toURN();      // urn:uuid:f81d4fae-7dec-11d0-a765-00a0c91e6bf6
echo $uuid->toInteger();  // 329800735698586629295641978511506172918
echo $uuid->getVersion(); // 1
```

`toInteger()` returns a decimal **string**, because a 128-bit number doesn't fit in a PHP `int`.

## Parsing

All parsing methods return a `UUIDInterface`, and all of them check that the result is a valid RFC 9562 UUID.

```php
UUID::fromString('f81d4fae-7dec-11d0-a765-00a0c91e6bf6');
UUID::fromString('F81D4FAE-7DEC-11D0-A765-00A0C91E6BF6');            // any letter case
UUID::fromURN('urn:uuid:f81d4fae-7dec-11d0-a765-00a0c91e6bf6');      // URN form (fromString accepts it too)
UUID::fromHex('f81d4fae7dec11d0a76500a0c91e6bf6');                   // 32 hex digits
UUID::fromBytes($sixteenBytes);                                       // 16 raw bytes, e.g. from a database
UUID::fromInteger('329800735698586629295641978511506172918');        // decimal string
```

A parsed UUID reports its version from its own bits through `getVersion()`.

Use `fromInteger()` for the integer form. The other methods treat a string of digits as text, so `fromHex('12345678123441238123123456789012')` reads those digits as hex, not as a decimal number.

## Errors

Invalid input always throws. Nothing fails silently.

| Situation | Exception |
|---|---|
| Text or bytes that aren't a UUID | `RuntimeException` |
| Version 2 (DCE Security, which RFC 9562 leaves out) or 9–15, or version 0/15 bits on anything other than Nil or Max | `RuntimeException` |
| A variant other than RFC 9562's `10` bits, except for Nil and Max | `RuntimeException` |
| An empty name for v3, v5 or v8 | `InvalidArgumentException` |
| A namespace that isn't a valid UUID (empty, wrong length, not hex) | `RuntimeException` |
| An integer above 2¹²⁸ − 1, empty, negative or with a decimal point | `InvalidArgumentException` |
| Integer input that isn't a number at all, such as `abc` | `ValueError` (thrown by bcmath) |

## RFC 9562 compliance

The library is checked against every test vector in RFC 9562: A.1 (v1), A.2 (v3), A.3 (v4), A.4 (v5), A.5 (v6), A.6 (v7) and B.2 (v8). How it handles the parts of the RFC that the spec leaves to the implementation:

- **Randomness.** All random bits come from PHP's cryptographically secure generator (`Random\Engine\Secure`).
- **v1 and v6 node.** A random 48-bit value with the multicast bit set (§6.10). A MAC address is never used, so UUIDs don't identify the machine.
- **v1 clock sequence.** Starts at a random value and changes if the system clock goes backwards (§5.1).
- **v1 and v6 time.** PHP's clock has 1 µs resolution. A counter fills in the 100 ns steps for UUIDs made within the same microsecond (§6.1).
- **v7 ordering.** A 12-bit counter follows the timestamp (§6.2, Method 1), and the random part is regenerated every millisecond. If more than 4,096 UUIDs are made in one millisecond, the timestamp moves ahead by 1 ms instead of repeating (§6.2).
- **Clock going backwards.** If the system clock is set back, v6 and v7 keep issuing UUIDs that sort after the previous ones until the clock catches up (§6.2).

Each builder keeps its state in memory, so ordering applies within one builder in one PHP process. UUIDs from different builders or processes stay unique through their random parts.

## License

MIT
