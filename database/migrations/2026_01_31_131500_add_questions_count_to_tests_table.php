<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->integer('questions_count')->default(0)->after('questions');
        });

        // backfill existing rows from the json column (portable PHP approach)
        $tests = DB::table('tests')->select('id', 'questions')->get();
        foreach ($tests as $t) {
            $count = 0;
            if (! is_null($t->questions)) {
                $arr = json_decode($t->questions, true);
                $count = is_array($arr) ? count($arr) : 0;
            }
            DB::table('tests')->where('id', $t->id)->update(['questions_count' => $count]);
        }
    }

    public function down(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->dropColumn('questions_count');
        });
    }
};
