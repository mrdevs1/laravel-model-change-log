
<?php

namespace Tests\Feature;

use App\Models\ModelChangeLog;
use App\Traits\LogsModelChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ModelChangeLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('audit_test_records', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('password')->nullable();
            $table->timestamps();
        });
    }

    public function test_it_records_model_creation(): void
    {
        AuditTestRecord::create([
            'name' => 'First Record',
            'password' => 'secret-password',
        ]);

        $log = ModelChangeLog::where('event', 'created')->firstOrFail();

        $this->assertSame('First Record', $log->new_values['name']);

        $this->assertArrayNotHasKey(
            'password',
            $log->new_values
        );
    }

    public function test_it_records_old_and_new_values_on_update(): void
    {
        $record = AuditTestRecord::create([
            'name' => 'Old Name',
        ]);

        $record->update([
            'name' => 'New Name',
        ]);

        $log = ModelChangeLog::where('event', 'updated')->firstOrFail();

        $this->assertSame('Old Name', $log->old_values['name']);
        $this->assertSame('New Name', $log->new_values['name']);
    }

    public function test_it_records_model_deletion(): void
    {
        $record = AuditTestRecord::create([
            'name' => 'Delete Me',
        ]);

        $record->delete();

        $log = ModelChangeLog::where('event', 'deleted')->firstOrFail();

        $this->assertSame('Delete Me', $log->old_values['name']);
        $this->assertNull($log->new_values);
    }

    public function test_it_does_not_create_an_update_log_without_changes(): void
    {
        $record = AuditTestRecord::create([
            'name' => 'Unchanged',
        ]);

        $record->save();

        $this->assertSame(
            1,
            ModelChangeLog::where('event', 'created')->count()
        );

        $this->assertSame(
            0,
            ModelChangeLog::where('event', 'updated')->count()
        );
    }
}

class AuditTestRecord extends Model
{
    use LogsModelChanges;

    protected $table = 'audit_test_records';

    protected $fillable = [
        'name',
        'password',
    ];
}
