<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up(): void
{
Schema::create('assessments', function (Blueprint $table) {
$table->id();
// Demographics (raw + engineered)
$table->string('age_range')->nullable();
$table->float('age_midpoint')->nullable();
$table->string('gender')->nullable(); // Male / Female / Other
$table->tinyInteger('gender_bin')->nullable(); // Male=0, Female=1, Other=null
$table->string('academic_year')->nullable(); // First / Second / Third / Fourth
$table->string('cgpa_range')->nullable(); // e.g. "3.00 - 3.30"
$table->decimal('cgpa_midpoint', 4, 2)->nullable();
$table->boolean('scholarship')->default(false); // Yes=1, No=0


// Questionnaire items (0-3)
for ($i=1; $i<=9; $i++) { $table->tinyInteger('phq'.$i)->nullable(); }
for ($i=1; $i<=7; $i++) { $table->tinyInteger('gad'.$i)->nullable(); }
for ($i=1; $i<=10; $i++) { $table->tinyInteger('pss'.$i)->nullable(); }


// Totals & severities
$table->tinyInteger('phq_total')->nullable();
$table->string('phq_severity')->nullable();
$table->tinyInteger('gad_total')->nullable();
$table->string('gad_severity')->nullable();
$table->tinyInteger('pss_total')->nullable();
$table->string('pss_severity')->nullable();


$table->timestamps();
});
}


public function down(): void
{
Schema::dropIfExists('assessments');
}
};