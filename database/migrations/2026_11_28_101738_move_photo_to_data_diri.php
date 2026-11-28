<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('data_diri', 'photo_path')) {
            Schema::table('data_diri', function (Blueprint $table) {
                $table->string('photo_path')->nullable();
            });
        }

        // Salin foto lama dari profiles.avatar_path, lalu hapus kolom lamanya
        if (Schema::hasColumn('profiles', 'avatar_path')) {
            DB::table('profiles')->whereNotNull('avatar_path')->orderBy('id')->each(function ($p) {
                $ada = DB::table('data_diri')->where('user_id', $p->user_id)->exists();

                if ($ada) {
                    DB::table('data_diri')
                        ->where('user_id', $p->user_id)
                        ->update(['photo_path' => $p->avatar_path]);
                } else {
                    DB::table('data_diri')->insert([
                        'user_id'    => $p->user_id,
                        'photo_path' => $p->avatar_path,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });

            Schema::table('profiles', function (Blueprint $table) {
                $table->dropColumn('avatar_path');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('profiles', 'avatar_path')) {
            Schema::table('profiles', function (Blueprint $table) {
                $table->string('avatar_path')->nullable();
            });
        }

        DB::table('data_diri')->whereNotNull('photo_path')->orderBy('id')->each(function ($d) {
            DB::table('profiles')->where('user_id', $d->user_id)->update(['avatar_path' => $d->photo_path]);
        });

        if (Schema::hasColumn('data_diri', 'photo_path')) {
            Schema::table('data_diri', function (Blueprint $table) {
                $table->dropColumn('photo_path');
            });
        }
    }
};