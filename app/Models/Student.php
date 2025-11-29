<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'email', 'roll_number'];

    public function up(): void
{
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique()->nullable();
        $table->string('roll_number')->unique();
        $table->timestamps();
    });
}
public function attendances()
{
    return $this->hasMany(Attendance::class);
}


}
