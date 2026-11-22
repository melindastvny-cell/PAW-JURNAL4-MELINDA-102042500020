<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('submissions')) {
            Schema::table('submissions', function (Blueprint $table) {
                if (!Schema::hasColumn('submissions', 'nilai')) {
                    if (Schema::hasColumn('submissions', 'jawaban')) {
                        $table->unsignedTinyInteger('nilai')->nullable()->after('jawaban');
                    } else {
                        $table->unsignedTinyInteger('nilai')->nullable();
                    }
                }

                if (!Schema::hasColumn('submissions', 'catatan_dosen')) {
                    if (Schema::hasColumn('submissions', 'nilai')) {
                        $table->text('catatan_dosen')->nullable()->after('nilai');
                    } elseif (Schema::hasColumn('submissions', 'jawaban')) {
                        $table->text('catatan_dosen')->nullable()->after('jawaban');
                    } else {
                        $table->text('catatan_dosen')->nullable();
                    }
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('submissions')) {
            Schema::table('submissions', function (Blueprint $table) {
                $columnsToDrop = [];

                if (Schema::hasColumn('submissions', 'nilai')) {
                    $columnsToDrop[] = 'nilai';
                }

                if (Schema::hasColumn('submissions', 'catatan_dosen')) {
                    $columnsToDrop[] = 'catatan_dosen';
                }

                if (!empty($columnsToDrop)) {
                    $table->dropColumn($columnsToDrop);
                }
            });
        }
    }
};