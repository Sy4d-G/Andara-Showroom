<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $dummyMotorNames = [
            'Yamaha Grand Filano Neo Dull Blue',
            'Honda Supra GTR 150 Exclusive Matte Red',
        ];

        $dummyTransactionCodes = [
            'TRX-20261015-001',
            'TRX-20261102-002',
        ];

        DB::transaction(function () use ($dummyMotorNames, $dummyTransactionCodes): void {
            $dummyMotorIds = DB::table('motors')
                ->whereIn('nama_motor', $dummyMotorNames)
                ->pluck('id')
                ->all();

            DB::table('sales_transactions')
                ->whereIn('kode_transaksi', $dummyTransactionCodes)
                ->when($dummyMotorIds !== [], function ($query) use ($dummyMotorIds): void {
                    $query->orWhereIn('motor_id', $dummyMotorIds);
                })
                ->delete();

            if ($dummyMotorIds !== []) {
                DB::table('motor_photos')
                    ->whereIn('motor_id', $dummyMotorIds)
                    ->delete();

                DB::table('motors')
                    ->whereIn('id', $dummyMotorIds)
                    ->delete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left empty; dummy records should not be restored on rollback.
    }
};
