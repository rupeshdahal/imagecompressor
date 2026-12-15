<?php

namespace Tests\Feature;

use App\Models\CompressionReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private function event(array $over = []): array
    {
        return array_merge([
            'action' => 'compress', 'original_format' => 'jpg', 'output_format' => 'webp',
            'original_size' => 1000000, 'compressed_size' => 250000, 'quality' => 78, 'width' => 800, 'height' => 600,
        ], $over);
    }

    public function test_stores_numbers_only_with_anonymised_ip(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.77'])
            ->postJson('/stats/event', ['events' => [$this->event()], 'page' => '/compress'])
            ->assertNoContent();

        $r = CompressionReport::first();
        $this->assertSame('not-stored', $r->original_name);
        $this->assertSame('203.0.113.0', $r->ip_address);
        $this->assertEquals(75.0, $r->reduction_percent);
        $this->assertSame('/compress', $r->referrer);
    }

    public function test_rejects_unknown_actions_and_file_names(): void
    {
        $this->postJson('/stats/event', ['events' => [$this->event(['action' => 'evil'])]])->assertStatus(422);
        $this->postJson('/stats/event', ['events' => [$this->event(['original_format' => '../x.php'])]])->assertStatus(422);
        $this->assertSame(0, CompressionReport::count());
    }

    public function test_respects_do_not_track(): void
    {
        $this->withHeader('DNT', '1')->postJson('/stats/event', ['events' => [$this->event()]])->assertNoContent();
        $this->assertSame(0, CompressionReport::count());
    }

    public function test_batch_events_share_batch_id(): void
    {
        $id = (string) \Illuminate\Support\Str::uuid();
        $this->postJson('/stats/event', ['events' => [$this->event(['action' => 'batch']), $this->event(['action' => 'batch'])], 'batch_id' => $id])->assertNoContent();
        $this->assertSame(2, CompressionReport::where('batch_id', $id)->count());
    }

    public function test_admin_reports_hide_file_names_and_previews(): void
    {
        $admin = \App\Models\User::factory()->create(['is_admin' => true]);
        $this->postJson('/stats/event', ['events' => [$this->event()]])->assertNoContent();

        $this->actingAs($admin)->get('/admin/reports')->assertOk()->assertDontSee('Preview');

        $row = $this->actingAs($admin)->getJson('/admin/api/reports?period=all')->assertOk()->json('recent.0');
        $this->assertArrayNotHasKey('preview_url', $row);
        $this->assertArrayNotHasKey('original_name', $row);
        $this->assertSame('800×600', $row['dimensions']);

        $csv = $this->actingAs($admin)->get('/admin/export')->streamedContent();
        $this->assertStringNotContainsString('Original Name', $csv);
        $this->assertStringNotContainsString('not-stored', $csv);
    }
}
