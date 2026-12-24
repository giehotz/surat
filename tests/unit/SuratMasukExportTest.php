<?php

namespace Tests\Unit;

use App\Controllers\SuratMasuk;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class SuratMasukExportTest extends CIUnitTestCase
{
    public function testResolvePdfPeriodeSameMonth(): void
    {
        $controller = new SuratMasuk();
        $result     = $controller->resolvePdfPeriode('01', '01', '2026');

        $this->assertSame(1, $result['start']);
        $this->assertSame(1, $result['end']);
        $this->assertSame('Periode: Januari Tahun 2026', $result['filter_text']);
    }

    public function testResolvePdfPeriodeRangeAndSwapped(): void
    {
        $controller = new SuratMasuk();

        $normal = $controller->resolvePdfPeriode('01', '03', '2026');
        $this->assertSame(1, $normal['start']);
        $this->assertSame(3, $normal['end']);
        $this->assertSame('Periode: Januari - Maret Tahun 2026', $normal['filter_text']);

        $swapped = $controller->resolvePdfPeriode('12', '01', '2026');
        $this->assertSame(1, $swapped['start']);
        $this->assertSame(12, $swapped['end']);
        $this->assertSame('Periode: Januari - Desember Tahun 2026', $swapped['filter_text']);
    }

    public function testResolvePdfPeriodeWithoutMonths(): void
    {
        $controller = new SuratMasuk();
        $result     = $controller->resolvePdfPeriode(null, null, '2026');

        $this->assertNull($result['start']);
        $this->assertNull($result['end']);
        $this->assertSame('Periode: Tahun 2026', $result['filter_text']);
    }

    public function testSuratMasukPdfViewRendersWithFilterText(): void
    {
        helper('tanggal');

        $html = view('surat_masuk/print_pdf', [
            'appSettings' => [
                'sekolah_nama'        => 'MIN 2 TANGGAMUS',
                'pejabat_kepsek_nama' => 'KEPALA MADRASAH',
                'pejabat_kepsek_nip'  => '197001012000011001',
            ],
            'filter_text'     => 'Periode: Januari - Maret Tahun 2026',
            'pelapor_nama'    => 'Staf Tata Usaha',
            'pelapor_jabatan' => 'Admin Persuratan',
            'pelapor_nip'     => '199001012020011001',
            'surat_masuk'     => [
                [
                    'tanggal_terima' => '2026-01-15',
                    'nomor_surat'    => '001/TEST/2026',
                    'tanggal_surat'  => '2026-01-14',
                    'pengirim'       => 'Kemenag Kab. Tanggamus',
                    'perihal'        => 'Undangan Rapat Koordinasi',
                ],
            ],
        ]);

        $this->assertStringContainsString('LAPORAN DATA SURAT MASUK', $html);
        $this->assertStringContainsString('Periode: Januari - Maret Tahun 2026', $html);
        $this->assertStringContainsString('001/TEST/2026', $html);
        $this->assertStringContainsString('Kemenag Kab. Tanggamus', $html);
    }
}
