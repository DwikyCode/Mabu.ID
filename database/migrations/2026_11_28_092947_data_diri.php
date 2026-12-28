<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Kolom data diri yang sebelumnya ada di tabel profiles. */
    private array $fields = [
        'birth_date', 'gender', 'address', 'education_level',
        'campus', 'major', 'semester', 'bio',
    ];

    public function up(): void
    {
        Schema::create('data_diri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->date('birth_date')->nullable();
            $table->string('gender', 10)->nullable();
            $table->string('address', 150)->nullable();
            $table->string('education_level', 20)->nullable();
            $table->string('campus', 150)->nullable();
            $table->string('major', 100)->nullable();
            $table->unsignedTinyInteger('semester')->nullable();
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        // Kolom lama di profiles (kalau ada): salin datanya, lalu hapus kolomnya
        $old = array_values(array_filter($this->fields, fn ($c) => Schema::hasColumn('profiles', $c)));
        if (!$old) {
            return;
        }

        DB::table('profiles')->orderBy('id')->each(function ($p) use ($old) {
            $values = [];
            foreach ($old as $c) {
                $values[$c] = $p->$c;
            }
            if (collect($values)->filter(fn ($v) => filled($v))->isEmpty()) {
                return; // tidak ada data yang perlu dipindah
            }
            DB::table('data_diri')->insert($values + [
                'user_id'    => $p->user_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        Schema::table('profiles', function (Blueprint $table) use ($old) {
            $table->dropColumn($old);
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('profiles', 'birth_date'))      $table->date('birth_date')->nullable();
            if (!Schema::hasColumn('profiles', 'gender'))          $table->string('gender', 10)->nullable();
            if (!Schema::hasColumn('profiles', 'address'))         $table->string('address', 150)->nullable();
            if (!Schema::hasColumn('profiles', 'education_level')) $table->string('education_level', 20)->nullable();
            if (!Schema::hasColumn('profiles', 'campus'))          $table->string('campus', 150)->nullable();
            if (!Schema::hasColumn('profiles', 'major'))           $table->string('major', 100)->nullable();
            if (!Schema::hasColumn('profiles', 'semester'))        $table->unsignedTinyInteger('semester')->nullable();
            if (!Schema::hasColumn('profiles', 'bio'))             $table->text('bio')->nullable();
        });

        DB::table('data_diri')->orderBy('id')->each(function ($d) {
            DB::table('profiles')->where('user_id', $d->user_id)->update([
                'birth_date'      => $d->birth_date,
                'gender'          => $d->gender,
                'address'         => $d->address,
                'education_level' => $d->education_level,
                'campus'          => $d->campus,
                'major'           => $d->major,
                'semester'        => $d->semester,
                'bio'             => $d->bio,
            ]);
        });

        Schema::dropIfExists('data_diri');
    }
};