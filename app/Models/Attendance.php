<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Attendance extends Model
{
     use HasFactory;

   protected $fillable = [
    'student_id',
    'teacher_id',
    'date',
    'status',
];

    public function up(): void

{

    Schema::create('attendances', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained()->onDelete('cascade');
        $table->date('date');
        $table->boolean('status')->default(true); // true = present, false = absent
        $table->timestamps();
    });
}
public function student()
{
    return $this->belongsTo(Student::class);
}

public function teacher()
{
    return $this->belongsTo(Teacher::class);
}



}
