<?php

namespace Tests\Feature;

use App\Models\Motor;
use App\Models\SalesTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class ExcelExportApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Andara',
            'username' => 'admin',
            'email' => 'admin@andaramotor.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        $this->token = $this->admin->createToken('admin-token')->plainTextToken;

        $motor = Motor::create([
            'nama_motor' => 'Yamaha NMAX 155',
            'merk' => 'Yamaha',
            'tipe_motor' => 'Matic',
            'tahun' => 2022,
            'harga_beli' => 22000000,
            'harga_jual' => 25500000,
            'kondisi' => 'Mulus',
            'jarak_tempuh' => 12000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'terjual',
        ]);

        SalesTransaction::create([
            'kode_transaksi' => 'TRX-20261117-001',
            'motor_id' => $motor->id,
            'nama_pembeli' => 'Dedi Kurniawan',
            'no_telepon_pembeli' => '081234567890',
            'tanggal_transaksi' => '2026-11-17',
            'harga_beli' => 22000000,
            'harga_jual' => 25500000,
            'keuntungan' => 3500000,
            'metode_pembayaran' => 'Cash',
        ]);
    }

    private function authHeaders(): array
    {
        return [
            'Authorization' => 'Bearer '.$this->token,
        ];
    }

    public function test_export_requires_authentication(): void
    {
        $this->getJson('/api/admin/transaksi/export/excel')->assertStatus(401);
    }

    public function test_csv_export_route_is_removed(): void
    {
        $this->withHeaders($this->authHeaders())
            ->get('/api/admin/transaksi/export/csv')
            ->assertNotFound();
    }

    public function test_export_excel_returns_xlsx_file_download(): void
    {
        $response = $this->withHeaders($this->authHeaders())
            ->get('/api/admin/transaksi/export/excel');

        $response->assertStatus(200);
        $this->assertStringContainsString('spreadsheetml.sheet', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('laporan_transaksi_', $response->headers->get('Content-Disposition'));
        $this->assertNotEmpty($response->streamedContent());
    }

    public function test_export_excel_neutralizes_formula_injection(): void
    {
        $motor = Motor::create([
            'nama_motor' => '=HYPERLINK("http://evil.example","Klik")',
            'merk' => 'Kawasaki',
            'tipe_motor' => 'Sport',
            'tahun' => 2023,
            'harga_beli' => 30000000,
            'harga_jual' => 34000000,
            'kondisi' => 'Mulus',
            'jarak_tempuh' => 3000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'terjual',
        ]);

        SalesTransaction::create([
            'kode_transaksi' => 'TRX-20261207-INJ',
            'motor_id' => $motor->id,
            'nama_pembeli' => '=SUM(1,2)',
            'no_telepon_pembeli' => '081299998888',
            'tanggal_transaksi' => '2026-12-07',
            'harga_beli' => 30000000,
            'harga_jual' => 34000000,
            'keuntungan' => 4000000,
            'metode_pembayaran' => 'Cash',
        ]);

        $response = $this->withHeaders($this->authHeaders())
            ->get('/api/admin/transaksi/export/excel');

        $response->assertStatus(200);
        $tmpPath = tempnam(sys_get_temp_dir(), 'andara_xlsx_');
        file_put_contents($tmpPath, $response->streamedContent());

        try {
            $spreadsheet = IOFactory::load($tmpPath);
            $sheet = $spreadsheet->getActiveSheet();

            $this->assertSame(DataType::TYPE_STRING, $sheet->getCell('D7')->getDataType());
            $this->assertSame('=HYPERLINK("http://evil.example","Klik")', $sheet->getCell('D7')->getValue());
            $this->assertSame(DataType::TYPE_STRING, $sheet->getCell('G7')->getDataType());
            $this->assertSame('=SUM(1,2)', $sheet->getCell('G7')->getValue());
        } finally {
            @unlink($tmpPath);
        }
    }
}
