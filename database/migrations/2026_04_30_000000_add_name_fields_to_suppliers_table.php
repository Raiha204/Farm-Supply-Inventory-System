<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            if (! Schema::hasColumn('suppliers', 'first_name')) {
                $table->string('first_name')->nullable()->after('id');
            }

            if (! Schema::hasColumn('suppliers', 'middle_name')) {
                $table->string('middle_name')->nullable()->after('first_name');
            }

            if (! Schema::hasColumn('suppliers', 'last_name')) {
                $table->string('last_name')->nullable()->after('middle_name');
            }

            if (! Schema::hasColumn('suppliers', 'phone_number')) {
                $table->string('phone_number')->nullable()->after('last_name');
            }
        });

        if (Schema::hasColumn('suppliers', 'name')) {
            DB::table('suppliers')
                ->whereNull('first_name')
                ->orderBy('id')
                ->chunkById(100, function ($suppliers): void {
                    foreach ($suppliers as $supplier) {
                        $nameParts = preg_split('/\s+/', trim((string) $supplier->name));
                        $firstName = $nameParts[0] ?? null;
                        $lastName = count($nameParts) > 1 ? array_pop($nameParts) : null;
                        $middleName = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : null;

                        DB::table('suppliers')
                            ->where('id', $supplier->id)
                            ->update([
                                'first_name' => $firstName,
                                'middle_name' => $middleName,
                                'last_name' => $lastName,
                            ]);
                    }
                });
        }

        if (Schema::hasColumn('suppliers', 'contact')) {
            DB::table('suppliers')
                ->whereNull('phone_number')
                ->update(['phone_number' => DB::raw('contact')]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            if (Schema::hasColumn('suppliers', 'phone_number')) {
                $table->dropColumn('phone_number');
            }

            if (Schema::hasColumn('suppliers', 'last_name')) {
                $table->dropColumn('last_name');
            }

            if (Schema::hasColumn('suppliers', 'middle_name')) {
                $table->dropColumn('middle_name');
            }

            if (Schema::hasColumn('suppliers', 'first_name')) {
                $table->dropColumn('first_name');
            }
        });
    }
};
