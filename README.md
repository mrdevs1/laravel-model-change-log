
# Laravel Model Change Log

A reusable audit logging implementation for Laravel applications.

It records changes made to Eloquent models, including creation, updates, and deletion.

## Features

- Track model creation, updates, and deletions.
- Store old and new attribute values.
- Record the authenticated user's ID.
- Store request IP address and user agent.
- Automatically exclude sensitive attributes.
- Support database transactions.
- Reusable Eloquent trait.
- No additional dependencies.

## Requirements

- PHP 8.3+
- Laravel 13.x

## Installation

Copy the project files into their corresponding directories in your Laravel application.

Run the database migration:

```bash
php artisan migrate
```

## Usage

Add the `LogsModelChanges` trait to the Eloquent model you want to monitor.

Example:

```php
<?php

namespace App\Models;

use App\Traits\LogsModelChanges;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use LogsModelChanges;

    protected $fillable = [
        'name',
        'price',
        'description',
    ];
}
```

No manual observer registration is required. The trait automatically registers the observer.

## Example operations

### Create a record

```php
Product::create([
    'name' => 'Sample Product',
    'price' => 1500,
]);
```

The creation event will be recorded.

### Update a record

```php
$product = Product::findOrFail(1);

$product->update([
    'price' => 1800,
]);
```

The log will contain the previous and updated values.

### Delete a record

```php
$product = Product::findOrFail(1);

$product->delete();
```

The deletion event will be recorded.

## Retrieve change history

Retrieve all logs for a specific model:

```php
use App\Models\ModelChangeLog;

$logs = ModelChangeLog::where(
    'subject_type',
    Product::class
)
    ->where('subject_id', 1)
    ->latest()
    ->get();
```

## Recorded information

Each log contains:

- Model type
- Model ID
- Event name
- Previous attribute values
- New attribute values
- Authenticated user ID
- IP address
- User agent
- Creation timestamp

## Sensitive data protection

The observer excludes common sensitive fields, including:

- password
- remember_token
- api_token
- two_factor_secret
- two_factor_recovery_codes

Review the excluded attribute list before using this implementation in production. Add application-specific sensitive fields when necessary.

## Important limitations

Eloquent model events are not fired for mass updates or mass deletes performed directly through query builders.

For example:

```php
Product::where('active', false)->delete();
```

This operation will not generate individual audit logs.

Use individual model operations when audit logging is required.

## Testing

Run the tests:

```bash
php artisan test --filter=ModelChangeLogTest
```

## Security considerations

- Restrict access to audit logs.
- Avoid storing passwords, tokens, or other secrets.
- Define a retention policy for old logs.
- Consider database indexing for large audit tables.
- Remember that audit logs are not automatically tamper-proof.

## License

MIT
