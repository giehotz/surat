<?php

namespace Tests\Unit;

use App\Controllers\SuratMasuk;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\ControllerTestTrait;

/**
 * @internal
 */
final class BulkDeleteTest extends CIUnitTestCase
{
    use ControllerTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        cache()->save('app_settings', ['tahun_anggaran' => '2026'], 60);
        cache()->save('active_kop_surat', ['nama_madrasah_kop' => 'TEST'], 60);
    }

    protected function tearDown(): void
    {
        cache()->delete('app_settings');
        cache()->delete('active_kop_surat');
        parent::tearDown();
    }

    public function testModalBulkDeleteViewRendersForSuratMasukAndKeluar(): void
    {
        $masukHtml = view('layout/modal_bulk_delete', ['entityLabel' => 'surat masuk']);
        $this->assertStringContainsString('id="modal-bulk-delete"', $masukHtml);
        $this->assertStringContainsString('id="bulk-delete-count"', $masukHtml);
        $this->assertStringContainsString('id="btn-confirm-bulk-delete"', $masukHtml);
        $this->assertStringContainsString('surat masuk', $masukHtml);

        $keluarHtml = view('layout/modal_bulk_delete', ['entityLabel' => 'surat keluar']);
        $this->assertStringContainsString('surat keluar', $keluarHtml);
    }

    public function testBulkDeleteRejectsUnauthorizedRole(): void
    {
        session()->set('role', 'pimpinan');

        $result = $this->controller(SuratMasuk::class)
            ->execute('bulkDelete');

        $response = $result->response();
        $this->assertSame(403, $response->getStatusCode());
        $payload = json_decode((string) $response->getBody(), true);
        $this->assertFalse($payload['success']);
    }

    public function testBulkDeleteRejectsEmptyIdsForAuthorizedRole(): void
    {
        session()->set('role', 'admin');

        $request = service('incomingrequest');
        $request->setMethod('post');
        $request->setGlobal('post', []);

        $result = $this->withRequest($request)
            ->controller(SuratMasuk::class)
            ->execute('bulkDelete');

        $response = $result->response();
        $this->assertSame(400, $response->getStatusCode());
        $payload = json_decode((string) $response->getBody(), true);
        $this->assertFalse($payload['success']);
    }
}
