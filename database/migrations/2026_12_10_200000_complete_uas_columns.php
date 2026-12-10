<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        $cols = ['courses' => ['photo','instructor','duration','syllabus','icon','video'], 'participants' => ['photo'], 'audit_logs' => ['record_id']];
        foreach ($cols as $table => $list) foreach ($list as $c) {
            if (Schema::hasColumn($table, $c)) continue;
            Schema::table($table, fn (Blueprint $t) => $c === 'syllabus' ? $t->text($c)->nullable() : $t->string($c)->nullable());
        }
    }
    public function down(): void {}
};
